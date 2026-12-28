<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $totalJobseekers = User::where('role', User::ROLE_JOBSEEKER)->count();
        $totalEmployers  = User::where('role', User::ROLE_EMPLOYER)->count();
        $totalJobs       = JobPosting::where('status', JobPosting::STATUS_PUBLISHED)->count();

        $jobseekersThisMonth = User::where('role', User::ROLE_JOBSEEKER)
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();
        $previousJobseekers = max(0, $totalJobseekers - $jobseekersThisMonth);
        $pertumbuhan = $previousJobseekers > 0
            ? (int) round(($jobseekersThisMonth / $previousJobseekers) * 100)
            : ($jobseekersThisMonth > 0 ? 100 : 0);

        $antrean = User::where('role', User::ROLE_EMPLOYER)
            ->with('usaha')
            ->latest()
            ->take(5)
            ->get()
            ->map(function (User $employer): array {
                $hasUsaha = $employer->usaha !== null
                    && filled($employer->usaha->alamat)
                    && $employer->usaha->alamat !== '-';

                return [
                    'nama'    => $employer->usaha?->nama_usaha ?: $employer->name,
                    'ikon'    => 'storefront',
                    'lengkap' => $hasUsaha,
                    'waktu'   => $employer->created_at?->locale('id')->diffForHumans() ?? '-',
                ];
            })
            ->all();

        $aktivitas = collect()
            ->merge(
                JobPosting::with('user')->latest()->take(3)->get()->map(fn (JobPosting $job) => [
                    'warna'      => 'bg-brand-600',
                    'teks'       => 'Lowongan baru "' . $job->title . '" dipublikasikan oleh ' . ($job->company_name ?: $job->user?->name ?? 'Perusahaan') . '.',
                    'waktu'      => $job->created_at?->locale('id')->diffForHumans() ?? '-',
                    'created_at' => $job->created_at,
                ])
            )
            ->merge(
                JobApplication::with(['user', 'jobPosting'])->latest()->take(3)->get()->map(fn (JobApplication $app) => [
                    'warna'      => 'bg-success',
                    'teks'       => ($app->user?->name ?? 'Pelamar') . ' melamar posisi "' . ($app->jobPosting?->title ?? 'Lowongan') . '".',
                    'waktu'      => $app->created_at?->locale('id')->diffForHumans() ?? '-',
                    'created_at' => $app->created_at,
                ])
            )
            ->merge(
                User::whereIn('role', [User::ROLE_JOBSEEKER, User::ROLE_EMPLOYER])->latest()->take(3)->get()->map(fn (User $u) => [
                    'warna'      => 'bg-warning',
                    'teks'       => ($u->isEmployer() ? 'Perusahaan baru ' : 'User baru ') . $u->name . ' bergabung di MABU.',
                    'waktu'      => $u->created_at?->locale('id')->diffForHumans() ?? '-',
                    'created_at' => $u->created_at,
                ])
            )
            ->sortByDesc('created_at')
            ->take(4)
            ->values()
            ->all();

        return view('mabu.admin-dashboard', [
            'totalJobseekers' => $totalJobseekers,
            'totalEmployers'  => $totalEmployers,
            'totalJobs'       => $totalJobs,
            'metrik'          => [
                'user'        => $totalJobseekers,
                'perusahaan'  => $totalEmployers,
                'lowongan'    => $totalJobs,
                'pertumbuhan' => $pertumbuhan,
                'menunggu'    => count($antrean),
            ],
            'antrean'   => $antrean,
            'aktivitas' => $aktivitas,
        ]);
    }

    public function kelolaUser(): View
    {
        $daftarAkun = User::where('role', User::ROLE_JOBSEEKER)
            ->with('dataDiri')
            ->latest()
            ->get();

        return view('mabu.admin-kelola-user', compact('daftarAkun'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isJobseeker(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'bio'  => ['nullable', 'string', 'max:500'],
        ]);

        $user->update(['name' => $validated['name']]);
        $user->dataDiri()->updateOrCreate(
            ['user_id' => $user->id],
            ['bio' => $validated['bio'] ?? null]
        );

        return redirect()->route('admin.kelola-user')
            ->with('success', 'Data akun user berhasil diperbarui.');
    }

    public function destroyUser(User $user): RedirectResponse
    {
        abort_unless($user->isJobseeker(), 404);

        $user->delete();

        return redirect()->route('admin.kelola-user')
            ->with('success', 'Akun user berhasil dihapus.');
    }

    public function kelolaPerusahaan(): View
    {
        $daftarAkun = User::where('role', User::ROLE_EMPLOYER)
            ->with('usaha')
            ->latest()
            ->get();

        return view('mabu.admin-kelola-perusahaan', compact('daftarAkun'));
    }

    public function updatePerusahaan(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isEmployer(), 404);

        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update(['name' => $validated['name']]);

        if ($user->usaha) {
            $user->usaha->update([
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);
        } elseif (filled($validated['deskripsi'] ?? null)) {
            $user->usaha()->create([
                'nama_usaha'  => $validated['name'],
                'jenis_usaha' => 'lainnya',
                'alamat'      => '-',
                'deskripsi'   => $validated['deskripsi'],
            ]);
        }

        return redirect()->route('admin.kelola-perusahaan')
            ->with('success', 'Data akun perusahaan berhasil diperbarui.');
    }

    public function destroyPerusahaan(User $user): RedirectResponse
    {
        abort_unless($user->isEmployer(), 404);

        $user->delete();

        return redirect()->route('admin.kelola-perusahaan')
            ->with('success', 'Akun perusahaan berhasil dihapus.');
    }

    public function profil(): View
    {
        return view('mabu.profil-admin');
    }
}
