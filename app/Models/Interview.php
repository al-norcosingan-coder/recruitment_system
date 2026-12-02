<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Scheduled interview and hiring manager evaluation scorecard.
 */
class Interview extends Model
{
    use HasFactory;

    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'application_id',
        'interviewer_id',
        'scheduled_at',
        'mode',
        'location_or_link',
        'status',
        'evaluation_score',
        'evaluation_feedback',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'evaluation_score' => 'integer',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }
}
