<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Uploaded digital resume (PDF/DOCX) and its extracted structured qualifications.
 */
class Resume extends Model
{
    use HasFactory;

    public const PARSE_PENDING = 'pending';
    public const PARSE_PARSED = 'parsed';
    public const PARSE_FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'original_filename',
        'file_path',
        'mime_type',
        'file_size',
        'raw_text',
        'parsed_skills',
        'parsed_experience',
        'parsed_education',
        'parse_status',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'parsed_skills' => 'array',
        'parsed_experience' => 'array',
        'parsed_education' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
