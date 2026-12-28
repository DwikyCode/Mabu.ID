<?php

namespace App\Http\Controllers;

use App\Models\DataDiri;
use App\Models\Profile;
use App\Models\Pengalaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class ProfilController extends Controller
{
    /** Halaman ringkasan profil (hanya tampilan). */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = $user->profile ?? new Profile();

        return view('mabu.profil', [
            'user'         => $user,
            'profile'      => $profile,
            'completeness' => $profile->completeness($user),
        ]);
    }

    /** Simpan ringkasan minat & tautan profil. */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'interests'     => ['nullable', 'array', 'max:10'],
            'interests.*'   => ['string', 'max:50'],
            'linkedin_url'  => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'custom_urls'   => ['nullable', 'array', 'max:5'],
            'custom_urls.*' => ['nullable', 'url', 'max:255'],
        ]);

        $customUrls = collect($data['custom_urls'] ?? [])
            ->filter(fn ($url) => filled($url))
            ->values()
            ->all();

        $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'interests'     => $data['interests'] ?? [],
                'linkedin_url'  => $data['linkedin_url'] ?? null,
                'instagram_url' => $data['instagram_url'] ?? null,
                'portfolio_url' => $data['portfolio_url'] ?? null,
                'custom_urls'   => $customUrls,
            ]
        );

        return redirect()
            ->route('mabu.profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /** Form "Data Diri Lengkap". */
    public function dataDiri(Request $request): View
    {
        $user = $request->user();
        $dd = $user->dataDiri;

        return view('mabu.profil.data-diri', [
            'dataDiri' => [
                'name'            => $user->name,
                'email'           => $user->email,
                'phone'           => $user->phone,
                'photo_url'       => $dd?->photo_path ? asset('storage/' . $dd->photo_path) : null,
                'birth_date'      => $dd?->birth_date?->toDateString(),
                'gender'          => $dd?->gender,
                'address'         => $dd?->address,
                'education_level' => $dd?->education_level,
                'campus'          => $dd?->campus,
                'major'           => $dd?->major,
                'semester'        => $dd?->semester,
                'bio'             => $dd?->bio,
            ],
        ]);
    }
    public function pengalaman()
    {
        $dariDatabase = auth()->user()->pengalaman
            ->map(fn ($p) => [
                'job_type'    => $p->job_type,
                'position'    => $p->position,
                'company'     => $p->company,
                'start_date'  => $p->start_date?->format('Y-m'),
                'end_date'    => $p->end_date?->format('Y-m'),
                'is_current'  => $p->is_current,
                'description' => $p->description,
            ])
            ->all();

        return view('mabu.profil.pengalaman', [
            // Setelah validasi gagal, tampilkan isian user; kalau tidak, data dari database.
            'experiences' => old('experiences') ?: ($dariDatabase ?: [[]]),
            'skills'      => old('skills', auth()->user()->profile?->skills ?? []),
        ]);
    }

    public function updatePengalaman(Request $request)
    {
        // Buang blok pengalaman & tag keahlian yang kosong sebelum validasi.
        $request->merge([
            'experiences' => collect($request->input('experiences', []))
                ->filter(fn ($e) => filled($e['position'] ?? null) || filled($e['company'] ?? null))
                ->values()
                ->all(),
            'skills' => collect($request->input('skills', []))
                ->map(fn ($s) => trim((string) $s))
                ->filter(fn ($s) => $s !== '')
                ->unique()
                ->values()
                ->all(),
        ]);

        $validator = Validator::make($request->all(), [
            'experiences'               => ['nullable', 'array', 'max:20'],
            'experiences.*.job_type'    => ['required', Rule::in(array_keys(Pengalaman::JENIS_PEKERJAAN))],
            'experiences.*.position'    => ['required', 'string', 'max:100'],
            'experiences.*.company'     => ['required', 'string', 'max:100'],
            'experiences.*.start_date'  => ['required', 'date_format:Y-m'],
            'experiences.*.end_date'    => ['nullable', 'date_format:Y-m'],
            'experiences.*.is_current'  => ['nullable', 'boolean'],
            'experiences.*.description' => ['nullable', 'string', 'max:500'],
            'skills'                    => ['nullable', 'array', 'max:10'],
            'skills.*'                  => ['string', 'max:50'],
        ]);

        $validator->after(function ($v) use ($request) {
            foreach ($request->input('experiences', []) as $i => $e) {
                $mulai   = $e['start_date'] ?? null;
                $selesai = $e['end_date'] ?? null;
                $current = filter_var($e['is_current'] ?? false, FILTER_VALIDATE_BOOLEAN);

                if ($mulai && $mulai > now()->format('Y-m')) {
                    $v->errors()->add("experiences.$i.start_date", 'Tanggal mulai tidak boleh di masa depan.');
                }
                if ($mulai && $selesai && ! $current && $selesai < $mulai) {
                    $v->errors()->add("experiences.$i.end_date", 'Tanggal selesai tidak boleh sebelum tanggal mulai.');
                }
            }
        });

        $data = $validator->validate();
        $user = $request->user();

        DB::transaction(function () use ($user, $data) {
            $user->pengalaman()->delete();

            foreach ($data['experiences'] ?? [] as $e) {
                $current = (bool) ($e['is_current'] ?? false);

                $user->pengalaman()->create([
                    'job_type'    => $e['job_type'],
                    'position'    => $e['position'],
                    'company'     => $e['company'],
                    'start_date'  => Carbon::createFromFormat('!Y-m', $e['start_date']),
                    'end_date'    => (! $current && ! empty($e['end_date']))
                                        ? Carbon::createFromFormat('!Y-m', $e['end_date'])
                                        : null,
                    'is_current'  => $current,
                    'description' => $e['description'] ?? null,
                ]);
            }

            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                ['skills' => $data['skills'] ?? []]
            );
        });

        return redirect()
            ->route('mabu.profil.pengalaman')
            ->with('success', 'Pengalaman berhasil disimpan.');
    }
    public function updateDataDiri(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Email & nomor HP readonly di form, jadi sengaja tidak divalidasi / disimpan.
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:100'],
            'birth_date'      => ['required', 'date', 'before_or_equal:today'],
            'gender'          => ['required', 'in:male,female'],
            'address'         => ['required', 'string', 'max:150'],
            'education_level' => ['required', 'in:mahasiswa,pelajar,umum'],
            'campus'          => ['required', 'string', 'max:150'],
            'major'           => ['nullable', 'string', 'max:100'],
            'semester'        => ['nullable', 'integer', 'between:1,14'],
            'bio'             => ['nullable', 'string', 'max:500'],
            'photo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // 1) Tabel users: nama
        $user->update(['name' => $data['name']]);

        // 2) Tabel data_diri (termasuk foto)
        $attributes = [
            'birth_date'      => $data['birth_date'],
            'gender'          => $data['gender'],
            'address'         => $data['address'],
            'education_level' => $data['education_level'],
            'campus'          => $data['campus'],
            'major'           => $data['major'] ?? null,
            'semester'        => $data['semester'] ?? null,
            'bio'             => $data['bio'] ?? null,
        ];

        if ($request->hasFile('photo')) {
            $lama = $user->dataDiri?->photo_path;
            if ($lama) {
                Storage::disk('public')->delete($lama);
            }
            $attributes['photo_path'] = $request->file('photo')->store('avatars', 'public');
        }

        DataDiri::updateOrCreate(['user_id' => $user->id], $attributes);

        return redirect()
            ->route('mabu.profil.data-diri')
            ->with('success', 'Data diri berhasil disimpan.');
    }
}