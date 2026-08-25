<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\TakenCourse;
use App\Models\UserDocument;
use App\Models\UserExperience;
use App\Models\SystemEventSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display user dashboard
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check if user exists
        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'Silakan login terlebih dahulu.']);
        }

        // User profile completion status
        $profileCompletion = $this->getProfileCompletion($user);

        // Document status
        $documentStatus = $this->getDocumentStatus($user);

        // Experience summary
        $experienceSummary = $this->getExperienceSummary($user);

        // Academic information
        $academicInfo = $this->getAcademicInfo($user);

        // Registration status
        $registrationStatus = $this->getRegistrationStatus($user);

        // Active events
        $activeEvents = $this->getActiveEvents();

        // Recent announcements
        $recentAnnouncements = $this->getRecentAnnouncements();

        // Next steps for user
        $nextSteps = $this->getNextSteps($user);

        return view('user.dashboard', compact(
            'user',
            'profileCompletion',
            'documentStatus',
            'experienceSummary',
            'academicInfo',
            'registrationStatus',
            'activeEvents',
            'recentAnnouncements',
            'nextSteps'
        ));
    }

    /**
     * Get profile completion percentage
     */
    private function getProfileCompletion($user)
    {
        $completed = 0;
        $total = 15; // Total required fields

        // Personal information
        if ($user->full_name) $completed++;
        if ($user->email) $completed++;
        if ($user->phone_number) $completed++;
        if ($user->place_of_birth) $completed++;
        if ($user->date_of_birth) $completed++;
        if ($user->gender) $completed++;
        if ($user->address) $completed++;
        if ($user->gpa) $completed++;
        if ($user->profile) $completed++;

        // Academic information
        if ($user->faculty_id) $completed++;
        if ($user->study_program_id) $completed++;
        if ($user->class_id) $completed++;

        // Location information
        if ($user->province) $completed++;
        if ($user->regency) $completed++;

        return [
            'percentage' => min(100, round(($completed / $total) * 100, 1)),
            'completed' => $completed,
            'total' => $total,
            'items' => [
                'full_name' => (bool) $user->full_name,
                'email' => (bool) $user->email,
                'phone_number' => (bool) $user->phone_number,
                'place_of_birth' => (bool) $user->place_of_birth,
                'date_of_birth' => (bool) $user->date_of_birth,
                'gender' => (bool) $user->gender,
                'address' => (bool) $user->address,
                'gpa' => (bool) $user->gpa,
                'profile' => (bool) $user->profile,
                'faculty' => (bool) $user->faculty_id,
                'study_program' => (bool) $user->study_program_id,
                'class' => (bool) $user->class_id,
                'province' => (bool) $user->province,
                'regency' => (bool) $user->regency,
            ]
        ];
    }

    /**
     * Get document status
     */
    private function getDocumentStatus($user)
    {
        $documents = $user->userDocument;

        if (!$documents) {
            return [
                'completed' => 0,
                'total' => 5,
                'items' => [
                    'student_card' => false,
                    'application_letter' => false,
                    'cv' => false,
                    'latest_transcript' => false,
                    'statement_letter' => false,
                ]
            ];
        }

        return [
            'completed' => collect([
                $documents->student_card_file,
                $documents->application_letter_file,
                $documents->cv_file,
                $documents->latest_transcript_file,
                $documents->statement_letter_file,
            ])->filter()->count(),
            'total' => 5,
            'items' => [
                'student_card' => (bool) $documents->student_card_file,
                'application_letter' => (bool) $documents->application_letter_file,
                'cv' => (bool) $documents->cv_file,
                'latest_transcript' => (bool) $documents->latest_transcript_file,
                'statement_letter' => (bool) $documents->statement_letter_file,
            ]
        ];
    }

    /**
     * Get experience summary
     */
    private function getExperienceSummary($user)
    {
        // Use the correct relationship name 'userExperiences'
        $experiences = $user->userExperiences;

        // Check if experiences exist
        if (!$experiences || $experiences->isEmpty()) {
            return [
                'total' => 0,
                'by_type' => [
                    'work' => 0,
                    'organizational' => 0,
                    'teaching_assistant' => 0,
                    'volunteering' => 0,
                    'other' => 0,
                ],
                'recent' => collect()
            ];
        }

        return [
            'total' => $experiences->count(),
            'by_type' => [
                'work' => $experiences->where('experience_type', 'work')->count(),
                'organizational' => $experiences->where('experience_type', 'organizational')->count(),
                'teaching_assistant' => $experiences->where('experience_type', 'teaching_assistant')->count(),
                'volunteering' => $experiences->where('experience_type', 'volunteering')->count(),
                'other' => $experiences->where('experience_type', 'other')->count(),
            ],
            'recent' => $experiences->take(3)->map(function ($exp) {
                return [
                    'title' => $exp->title,
                    'organization' => $exp->organization_name,
                    'type' => $exp->experience_type,
                    'period' => $exp->start_date->format('M Y') .
                        ($exp->is_current ? ' - Sekarang' : ($exp->end_date ? ' - ' . Carbon::parse($exp->end_date)->format('M Y') : '')),
                ];
            })
        ];
    }

    /**
     * Get academic information
     */
    private function getAcademicInfo($user)
    {
        $takenCourses = $user->takenCourses;
        $totalCredits = 0;

        if ($takenCourses && $takenCourses->isNotEmpty()) {
            foreach ($takenCourses as $taken) {
                if ($taken->course) {
                    $totalCredits += $taken->course->credits;
                }
            }
        }

        return [
            'student_number' => $user->student_number,
            'faculty' => $user->faculty->faculty_name ?? 'Belum diisi',
            'study_program' => $user->studyProgram->program_name ?? 'Belum diisi',
            'class' => $user->classGroup->class_name ?? 'Belum diisi',
            'gpa' => $user->gpa,
            'taken_courses' => $takenCourses ? $takenCourses->count() : 0,
            'total_credits' => $totalCredits,
        ];
    }

    /**
     * Get registration status
     */
    private function getRegistrationStatus($user)
    {
        return [
            'is_verified' => $user->is_verified_applicant,
            'status_account' => $user->status_account ?? 'inactive',
            'has_documents' => (bool) $user->userDocument,
            'documents_complete' => $this->isDocumentsComplete($user),
            'profile_complete' => $this->isProfileComplete($user),
            'status' => $this->determineRegistrationStatus($user),
        ];
    }

    private function isDocumentsComplete($user)
    {
        $documents = $user->userDocument;
        if (!$documents) return false;

        return (bool) $documents->student_card_file
            && (bool) $documents->cv_file
            && (bool) $documents->latest_transcript_file;
    }

    private function isProfileComplete($user)
    {
        return (bool) $user->full_name
            && (bool) $user->email
            && (bool) $user->phone_number
            && (bool) $user->gpa
            && (bool) $user->faculty_id
            && (bool) $user->study_program_id;
    }

    private function determineRegistrationStatus($user)
    {
        if ($user->is_verified_applicant && $this->isDocumentsComplete($user)) {
            return 'completed';
        } elseif ($user->is_verified_applicant) {
            return 'documents_pending';
        } elseif ($this->isProfileComplete($user)) {
            return 'verification_pending';
        } else {
            return 'profile_incomplete';
        }
    }

    /**
     * Get active events for user
     */
    private function getActiveEvents()
    {
        try {
            return SystemEventSetting::where('is_active', true)
                ->where(function ($query) {
                    $query->whereNull('end_at')
                        ->orWhere('end_at', '>=', Carbon::now());
                })
                ->get()
                ->map(function ($event) {
                    return [
                        'id' => $event->id,
                        'event_key' => $event->event_key,
                        'event_name' => $event->event_name,
                        'description' => $event->description,
                        'start_at' => $event->start_at ? Carbon::parse($event->start_at)->format('d M Y H:i') : null,
                        'end_at' => $event->end_at ? Carbon::parse($event->end_at)->format('d M Y H:i') : null,
                    ];
                });
        } catch (\Exception $e) {
            return collect();
        }
    }

    /**
     * Get recent announcements (simulated)
     */
    private function getRecentAnnouncements()
    {
        // This could be fetched from an announcements table if exists
        return collect([
            (object) [
                'title' => 'Pendaftaran Asisten Praktikum Dibuka',
                'content' => 'Pendaftaran asisten praktikum untuk semester genap 2025/2026 telah dibuka. Segera lengkapi berkas Anda.',
                'date' => Carbon::now()->subDays(2)->format('d M Y'),
            ],
            (object) [
                'title' => 'Perpanjangan Batas Waktu Pendaftaran',
                'content' => 'Batas waktu pendaftaran diperpanjang hingga 30 Juni 2026.',
                'date' => Carbon::now()->subDays(5)->format('d M Y'),
            ],
        ]);
    }

    /**
     * Get next steps for user
     */
    private function getNextSteps($user)
    {
        $steps = [];

        if (!$user->profile) {
            $steps[] = [
                'title' => 'Upload Foto Profil',
                'description' => 'Upload foto profil Anda untuk melengkapi identitas',
                'route' => route('user.profile.edit'),
                'priority' => 1,
            ];
        }

        if (!$user->gpa) {
            $steps[] = [
                'title' => 'Isi IPK',
                'description' => 'Masukkan IPK terakhir Anda',
                'route' => route('user.profile.edit'),
                'priority' => 2,
            ];
        }

        if (!$this->isDocumentsComplete($user)) {
            $steps[] = [
                'title' => 'Upload Dokumen Persyaratan',
                'description' => 'Upload KTM, CV, dan Transkrip Nilai terbaru',
                'route' => route('user.documents.index'),
                'priority' => 3,
            ];
        }

        if (!$user->is_verified_applicant && $this->isProfileComplete($user)) {
            $steps[] = [
                'title' => 'Ajukan Verifikasi',
                'description' => 'Ajukan verifikasi akun untuk melanjutkan pendaftaran',
                'route' => route('user.verification.request'),
                'priority' => 4,
            ];
        }

        if ($user->is_verified_applicant && $this->isDocumentsComplete($user)) {
            $steps[] = [
                'title' => 'Pendaftaran Selesai',
                'description' => 'Selamat! Anda telah menyelesaikan semua persyaratan pendaftaran',
                'route' => null,
                'priority' => 5,
            ];
        }

        return collect($steps)->sortBy('priority');
    }

    /**
     * Get course recommendations based on taken courses
     */
    public function getCourseRecommendations()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $takenCourseIds = $user->takenCourses()->pluck('course_id')->toArray();

        // Get courses that haven't been taken
        $recommendations = Course::where('is_active', true)
            ->whereNotIn('id', $takenCourseIds)
            ->where('study_program_id', $user->study_program_id)
            ->orderBy('semester')
            ->take(5)
            ->get();

        return $recommendations;
    }
}