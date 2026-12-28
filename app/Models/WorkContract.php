<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkContract extends Model
{
    public const STATUS_ISSUED = 'issued';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_ENDED  = 'ended';

    public const STATUS_LABELS = [
        self::STATUS_ISSUED => 'Diterbitkan',
        self::STATUS_ACTIVE => 'Aktif',
        self::STATUS_ENDED  => 'Berakhir',
    ];

    protected $fillable = [
        'job_application_id',
        'job_posting_id',
        'employer_id',
        'worker_id',
        'contract_number',
        'company_name',
        'company_address',
        'worker_name',
        'worker_email',
        'worker_phone',
        'worker_address',
        'position_title',
        'contract_type',
        'schedule_summary',
        'start_date',
        'end_date',
        'wage_amount',
        'wage_unit',
        'additional_terms',
        'status',
        'issued_at',
    ];

    protected $casts = [
        'start_date'  => 'date',
        'end_date'    => 'date',
        'wage_amount' => 'integer',
        'issued_at'   => 'datetime',
    ];

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function worker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    public function wageLabel(): string
    {
        $formatted = 'Rp ' . number_format((int) $this->wage_amount, 0, ',', '.');

        return filled($this->wage_unit) ? "{$formatted} {$this->wage_unit}" : $formatted;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }
}
