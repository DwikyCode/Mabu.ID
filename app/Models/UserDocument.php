<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class UserDocument extends Model
{
    use MassPrunable;

    public const RETENTION_YEARS = 1;

    public const CATEGORIES = [
        'surat_lamaran'    => 'Surat Lamaran',
        'surat_keterangan' => 'Surat Keterangan',
        'surat_izin'       => 'Surat Izin',
        'lainnya'          => 'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'category',
        'recipient',
        'recipient_employer_id',
        'content',
        'document_date',
        'sent_at',
        'expires_at',
    ];

    protected $casts = [
        'document_date' => 'date',
        'sent_at'       => 'datetime',
        'expires_at'    => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (UserDocument $document): void {
            if ($document->expires_at === null) {
                $baseTime = $document->created_at instanceof CarbonInterface
                    ? $document->created_at
                    : now();

                $document->expires_at = Carbon::instance($baseTime)->copy()->addYears(self::RETENTION_YEARS);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recipientEmployer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_employer_id');
    }

    public function isSent(): bool
    {
        return $this->recipient_employer_id !== null && $this->sent_at !== null;
    }

    public function recipientDisplayName(): string
    {
        if (filled($this->recipient)) {
            return (string) $this->recipient;
        }

        if ($this->relationLoaded('recipientEmployer') && $this->recipientEmployer !== null) {
            return $this->recipientEmployer->usaha?->nama_usaha ?: $this->recipientEmployer->name;
        }

        return '-';
    }

    /**
     * Query surat yang sudah melewati masa retensi 1 tahun untuk Laravel model:prune.
     */
    public function prunable(): Builder
    {
        return static::expired();
    }

    /**
     * Scope surat yang sudah berusia >= 1 tahun atau melewati expires_at.
     */
    public function scopeExpired(Builder $query, ?CarbonInterface $referenceTime = null): Builder
    {
        $now = $referenceTime ? Carbon::instance($referenceTime) : now();
        $cutoff = $now->copy()->subYears(self::RETENTION_YEARS);

        return $query->where(function (Builder $q) use ($now, $cutoff): void {
            $q->where(function (Builder $byExpiry) use ($now): void {
                $byExpiry->whereNotNull('expires_at')
                    ->where('expires_at', '<=', $now);
            })->orWhere('created_at', '<=', $cutoff);
        });
    }

    /**
     * Scope surat yang masih aktif (belum berusia 1 tahun).
     */
    public function scopeActive(Builder $query, ?CarbonInterface $referenceTime = null): Builder
    {
        $now = $referenceTime ? Carbon::instance($referenceTime) : now();
        $cutoff = $now->copy()->subYears(self::RETENTION_YEARS);

        return $query
            ->where(function (Builder $q) use ($now): void {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', $now);
            })
            ->where('created_at', '>', $cutoff);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function expiresAt(): Carbon
    {
        if ($this->expires_at instanceof CarbonInterface) {
            return Carbon::instance($this->expires_at);
        }

        $baseTime = $this->created_at instanceof CarbonInterface
            ? Carbon::instance($this->created_at)
            : now();

        return $baseTime->copy()->addYears(self::RETENTION_YEARS);
    }

    public function isExpired(?CarbonInterface $referenceTime = null): bool
    {
        $now = $referenceTime ? Carbon::instance($referenceTime) : now();
        $cutoff = $now->copy()->subYears(self::RETENTION_YEARS);

        if ($this->expires_at instanceof CarbonInterface && $this->expires_at->lessThanOrEqualTo($now)) {
            return true;
        }

        return $this->created_at instanceof CarbonInterface
            && $this->created_at->lessThanOrEqualTo($cutoff);
    }

    public function remainingDays(?CarbonInterface $referenceTime = null): int
    {
        $now = $referenceTime ? Carbon::instance($referenceTime) : now();

        return max(0, (int) $now->diffInDays($this->expiresAt(), false));
    }
}
