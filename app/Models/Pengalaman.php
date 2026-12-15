<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengalaman extends Model
{
    // Wajib: tanpa ini Laravel menebak nama tabel "pengalamen".
    protected $table = 'pengalaman';

    public const JENIS_PEKERJAAN = [
        'part_time'    => 'Paruh waktu',
        'full_time'    => 'Penuh waktu',
        'freelance'    => 'Lepas / harian',
        'internship'   => 'Magang',
        'organization' => 'Organisasi / relawan',
    ];

    protected $fillable = [
        'user_id',
        'job_type',
        'position',
        'company',
        'start_date',
        'end_date',
        'is_current',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date'   => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}