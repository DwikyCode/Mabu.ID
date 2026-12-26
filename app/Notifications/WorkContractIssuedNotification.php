<?php

namespace App\Notifications;

use App\Models\WorkContract;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WorkContractIssuedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly WorkContract $contract,
        public readonly bool $isUpdated = false,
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
        $title = $this->isUpdated
            ? 'Kontrak Kerja Diperbarui'
            : 'Kontrak Kerja Diterbitkan';

        $message = $this->isUpdated
            ? "Kontrak kerja ({$this->contract->contract_number}) untuk posisi {$this->contract->position_title} di {$this->contract->company_name} telah diperbarui. Silakan cek detailnya di halaman Dokumen Saya."
            : "Kontrak kerja ({$this->contract->contract_number}) untuk posisi {$this->contract->position_title} di {$this->contract->company_name} telah diterbitkan. Silakan cek detailnya di halaman Dokumen Saya.";

        return [
            'kategori'           => 'kontrak',
            'judul'              => $title,
            'pesan'              => $message,
            'work_contract_id'   => $this->contract->id,
            'job_application_id' => $this->contract->job_application_id,
            'contract_number'    => $this->contract->contract_number,
            'company_name'       => $this->contract->company_name,
            'position_title'     => $this->contract->position_title,
            'status'             => $this->contract->status,
        ];
    }
}
