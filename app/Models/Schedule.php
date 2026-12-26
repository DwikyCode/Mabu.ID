<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    public const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public const CATEGORIES = ['kuliah', 'kerja', 'reminder'];

    protected $fillable = [
        'user_id',
        'job_application_id',
        'work_contract_id',
        'category',
        'title',
        'day',
        'location',
        'start_time',
        'end_time',
        'sks',
    ];

    protected $casts = [
        'sks' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function workContract(): BelongsTo
    {
        return $this->belongsTo(WorkContract::class);
    }

    /**
     * Helper untuk partial schedule-card lama: ubah jam ("HH:MM", "HH:MM:SS", atau objek tanggal)
     * menjadi menit sejak 00:00. Static, jadi bisa dipanggil Schedule::minutes($x) maupun $item->minutes($x).
     */
    public static function minutes(mixed $time): int
    {
        if ($time instanceof \DateTimeInterface) {
            return ((int) $time->format('G')) * 60 + (int) $time->format('i');
        }

        [$h, $m] = array_map('intval', explode(':', (string) $time));

        return $h * 60 + $m;
    }

    /**
     * Cari jadwal lain milik user yang bentrok di hari dan jam yang sama.
     * Jadwal yang hanya "bersambung" (selesai 10:00, lainnya mulai 10:00) tidak dianggap bentrok.
     */
    public static function findConflict(int $userId, string $day, string $start, string $end, ?int $ignoreId = null): ?self
    {
        $start = strlen($start) === 5 ? $start . ':00' : $start;
        $end = strlen($end) === 5 ? $end . ':00' : $end;

        return static::query()
            ->where('user_id', $userId)
            ->where('day', $day)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->first();
    }
}