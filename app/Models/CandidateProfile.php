<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Structured applicant profile used alongside uploaded resumes for candidate-job matching.
 */
class CandidateProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'location',
        'headline',
        'years_experience',
        'highest_education',
        'skills',
        'summary',
    ];

    protected $casts = [
        'years_experience' => 'integer',
        'skills' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
