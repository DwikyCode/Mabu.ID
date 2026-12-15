<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserDocument extends Model
{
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
        'content',
        'document_date',
    ];

    protected $casts = [
        'document_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }
}
