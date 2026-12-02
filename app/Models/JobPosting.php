<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Job vacancy created by HR personnel with skill, experience, and education criteria.
 */
class JobPosting extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'created_by',
        'title',
        'department',
        'employment_type',
        'location',
        'description',
        'required_skills',
        'preferred_skills',
        'min_experience_years',
        'education_requirement',
        'status',
        'published_at',
        'closes_at',
    ];

    protected $casts = [
        'required_skills' => 'array',
        'preferred_skills' => 'array',
        'min_experience_years' => 'integer',
        'published_at' => 'datetime',
        'closes_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
