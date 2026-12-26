<?php

namespace App\Http\Controllers;

use App\Models\Pengalaman;
use App\Models\User;
use App\Services\CvPdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
    public function download(Request $request, CvPdfService $cvPdf): Response
    {
        return $cvPdf->downloadFor($request->user());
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
}
