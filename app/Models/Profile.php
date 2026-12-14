<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'interests',
        'skills',
        'linkedin_url',
        'instagram_url',
        'portfolio_url',
        'custom_urls',
    ];

    protected $casts = [
        'interests'   => 'array',
        'skills'      => 'array',
        'custom_urls' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Persentase kelengkapan profil (0-100). */
    public function completeness(User $user): int
    {
        $checks = [
            filled($user->name),
            filled($user->email),
            filled($user->phone),
            filled($user->dataDiri?->campus),
            filled($user->dataDiri?->photo_path),
            !empty($this->interests),
            filled($this->linkedin_url),
            filled($this->instagram_url),
            filled($this->portfolio_url),
        ];

        return (int) round(count(array_filter($checks)) / count($checks) * 100);
    }
}