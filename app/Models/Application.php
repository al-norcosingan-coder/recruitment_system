<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Candidate application tracked across standardized ATS hiring stages.
 */
class Application extends Model
{
    use HasFactory;

    public const STAGE_SUBMITTED = 'submitted';
    public const STAGE_SCREENING = 'screening';
    public const STAGE_SHORTLISTED = 'shortlisted';
    public const STAGE_INTERVIEW = 'interview';
    public const STAGE_OFFER = 'offer';
    public const STAGE_HIRED = 'hired';
    public const STAGE_REJECTED = 'rejected';
    public const STAGE_WITHDRAWN = 'withdrawn';

    public const STAGES = [
        self::STAGE_SUBMITTED,
        self::STAGE_SCREENING,
        self::STAGE_SHORTLISTED,
        self::STAGE_INTERVIEW,
        self::STAGE_OFFER,
        self::STAGE_HIRED,
        self::STAGE_REJECTED,
        self::STAGE_WITHDRAWN,
    ];

    protected $fillable = [
        'job_posting_id',
        'applicant_id',
        'resume_id',
        'current_stage',
        'human_decision_by',
        'human_decision_note',
        'applied_at',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
    ];

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function applicant()
    {
        return $this->belongsTo(User::class, 'applicant_id');
    }

    public function resume()
    {
        return $this->belongsTo(Resume::class);
    }

    public function decisionMaker()
    {
        return $this->belongsTo(User::class, 'human_decision_by');
    }

    public function matchResult()
    {
        return $this->hasOne(AiMatchResult::class);
    }

    public function stageHistories()
    {
        return $this->hasMany(ApplicationStageHistory::class);
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class);
    }

    public function notes()
    {
        return $this->hasMany(CandidateNote::class);
    }
}
