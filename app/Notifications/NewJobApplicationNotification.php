<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewJobApplicationNotification extends Notification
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
        $this->application->loadMissing(['user', 'jobPosting']);

        $applicantName = $this->application->user?->name ?? 'Pelamar';
        $positionTitle = $this->application->jobPosting?->title ?? 'Lowongan Kerja';

        return [
            'kategori'           => 'lowongan',
            'judul'              => 'Pelamar Baru Masuk',
            'pesan'              => "{$applicantName} melamar untuk posisi {$positionTitle}. Tinjau profil pelamar dan kelola lamaran di halaman Generate Kontrak atau Daftar Pelamar.",
            'job_application_id' => $this->application->id,
            'job_posting_id'     => $this->application->job_posting_id,
            'applicant_name'     => $applicantName,
            'position_title'     => $positionTitle,
        ];
    }
}
