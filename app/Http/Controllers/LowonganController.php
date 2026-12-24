<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Services\JobLocationFilterService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowonganController extends Controller
{
    private const PER_PAGE = 6;

    public function index(Request $request, JobLocationFilterService $locationFilter): View
    {
        $worker = $request->user();
        $query = $this->filteredQuery($request, $locationFilter);
        $regions = $locationFilter->regions();

        $appliedJobIds = $worker
            ? $worker->jobApplications()->pluck('job_posting_id')->all()
            : [];

        return view('mabu.lowongan', [
            'jobs'          => $locationFilter->paginateWithDistance($query, $request, self::PER_PAGE, $worker),
            'appliedJobIds' => $appliedJobIds,
            // Jumlah lowongan per bidang untuk angka di panel filter
            'counts' => JobPosting::published()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
            // Opsi popup lokasi: hanya provinsi/kota yang punya lowongan aktif di database
            'provinces' => $regions->availableProvinces(),
            'cities'    => $regions->availableCities($this->stringQuery($request, 'provinsi')),
        ]);
    }

    /**
     * API: daftar lowongan (JSON) dengan filter yang sama seperti halaman Cari Lowongan,
     * termasuk filter lokasi (provinsi, kota, lat/lng + radius, remote, sekitar_saya).
     */
    public function apiIndex(Request $request, JobLocationFilterService $locationFilter): JsonResponse
    {
        $query = $this->filteredQuery($request, $locationFilter);
        $jobs = $locationFilter->paginateWithDistance($query, $request, self::PER_PAGE, $request->user());

        return response()->json([
            'data' => collect($jobs->items())->map(fn (JobPosting $job) => [
                'id'            => $job->id,
                'title'         => $job->title,
                'company'       => $job->company_label,
                'category'      => $job->category,
                'contract_type' => $job->contract_type,
                'time_slot'     => $job->time_slot,
                'wage'          => $job->wage,
                'wage_label'    => $job->wage_label,
                'location'      => $job->location,
                'province_code' => $job->province_code ?? $job->user?->usaha?->province_code,
                'province_name' => $job->province_name ?? $job->user?->usaha?->province_name,
                'regency_code'  => $job->regency_code ?? $job->user?->usaha?->regency_code,
                'regency_name'  => $job->regency_name ?? $job->user?->usaha?->regency_name,
                'region'        => $locationFilter->regions()->detect($job->location),
                'latitude'      => $job->latitude,
                'longitude'     => $job->longitude,
                'distance_km'   => $job->getAttribute('distance_km'),
                'is_remote'     => $job->is_remote,
                'published_at'  => $job->published_at?->toIso8601String(),
                'detail_url'    => route('mabu.lowongan.detail', $job),
            ])->values(),
            'meta' => [
                'current_page' => $jobs->currentPage(),
                'last_page'    => $jobs->lastPage(),
                'per_page'     => $jobs->perPage(),
                'total'        => $jobs->total(),
            ],
        ]);
    }

    /**
     * API: provinsi yang memiliki lowongan aktif (untuk dropdown Provinsi).
     */
    public function apiProvinces(JobLocationFilterService $locationFilter): JsonResponse
    {
        return response()->json([
            'data' => $locationFilter->regions()->provinceOptions(),
        ]);
    }

    /**
     * API: kota yang memiliki lowongan aktif, opsional ?provinsi=slug (dropdown Kota bertingkat).
     */
    public function apiCities(Request $request, JobLocationFilterService $locationFilter): JsonResponse
    {
        return response()->json([
            'data' => $locationFilter->regions()->cityOptions($this->stringQuery($request, 'provinsi')),
        ]);
    }

    public function show(Request $request, JobPosting $jobPosting): View
    {
        $application = $request->user()
            ? $request->user()->jobApplications()->where('job_posting_id', $jobPosting->id)->first()
            : null;

        abort_unless($jobPosting->status === JobPosting::STATUS_PUBLISHED || $application !== null, 404);

        $jobPosting->load('user');

        return view('mabu.lowongan-detail', [
            'job'         => $jobPosting,
            'application' => $application,
        ]);
    }

    /**
     * Query lowongan aktif dengan semua filter dari request (dipakai halaman & API).
     */
    private function filteredQuery(Request $request, JobLocationFilterService $locationFilter): Builder
    {
        $query = JobPosting::query()->published()->with(['user.usaha']);

        // Kata kunci: judul, deskripsi, nama perusahaan, lokasi
        $q = trim((string) $request->query('q'));
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $query->where(function (Builder $w) use ($like) {
                $w->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('company_name', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('province_name', 'like', $like)
                    ->orWhere('regency_name', 'like', $like)
                    ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', $like))
                    ->orWhereHas('user.usaha', fn (Builder $u) => $u
                        ->where('alamat', 'like', $like)
                        ->orWhere('province_name', 'like', $like)
                        ->orWhere('regency_name', 'like', $like));
            });
        }

        // Filter panel
        $this->whereInAllowed($query, 'category', $request->query('bidang'), array_keys(JobPosting::CATEGORIES));
        $this->whereInAllowed($query, 'time_slot', $request->query('waktu'), array_keys(JobPosting::TIME_SLOTS));
        $this->whereInAllowed($query, 'contract_type', $request->query('kontrak'), array_keys(JobPosting::CONTRACTS));

        match ($request->query('wage_range')) {
            '80-150' => $query->whereBetween('wage', [80000, 150000]),
            '150+'   => $query->where('wage', '>', 150000),
            default  => null,
        };

        // Filter lokasi (provinsi, kota, kata kunci lokasi, remote, area pekerja)
        $locationFilter->applyFilters($query, $request, $request->user());

        // Urutan default & upah; "nearest" ditangani oleh service jarak.
        match ($request->query('sort')) {
            'wage'  => $query->orderByDesc('wage'),
            default => $query->orderByDesc('published_at'),
        };
        $query->orderByDesc('id');

        return $query;
    }

    private function whereInAllowed(Builder $query, string $column, mixed $input, array $allowed): void
    {
        $values = array_values(array_intersect((array) $input, $allowed));

        if ($values) {
            $query->whereIn($column, $values);
        }
    }

    private function stringQuery(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
