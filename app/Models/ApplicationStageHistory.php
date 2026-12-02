<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Audit trail entry recording applicant movement between hiring stages.
 */
class ApplicationStageHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'from_stage',
        'to_stage',
        'changed_by',
        'remarks',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
