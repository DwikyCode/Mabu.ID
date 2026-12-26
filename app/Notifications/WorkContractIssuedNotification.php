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
            : 'Lamaran Diterima & Kontrak Kerja Diterbitkan';

        $startDate = $this->contract->start_date?->translatedFormat('d M Y') ?? '-';
        $period = $this->contract->end_date
            ? "{$startDate} s/d {$this->contract->end_date->translatedFormat('d M Y')}"
            : "Mulai {$startDate}";

        $summary = "Jadwal: {$this->contract->schedule_summary} | Periode: {$period} | Gaji: {$this->contract->wageLabel()}.";

        if (filled($this->contract->additional_terms)) {
            $summary .= ' Ketentuan: ' . $this->contract->additional_terms;
        }

        $message = $this->isUpdated
            ? "Kontrak kerja ({$this->contract->contract_number}) untuk posisi {$this->contract->position_title} di {$this->contract->company_name} telah diperbarui. {$summary} Silakan cek detail lengkapnya di halaman Dokumen Saya."
            : "Selamat! Lamaran Anda untuk posisi {$this->contract->position_title} di {$this->contract->company_name} telah diterima dan kontrak kerja ({$this->contract->contract_number}) telah diterbitkan. {$summary} Silakan cek detail lengkapnya di halaman Dokumen Saya.";

        return [
            'kategori'           => 'kontrak',
            'judul'              => $title,
            'pesan'              => $message,
            'work_contract_id'   => $this->contract->id,
            'job_application_id' => $this->contract->job_application_id,
            'contract_number'    => $this->contract->contract_number,
            'company_name'       => $this->contract->company_name,
            'company_address'    => $this->contract->company_address,
            'position_title'     => $this->contract->position_title,
            'contract_type'      => $this->contract->contract_type,
            'schedule_summary'   => $this->contract->schedule_summary,
            'start_date'         => $this->contract->start_date?->toDateString(),
            'end_date'           => $this->contract->end_date?->toDateString(),
            'wage_amount'        => $this->contract->wage_amount,
            'wage_unit'          => $this->contract->wage_unit,
            'wage_label'         => $this->contract->wageLabel(),
            'additional_terms'   => $this->contract->additional_terms,
            'status'             => $this->contract->status,
        ];
    }
}
