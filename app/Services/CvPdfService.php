<?php

namespace App\Services;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Layanan pembuatan file PDF CV dari data profil pekerja (dipakai oleh POV pekerja & POV perusahaan).
 */
class CvPdfService
{
    public const EDUCATION_LABELS = [
        'mahasiswa' => 'Mahasiswa',
        'pelajar'   => 'Pelajar SMA/SMK',
        'umum'      => 'Umum',
    ];

    public function downloadFor(User $worker): Response
    {
        $worker->loadMissing(['profile', 'dataDiri', 'pengalaman']);
        $dataDiri = $worker->dataDiri;
        $profile = $worker->profile;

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
            'user'           => $worker,
            'dataDiri'       => $dataDiri,
            'profile'        => $profile,
            'pengalaman'     => $worker->pengalaman,
            'skills'         => $profile?->skills ?? [],
            'interests'      => $profile?->interests ?? [],
            'educationLabel' => self::EDUCATION_LABELS[$dataDiri?->education_level] ?? $dataDiri?->education_level,
            'links'          => $links,
            'photoDataUri'   => $photoDataUri,
        ])->setPaper('a4', 'portrait');

        $filename = 'CV-' . (Str::slug($worker->name ?: 'pelamar') ?: 'pelamar') . '.pdf';

        return $pdf->download($filename);
    }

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
