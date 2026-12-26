<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JobApplication extends Model
{
    public const STATUS_PENDING   = 'pending';
    public const STATUS_REVIEWING = 'reviewing';
    public const STATUS_INTERVIEW = 'interview';
    public const STATUS_ACCEPTED  = 'accepted';
    public const STATUS_REJECTED  = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_REVIEWING,
        self::STATUS_INTERVIEW,
        self::STATUS_ACCEPTED,
        self::STATUS_REJECTED,
    ];

    public const STATUS_LABELS = [
        self::STATUS_PENDING   => 'Dikirim',
        self::STATUS_REVIEWING => 'Diproses',
        self::STATUS_INTERVIEW => 'Wawancara',
        self::STATUS_ACCEPTED  => 'Diterima',
        self::STATUS_REJECTED  => 'Ditolak',
    ];

    public const STATUS_BADGES = [
        self::STATUS_PENDING   => ['bg' => 'bg-slate-100 text-slate-700', 'dot' => 'bg-slate-500'],
        self::STATUS_REVIEWING => ['bg' => 'bg-amber-100 text-amber-800', 'dot' => 'bg-amber-600'],
        self::STATUS_INTERVIEW => ['bg' => 'bg-blue-100 text-blue-800', 'dot' => 'bg-primary'],
        self::STATUS_ACCEPTED  => ['bg' => 'bg-emerald-100 text-emerald-800', 'dot' => 'bg-emerald-600'],
        self::STATUS_REJECTED  => ['bg' => 'bg-rose-100 text-rose-800', 'dot' => 'bg-rose-600'],
    ];

    protected $fillable = [
        'job_posting_id',
        'user_id',
        'status',
        'cover_note',
        'interview_notes',
        'applied_at',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
    ];

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workContract(): HasOne
    {
        return $this->hasOne(WorkContract::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadge(): array
    {
        return self::STATUS_BADGES[$this->status] ?? self::STATUS_BADGES[self::STATUS_PENDING];
    }
}
