<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Usaha extends Model
{
    protected $table = 'usaha';

    public const JENIS_USAHA = [
        'kuliner' => 'Warung Kopi / Kuliner',
        'umkm'    => 'UMKM',
        'booth'   => 'Booth Penjualan',
        'rumahan' => 'Usaha Rumahan',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'nama_usaha',
        'jenis_usaha',
        'alamat',
        'province_code',
        'province_name',
        'regency_code',
        'regency_name',
        'deskripsi',
        'logo_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
