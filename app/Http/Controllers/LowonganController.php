<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowonganController extends Controller
{
    private const PER_PAGE = 6;

    public function index(Request $request): View
    {
        $query = JobPosting::query()->published()->with('user');

        // Kata kunci: judul, deskripsi, nama perusahaan, lokasi
        $q = trim((string) $request->query('q'));
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $query->where(function (Builder $w) use ($like) {
                $w->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('company_name', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', $like));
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

        // Urutan. "match" & "nearest" butuh data jadwal/koordinat, sementara jatuh ke yang terbaru.
        match ($request->query('sort')) {
            'wage'  => $query->orderByDesc('wage'),
            default => $query->orderByDesc('published_at'),
        };
        $query->orderByDesc('id');

        $appliedJobIds = $request->user()
            ? $request->user()->jobApplications()->pluck('job_posting_id')->all()
            : [];

        return view('mabu.lowongan', [
            'jobs'          => $query->paginate(self::PER_PAGE)->withQueryString(),
            'appliedJobIds' => $appliedJobIds,
            // Jumlah lowongan per bidang untuk angka di panel filter
            'counts' => JobPosting::published()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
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

    private function whereInAllowed(Builder $query, string $column, mixed $input, array $allowed): void
    {
        $values = array_values(array_intersect((array) $input, $allowed));

        if ($values) {
            $query->whereIn($column, $values);
        }
    }
}