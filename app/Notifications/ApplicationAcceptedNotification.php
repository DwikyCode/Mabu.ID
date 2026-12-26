<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationAcceptedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly JobApplication $application,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $this->application->loadMissing(['jobPosting.user.usaha']);

        $job = $this->application->jobPosting;
        $positionTitle = $job?->title ?? 'Lowongan Kerja';
        $companyName = $job?->user?->usaha?->nama_usaha
            ?: ($job?->company_label ?? 'Perusahaan');

        $message = "Selamat! Lamaran Anda untuk posisi {$positionTitle} di {$companyName} telah diterima. Silakan pantau halaman Dokumen Saya untuk melihat kontrak kerja Anda.";

        if (filled($this->application->interview_notes)) {
            $message .= ' Catatan perusahaan: ' . $this->application->interview_notes;
        }

        return [
            'kategori'           => 'lowongan',
            'judul'              => 'Lamaran Diterima!',
            'pesan'              => $message,
            'job_application_id' => $this->application->id,
            'job_posting_id'     => $job?->id,
            'company_name'       => $companyName,
            'position_title'     => $positionTitle,
            'status'             => JobApplication::STATUS_ACCEPTED,
        ];
    }
}
