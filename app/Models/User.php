<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Notifications\VerifyEmailNotification;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    protected $fillable = [
        'student_number',
        'full_name',
        'email',
        'email_verified_at',
        'phone_number',
        'password',
        'faculty_id',
        'study_program_id',
        'class_id',
        'place_of_birth',
        'date_of_birth',
        'gender',
        'province',
        'regency',
        'subdistrict',
        'village',
        'address',
        'gpa',
        'profile',
        'is_verified_applicant',
        'certificate_file',
        'status_account',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'gpa' => 'decimal:2',
            'is_verified_applicant' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function classGroup(): BelongsTo
    {
        return $this->belongsTo(ClassGroup::class, 'class_id');
    }

    public function userExperiences(): HasMany
    {
        return $this->hasMany(UserExperience::class, 'user_id');
    }

    public function userDocument(): HasOne
    {
        return $this->hasOne(UserDocument::class, 'user_id');
    }

    public function takenCourses(): HasMany
    {
        return $this->hasMany(TakenCourse::class, 'user_id');
    }
}