<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'study_program_id',
        'course_code',
        'course_name',
        'semester',
        'credits',
        'quota_needed',
        'is_active',
    ];

    protected $casts = [
        'semester' => 'integer',
        'credits' => 'integer',
        'quota_needed' => 'integer',
        'is_active' => 'boolean',
    ];

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function takenCourses(): HasMany
    {
        return $this->hasMany(TakenCourse::class);
    }
}
