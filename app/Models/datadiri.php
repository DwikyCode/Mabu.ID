<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataDiri extends Model
{
    protected $table = 'data_diri';

    protected $fillable = [
        'user_id',
        'photo_path',
        'birth_date',
        'gender',
        'address',
        'education_level',
        'campus',
        'major',
        'semester',
        'bio',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'semester'   => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}