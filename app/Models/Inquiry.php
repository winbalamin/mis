<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    public const STATUSES = ['new', 'reviewed', 'closed'];

    protected $fillable = [
        'full_name',
        'organization',
        'job_title',
        'email',
        'year_of_birth',
        'phone',
        'course_id',
        'program_interest',
        'preferred_format',
        'message',
        'status',
        'locale',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
