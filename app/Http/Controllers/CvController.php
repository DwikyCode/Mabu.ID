<?php

namespace App\Http\Controllers;

use App\Models\Pengalaman;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CvController extends Controller
{
    private const EDUCATION_LABELS = [
        'mahasiswa' => 'Mahasiswa',
        'pelajar'   => 'Pelajar SMA/SMK',
        'umum'      => 'Umum',
    ];

    /**
     * Tampilkan halaman Generate CV.
     */
    public function index(): View
    {
        return view('mabu.generate-cv');
    }

    /**
     * Susun CV dari data profil user dan simpan hasilnya di session.
     */
    public function generate(Request $request): RedirectResponse
    {
        $user = $request->user()->load(['profile', 'dataDiri', 'pengalaman']);
        $cvText = $this->buildCvText($user);

        $request->session()->put('cv_hasil', $cvText);

        return redirect()
            ->route('mabu.cv')
            ->with('success', 'CV berhasil disusun dari data profilmu. Kamu bisa langsung mengunduhnya.');
    }

    /**
     * Unduh CV sebagai file PDF langsung dari data profil user (tanpa perlu generate dulu).
     */
    public function download(Request $request): Response
    {
        $user = $request->user()->load(['profile', 'dataDiri', 'pengalaman']);
        $dataDiri = $user->dataDiri;
        $profile = $user->profile;

        $photoDataUri = $this->resolvePhotoDataUri($dataDiri?->photo_path);

        $links = collect([
            ['label' => 'LinkedIn', 'url' => $profile?->linkedin_url],
            ['label' => 'Instagram', 'url' => $profile?->instagram_url],
            ['label' => 'Portofolio', 'url' => $profile?->portfolio_url],
        ])->concat(
            collect($profile?->custom_urls ?? [])
                ->filter(fn ($url) => filled($url))
                ->map(fn ($url) => ['label' => 'Tautan Lain', 'url' => $url])
        )->filter(fn ($item) => filled($item['url']))->values()->all();

        $pdf = Pdf::loadView('mabu.cv-pdf', [
            'user'           => $user,
            'dataDiri'       => $dataDiri,
            'profile'        => $profile,
            'pengalaman'     => $user->pengalaman,
            'skills'         => $profile?->skills ?? [],
            'interests'      => $profile?->interests ?? [],
            'educationLabel' => self::EDUCATION_LABELS[$dataDiri?->education_level] ?? $dataDiri?->education_level,
            'links'          => $links,
            'photoDataUri'   => $photoDataUri,
        ])->setPaper('a4', 'portrait');

        $filename = 'CV-' . (Str::slug($user->name ?: 'pelamar') ?: 'pelamar') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Susun ringkasan teks CV untuk preview di halaman Generate CV.
     */
    private function buildCvText(User $user): string
    {
        $dataDiri = $user->dataDiri;
        $profile = $user->profile;
        $lines = [];

        $lines[] = strtoupper($user->name ?: 'Tanpa Nama');

        $contacts = array_filter([
            $user->email,
            $user->phone,
            $dataDiri?->address,
        ], fn ($v) => filled($v));

        if (! empty($contacts)) {
            $lines[] = implode(' | ', $contacts);
        }

        if (filled($dataDiri?->bio)) {
            $lines[] = '';
            $lines[] = 'TENTANG SAYA';
            $lines[] = trim($dataDiri->bio);
        }

        $educationParts = array_filter([
            self::EDUCATION_LABELS[$dataDiri?->education_level] ?? $dataDiri?->education_level,
            $dataDiri?->campus,
            $dataDiri?->major,
            $dataDiri?->semester ? 'Semester ' . $dataDiri->semester : null,
        ], fn ($v) => filled($v));

        if (! empty($educationParts)) {
            $lines[] = '';
            $lines[] = 'PENDIDIKAN';
            $lines[] = implode(' — ', $educationParts);
        }

        if ($user->pengalaman->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'PENGALAMAN';

            foreach ($user->pengalaman as $item) {
                $start = $item->start_date?->locale('id')->translatedFormat('M Y') ?? '-';
                $end = $item->is_current ? 'Sekarang' : ($item->end_date?->locale('id')->translatedFormat('M Y') ?? '-');
                $jobType = Pengalaman::JENIS_PEKERJAAN[$item->job_type] ?? null;

                $header = trim($item->position . ($item->company ? ' - ' . $item->company : ''));
                if ($jobType) {
                    $header .= ' (' . $jobType . ')';
                }

                $lines[] = "• {$header} [{$start} - {$end}]";
                if (filled($item->description)) {
                    $lines[] = '  ' . trim($item->description);
                }
            }
        }

        $skills = $profile?->skills ?? [];
        if (! empty($skills)) {
            $lines[] = '';
            $lines[] = 'KEAHLIAN';
            $lines[] = implode(', ', $skills);
        }

        $interests = $profile?->interests ?? [];
        if (! empty($interests)) {
            $lines[] = '';
            $lines[] = 'MINAT';
            $lines[] = implode(', ', $interests);
        }

        $links = collect([
            'LinkedIn'   => $profile?->linkedin_url,
            'Instagram'  => $profile?->instagram_url,
            'Portofolio' => $profile?->portfolio_url,
        ])->filter(fn ($v) => filled($v));

        foreach ($profile?->custom_urls ?? [] as $customUrl) {
            if (filled($customUrl)) {
                $links->push($customUrl);
            }
        }

        if ($links->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'TAUTAN';
            foreach ($links as $label => $url) {
                $lines[] = is_string($label) ? "{$label}: {$url}" : $url;
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Konversi foto profil menjadi base64 data URI agar aman dirender oleh DomPDF.
     */
    private function resolvePhotoDataUri(?string $photoPath): ?string
    {
        if (blank($photoPath) || ! Storage::disk('public')->exists($photoPath)) {
            return null;
        }

        $contents = Storage::disk('public')->get($photoPath);
        $extension = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png'         => 'image/png',
            'webp'        => 'image/webp',
            'gif'         => 'image/gif',
            default       => null,
        };

        if ($mime === null || $contents === '') {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($contents);
    }
}
