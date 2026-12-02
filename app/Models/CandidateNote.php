<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Centralized recruiter or hiring manager note attached to an application.
 */
class CandidateNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'author_id',
        'note',
        'is_internal',
    ];

    protected $casts = [
        'is_internal' => 'boolean',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
