<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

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

    /** Form "Data Diri Lengkap". */
    public function dataDiri(Request $request): View
    {
        $user = $request->user();
        $profile = $user->profile;
        dd($user->id, method_exists($user, 'dataDiri'), $user->dataDiri);
        return view('mabu.profil.data-diri', [
            'dataDiri' => [
                'name'            => $user->name,
                'email'           => $user->email,
                'phone'           => $user->phone,
                'photo_url'       => $profile?->avatar_path
                                        ? Storage::disk('public')->url($profile->avatar_path)
                                        : null,
                'birth_date'      => $profile?->birth_date?->toDateString(),
                'gender'          => $profile?->gender,
                'address'         => $profile?->address,
                'education_level' => $profile?->education_level,
                'campus'          => $profile?->campus,
                'major'           => $profile?->major,
                'semester'        => $profile?->semester,
                'bio'             => $profile?->bio,
            ],
        ]);
    }

    public function updateDataDiri(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Email & nomor HP bersifat readonly di form, jadi sengaja tidak divalidasi / disimpan.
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

        // 2) Tabel profiles
        $profile = $user->profile ?: new Profile(['user_id' => $user->id]);

        if ($request->hasFile('photo')) {
            if ($profile->avatar_path) {
                Storage::disk('public')->delete($profile->avatar_path);
            }
            $profile->avatar_path = $request->file('photo')->store('avatars', 'public');
        }

        $profile->fill([
            'birth_date'      => $data['birth_date'],
            'gender'          => $data['gender'],
            'address'         => $data['address'],
            'education_level' => $data['education_level'],
            'campus'          => $data['campus'],
            'major'           => $data['major'] ?? null,
            'semester'        => $data['semester'] ?? null,
            'bio'             => $data['bio'] ?? null,
        ])->save();

        return redirect()
            ->route('mabu.profil.data-diri')
            ->with('success', 'Data diri berhasil disimpan.');
    }
}