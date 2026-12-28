<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampusEmailOtp extends Model
{
    public const MAX_ATTEMPTS = 5;
    public const EXPIRY_MINUTES = 10;

    protected $fillable = [
        'email',
        'campus_name',
        'code_hash',
        'attempts',
        'expires_at',
        'verified_at',
    ];

    protected $casts = [
        'attempts'    => 'integer',
        'expires_at'  => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }

    public function hasExceededAttempts(): bool
    {
        return $this->attempts >= self::MAX_ATTEMPTS;
    }
}
