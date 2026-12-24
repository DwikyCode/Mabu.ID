<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends Model
{
    public const CATEGORIES = [
        'f-b'               => 'F&B & Barista',
        'admin-operasional' => 'Admin & Operasional',
        'kasir-retail'      => 'Kasir & Retail',
        'tutor-edukasi'     => 'Tutor & Edukasi',
        'desain-media'      => 'Desain & Media',
    ];

    public const CONTRACTS = [
        'part-time' => 'Paruh Waktu (Part-Time)',
        'harian'    => 'Harian / Kasual Event',
        'magang'    => 'Magang UMKM',
    ];

    public const STATUS_DRAFT     = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_CLOSED    = 'closed';
    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PUBLISHED,
        self::STATUS_CLOSED,
        self::STATUS_COMPLETED,
    ];

    public const TIME_SLOTS = [
        'sore'        => 'Shift Sore (17:00+)',
        'akhir-pekan' => 'Akhir Pekan (Sabtu - Minggu)',
        'pagi'        => 'Pagi (Sebelum Kelas)',
        'fleksibel'   => 'Fleksibel / Jam Bebas',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'company_name',
        'description',
        'category',
        'contract_type',
        'time_slot',
        'wage',
        'wage_unit',
        'location',
        'province_code',
        'province_name',
        'regency_code',
        'regency_name',
        'latitude',
        'longitude',
        'is_remote',
        'cover_image',
        'status',
        'published_at',
    ];

    protected $casts = [
        'wage'         => 'integer',
        'latitude'     => 'float',
        'longitude'    => 'float',
        'is_remote'    => 'boolean',
        'published_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    /** Hanya lowongan yang sudah dipublikasikan perusahaan. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    protected function companyLabel(): Attribute
    {
        return Attribute::get(fn () => $this->company_name ?: ($this->user?->name ?? 'Perusahaan'));
    }

    protected function initials(): Attribute
    {
        return Attribute::get(function () {
            $words = preg_split('/\s+/', trim($this->company_label), -1, PREG_SPLIT_NO_EMPTY);

            return collect($words)
                ->take(2)
                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                ->implode('');
        });
    }

    protected function wageLabel(): Attribute
    {
        return Attribute::get(fn () => 'Rp ' . number_format($this->wage, 0, ',', '.'));
    }

    /** Label kecil di kartu lowongan, dibentuk dari data asli lowongan. */
    protected function tags(): Attribute
    {
        return Attribute::get(function () {
            $tags = [];

            if ($label = self::CONTRACTS[$this->contract_type] ?? null) {
                $tags[] = ['label' => $label, 'class' => 'bg-primary-light text-primary'];
            }
            if ($label = self::TIME_SLOTS[$this->time_slot] ?? null) {
                $tags[] = ['label' => $label, 'class' => 'bg-emerald-50 text-tertiary-container'];
            }
            if ($this->is_remote) {
                $tags[] = ['label' => 'Remote', 'class' => 'bg-surface-container-high text-muted', 'icon' => 'laptop_mac'];
            }

            return $tags;
        });
    }
}