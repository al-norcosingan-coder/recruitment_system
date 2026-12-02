<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_HR_RECRUITER = 'hr_recruiter';
    public const ROLE_HIRING_MANAGER = 'hiring_manager';
    public const ROLE_APPLICANT = 'applicant';

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_HR_RECRUITER,
        self::ROLE_HIRING_MANAGER,
        self::ROLE_APPLICANT,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'is_active',
        'privacy_consent_at',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'privacy_consent_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function candidateProfile()
    {
        return $this->hasOne(CandidateProfile::class);
    }

    public function resumes()
    {
        return $this->hasMany(Resume::class);
    }

    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class, 'created_by');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'applicant_id');
    }
}
