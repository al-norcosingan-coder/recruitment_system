<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Explainable AI candidate-job compatibility score and skill-gap breakdown.
 */
class AiMatchResult extends Model
{
    use HasFactory;

    public const MODE_SIMULATED = 'simulated';
    public const MODE_SBERT = 'sbert';

    protected $fillable = [
        'application_id',
        'overall_score',
        'skills_score',
        'experience_score',
        'education_score',
        'matched_skills',
        'missing_skills',
        'explanation_summary',
        'scoring_mode',
        'screened_at',
    ];

    protected $casts = [
        'overall_score' => 'float',
        'skills_score' => 'float',
        'experience_score' => 'float',
        'education_score' => 'float',
        'matched_skills' => 'array',
        'missing_skills' => 'array',
        'screened_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
