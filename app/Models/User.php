<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'phone', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_JOBSEEKER = 'jobseeker';
    public const ROLE_EMPLOYER  = 'employer';
    public const ROLE_ADMIN     = 'admin';

    public const ROLES = [
        self::ROLE_JOBSEEKER,
        self::ROLE_EMPLOYER,
        self::ROLE_ADMIN,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected static function booted(): void
    {
        static::created(function (User $user) {
            if ($user->isJobseeker()) {
                $user->profile()->create([]);
            }
        });
    }

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'password',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isJobseeker(): bool
    {
        return $this->role === self::ROLE_JOBSEEKER;
    }

    public function isEmployer(): bool
    {
        return $this->role === self::ROLE_EMPLOYER;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Default dashboard route name for the user's role.
     */
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN    => route('admin.main', absolute: false),
            self::ROLE_EMPLOYER => route('perusahaan.dashboard', absolute: false),
            default             => route('mabu.dashboard', absolute: false),
        };
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function dataDiri(): HasOne
    {
        return $this->hasOne(DataDiri::class);
    }

    public function pengalaman(): HasMany
    {
        return $this->hasMany(Pengalaman::class)->orderByDesc('start_date');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(UserDocument::class);
    }

    public function receivedDocuments(): HasMany
    {
        return $this->hasMany(UserDocument::class, 'recipient_employer_id');
    }

    public function usaha(): HasOne
    {
        return $this->hasOne(Usaha::class);
    }

    public function profilUsaha(): HasOne
    {
        return $this->hasOne(ProfilUsaha::class);
    }
}
