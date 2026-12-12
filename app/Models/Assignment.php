<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Assignment extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'file_path',
        'file_name',
        'deadline',
        'max_attempts',
        'created_by',
        'is_published',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'is_published' => 'boolean',
        'max_attempts' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function isOverdue(): bool
    {
        return now()->isAfter($this->deadline);
    }
    public function reminders(): HasMany
    {
        return $this->hasMany(AssignmentReminder::class);
    }
}
