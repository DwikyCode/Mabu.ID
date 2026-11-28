<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    public const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    public const CATEGORIES = ['kuliah', 'kerja', 'reminder'];

    // Jeda transit minimal (menit) kalau salah satu jadwal adalah shift kerja.
    public const TRANSIT_BUFFER = 30;

    protected $fillable = [
        'user_id', 'category', 'title', 'day',
        'start_time', 'end_time', 'location', 'sks',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** "08:30" atau "08:30:00" -> menit sejak 00:00 */
    public static function minutes(string $time): int
    {
        [$h, $m] = array_map('intval', explode(':', $time));

        return $h * 60 + $m;
    }

    /**
     * Cari jadwal user yang bentrok di hari yang sama.
     * Reminder tidak dianggap bentrok. Kalau salah satu jadwal adalah shift kerja,
     * wajib ada jeda TRANSIT_BUFFER menit.
     */
    public static function findConflict(int $userId, string $category, string $day, string $start, string $end): ?self
    {
        $newStart = self::minutes($start);
        $newEnd = self::minutes($end);

        return static::where('user_id', $userId)
            ->where('day', $day)
            ->where('category', '!=', 'reminder')
            ->get()
            ->first(function (self $s) use ($category, $newStart, $newEnd) {
                $buffer = ($category === 'kerja' || $s->category === 'kerja') ? self::TRANSIT_BUFFER : 0;

                return self::minutes($s->start_time) < $newEnd + $buffer
                    && self::minutes($s->end_time) + $buffer > $newStart;
            });
    }
}