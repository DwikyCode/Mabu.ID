<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilUsaha extends Model
{
    protected $table = 'profil_usaha';

    protected $fillable = [
        'user_id',
        'bidang_usaha',
        'instagram_url',
        'website_url',
        'custom_urls',
    ];

    protected $casts = [
        'bidang_usaha' => 'array',
        'custom_urls'  => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
