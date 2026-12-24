<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\ProfilUsaha;
use App\Models\Usaha;
use App\Services\WilayahIdService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PerusahaanController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $jobs = $user->jobPostings()
            ->withCount([
                'applications',
                'applications as pending_applications_count' => fn ($q) => $q->whereIn('status', [
                    JobApplication::STATUS_PENDING,
                    JobApplication::STATUS_REVIEWING,
                    JobApplication::STATUS_INTERVIEW,
                ]),
            ])
            ->latest()
            ->get();

        $applications = JobApplication::query()
            ->whereHas('jobPosting', fn ($q) => $q->where('user_id', $user->id))
            ->with(['user.dataDiri', 'user.schedules', 'jobPosting'])
            ->latest('applied_at')
            ->latest('id')
            ->get();

        return view('mabu.perusahaan-dashboard', [
            'jobs'          => $jobs,
            'applications'  => $applications,
            'pendingCount'  => $applications->whereIn('status', [
                JobApplication::STATUS_PENDING,
                JobApplication::STATUS_REVIEWING,
                JobApplication::STATUS_INTERVIEW,
            ])->count(),
            'acceptedCount' => $applications->where('status', JobApplication::STATUS_ACCEPTED)->count(),
        ]);
    }

    public function profil(): View
    {
        return view('mabu.profil-perusahaan');
    }

    public function informasiPerusahaan(Request $request, WilayahIdService $wilayah): View
    {
        $selectedProvince = old('province_code', old('provinsi', $request->user()->usaha?->province_code));

        return view('mabu.informasi-perusahaan', [
            'provinces' => $wilayah->provinces(),
            'cities'    => $wilayah->regencies(is_string($selectedProvince) ? $selectedProvince : null),
        ]);
    }

    public function updateInformasiPerusahaan(Request $request, WilayahIdService $wilayah): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'nama_usaha'    => ['required', 'string', 'max:100'],
            'jenis_usaha'   => ['required', Rule::in(array_keys(Usaha::JENIS_USAHA))],
            'alamat'        => ['required', 'string', 'max:150'],
            'province_code' => ['nullable', 'string', 'max:100'],
            'provinsi'      => ['nullable', 'string', 'max:100'],
            'regency_code'  => ['nullable', 'string', 'max:100'],
            'kota'          => ['nullable', 'string', 'max:100'],
            'deskripsi'     => ['nullable', 'string', 'max:500'],
            'logo'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'bidang_usaha'  => ['nullable', 'array', 'max:5'],
            'bidang_usaha.*' => ['string', 'max:50'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'website_url'   => ['nullable', 'url', 'max:255'],
            'custom_urls'   => ['nullable', 'array', 'max:3'],
            'custom_urls.*' => ['nullable', 'url', 'max:255'],
        ]);

        $wilayahAttrs = $this->resolveWilayahPayload($request, $wilayah);

        $usahaAttributes = [
            'nama_usaha'  => $data['nama_usaha'],
            'jenis_usaha' => $data['jenis_usaha'],
            'alamat'      => $data['alamat'],
            'deskripsi'   => $data['deskripsi'] ?? null,
        ];

        if ($wilayahAttrs !== null) {
            $usahaAttributes = array_merge($usahaAttributes, $wilayahAttrs);
        }

        if ($request->hasFile('logo')) {
            $oldLogo = $user->usaha?->logo_path;
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            $usahaAttributes['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $customUrls = collect($data['custom_urls'] ?? [])
            ->filter(fn ($url) => filled($url))
            ->values()
            ->all();

        $bidangUsaha = collect($data['bidang_usaha'] ?? [])
            ->filter(fn ($item) => filled($item))
            ->values()
            ->all();

        DB::transaction(function () use ($user, $usahaAttributes, $data, $bidangUsaha, $customUrls) {
            Usaha::updateOrCreate(['user_id' => $user->id], $usahaAttributes);

            ProfilUsaha::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'bidang_usaha'  => $bidangUsaha,
                    'instagram_url' => $data['instagram_url'] ?? null,
                    'website_url'   => $data['website_url'] ?? null,
                    'custom_urls'   => $customUrls,
                ]
            );
        });

        return redirect()
            ->route('perusahaan.informasi-perusahaan')
            ->with('success', 'Informasi perusahaan berhasil disimpan.');
    }

    public function lowonganIndex(Request $request): View
    {
        $jobs = $request->user()
            ->jobPostings()
            ->with(['applications.user.dataDiri'])
            ->withCount('applications')
            ->latest()
            ->get();

        return view('mabu.perusahaan-lowongan', [
            'jobs' => $jobs,
        ]);
    }

    public function lowonganCreate(Request $request, WilayahIdService $wilayah): View
    {
        $selectedProvince = old('province_code', old('provinsi', $request->user()->usaha?->province_code));

        return view('mabu.perusahaan-create-lowongan', [
            'provinces' => $wilayah->provinces(),
            'cities'    => $wilayah->regencies(is_string($selectedProvince) ? $selectedProvince : null),
        ]);
    }

    public function lowonganStore(Request $request, WilayahIdService $wilayah): RedirectResponse
    {
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:150'],
            'company_name'  => ['nullable', 'string', 'max:150'],
            'description'   => ['required', 'string'],
            'category'      => ['required', Rule::in(array_keys(JobPosting::CATEGORIES))],
            'contract_type' => ['required', Rule::in(array_keys(JobPosting::CONTRACTS))],
            'time_slot'     => ['required', Rule::in(array_keys(JobPosting::TIME_SLOTS))],
            'wage'          => ['required', 'integer', 'min:0'],
            'wage_unit'     => ['nullable', 'string', 'max:40'],
            'location'      => ['nullable', 'string', 'max:150'],
            'province_code' => ['nullable', 'string', 'max:100'],
            'provinsi'      => ['nullable', 'string', 'max:100'],
            'regency_code'  => ['nullable', 'string', 'max:100'],
            'kota'          => ['nullable', 'string', 'max:100'],
            'latitude'      => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude'     => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'is_remote'     => ['nullable', 'boolean'],
            'status'        => ['nullable', Rule::in(['draft', 'published'])],
        ]);

        $wilayahAttrs = $this->resolveWilayahPayload($request, $wilayah);

        // Jika lowongan tidak memilih provinsi/kota sendiri, warisi dari wilayah usaha perusahaan.
        if ($wilayahAttrs === null) {
            $usaha = $request->user()->usaha;
            $wilayahAttrs = [
                'province_code' => $usaha?->province_code,
                'province_name' => $usaha?->province_name,
                'regency_code'  => $usaha?->regency_code,
                'regency_name'  => $usaha?->regency_name,
            ];
        }

        $status = $data['status'] ?? 'published';

        $request->user()->jobPostings()->create(array_merge([
            'title'         => $data['title'],
            'company_name'  => $data['company_name'] ?? $request->user()->name,
            'description'   => $data['description'],
            'category'      => $data['category'],
            'contract_type' => $data['contract_type'],
            'time_slot'     => $data['time_slot'],
            'wage'          => $data['wage'],
            'wage_unit'     => $data['wage_unit'] ?? null,
            'location'      => $data['location'] ?? null,
            'latitude'      => $data['latitude'] ?? null,
            'longitude'     => $data['longitude'] ?? null,
            'is_remote'     => (bool) ($data['is_remote'] ?? false),
            'status'        => $status,
            'published_at'  => $status === 'published' ? now() : null,
        ], $wilayahAttrs));

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    public function lowonganUpdate(Request $request, JobPosting $jobPosting, WilayahIdService $wilayah): RedirectResponse
    {
        abort_unless($jobPosting->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'title'         => ['sometimes', 'required', 'string', 'max:150'],
            'description'   => ['sometimes', 'required', 'string'],
            'category'      => ['sometimes', 'required', Rule::in(array_keys(JobPosting::CATEGORIES))],
            'contract_type' => ['sometimes', 'required', Rule::in(array_keys(JobPosting::CONTRACTS))],
            'time_slot'     => ['sometimes', 'required', Rule::in(array_keys(JobPosting::TIME_SLOTS))],
            'wage'          => ['sometimes', 'required', 'integer', 'min:0'],
            'wage_unit'     => ['nullable', 'string', 'max:40'],
            'location'      => ['nullable', 'string', 'max:150'],
            'province_code' => ['sometimes', 'nullable', 'string', 'max:100'],
            'provinsi'      => ['sometimes', 'nullable', 'string', 'max:100'],
            'regency_code'  => ['sometimes', 'nullable', 'string', 'max:100'],
            'kota'          => ['sometimes', 'nullable', 'string', 'max:100'],
            'latitude'      => ['sometimes', 'nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude'     => ['sometimes', 'nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'status'        => ['sometimes', 'required', Rule::in(['draft', 'published', 'closed'])],
        ]);

        unset($data['provinsi'], $data['kota']);

        $wilayahAttrs = $this->resolveWilayahPayload($request, $wilayah);
        if ($wilayahAttrs !== null) {
            $data = array_merge($data, $wilayahAttrs);
        }

        if (isset($data['status']) && $data['status'] === 'published' && ! $jobPosting->published_at) {
            $data['published_at'] = now();
        }

        $jobPosting->update($data);

        return back()->with('success', 'Lowongan berhasil diperbarui.');
    }

    /**
     * API: daftar provinsi Indonesia dari wilayah.id untuk form perusahaan.
     */
    public function apiProvinces(WilayahIdService $wilayah): JsonResponse
    {
        return response()->json([
            'data' => $wilayah->provinceOptions(),
        ]);
    }

    /**
     * API: daftar kota/kabupaten dari wilayah.id berdasarkan ?provinsi= atau ?province_code=.
     */
    public function apiCities(Request $request, WilayahIdService $wilayah): JsonResponse
    {
        $provinsi = $request->query('provinsi', $request->query('province_code'));

        return response()->json([
            'data' => $wilayah->regencyOptions(is_string($provinsi) ? $provinsi : null),
        ]);
    }

    public function lowonganDestroy(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        abort_unless($jobPosting->user_id === $request->user()->id, 403);

        $jobPosting->delete();

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }

    public function updateApplicationStatus(Request $request, JobApplication $jobApplication): RedirectResponse
    {
        $jobPosting = $jobApplication->jobPosting;
        abort_unless($jobPosting?->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'status'          => ['required', Rule::in(JobApplication::STATUSES)],
            'interview_notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['status'] === JobApplication::STATUS_ACCEPTED && $jobPosting->status === JobPosting::STATUS_COMPLETED) {
            return back()->with('error', 'Lowongan ini sudah selesai karena pelamar lain telah diterima.');
        }

        DB::transaction(function () use ($jobApplication, $jobPosting, $data) {
            $jobApplication->update([
                'status'          => $data['status'],
                'interview_notes' => $data['interview_notes'] ?? $jobApplication->interview_notes,
            ]);

            if ($data['status'] === JobApplication::STATUS_ACCEPTED) {
                $jobPosting->update([
                    'status' => JobPosting::STATUS_COMPLETED,
                ]);
            }
        });

        $message = $data['status'] === JobApplication::STATUS_ACCEPTED
            ? 'Pelamar diterima dan status lowongan otomatis menjadi Selesai (Complete).'
            : 'Status lamaran pelamar berhasil diperbarui.';

        return back()->with('success', $message);
    }

    /**
     * Resolve kode & nama wilayah.id dari input request (province_code/provinsi dan regency_code/kota).
     * Mengembalikan null jika request tidak mengirim field wilayah sama sekali.
     *
     * @return array{province_code: string|null, province_name: string|null, regency_code: string|null, regency_name: string|null}|null
     */
    private function resolveWilayahPayload(Request $request, WilayahIdService $wilayah): ?array
    {
        $hasProvinceKey = $request->exists('province_code') || $request->exists('provinsi');
        $hasRegencyKey = $request->exists('regency_code') || $request->exists('kota');

        if (! $hasProvinceKey && ! $hasRegencyKey) {
            return null;
        }

        $rawProvince = trim((string) ($request->input('province_code') ?? $request->input('provinsi') ?? ''));
        $rawRegency = trim((string) ($request->input('regency_code') ?? $request->input('kota') ?? ''));

        if ($rawProvince === '' && $rawRegency === '') {
            return [
                'province_code' => null,
                'province_name' => null,
                'regency_code'  => null,
                'regency_name'  => null,
            ];
        }

        $provinceCode = null;
        $provinceName = null;
        if ($rawProvince !== '') {
            $provinceCode = $wilayah->resolveProvinceCode($rawProvince);
            if ($provinceCode === null) {
                throw ValidationException::withMessages([
                    'province_code' => 'Provinsi tidak ditemukan pada data wilayah Indonesia.',
                ]);
            }
            $provinceName = $wilayah->provinceName($provinceCode);
        }

        $regencyCode = null;
        $regencyName = null;
        if ($rawRegency !== '') {
            $regency = $wilayah->resolveRegency($rawRegency, $provinceCode);
            if ($regency === null) {
                throw ValidationException::withMessages([
                    'regency_code' => 'Kota / Kabupaten tidak ditemukan pada data wilayah Indonesia.',
                ]);
            }
            if ($provinceCode !== null && $regency['province_code'] !== $provinceCode) {
                throw ValidationException::withMessages([
                    'regency_code' => 'Kota / Kabupaten tidak sesuai dengan provinsi yang dipilih.',
                ]);
            }

            $provinceCode ??= $regency['province_code'];
            $provinceName ??= $wilayah->provinceName($provinceCode);
            $regencyCode = $regency['code'];
            $regencyName = $regency['name'];
        }

        return [
            'province_code' => $provinceCode,
            'province_name' => $provinceName,
            'regency_code'  => $regencyCode,
            'regency_name'  => $regencyName,
        ];
    }
}
