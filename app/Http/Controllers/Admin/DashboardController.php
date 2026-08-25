<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\Course;
use App\Models\UserDocument;
use App\Models\SystemEventSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard with statistics and charts
     */
    public function index()
    {
        $admin = Auth::guard('administrator')->user();

        // Statistics
        $stats = $this->getStatistics();

        // Recent registrations
        $recentRegistrations = $this->getRecentRegistrations();

        // Active events
        $activeEvents = $this->getActiveEvents();

        // Chart data
        $chartData = $this->getChartData();

        // Recent activities
        $recentActivities = $this->getRecentActivities();

        return view('admin.dashboard', compact(
            'admin',
            'stats',
            'recentRegistrations',
            'activeEvents',
            'chartData',
            'recentActivities'
        ));
    }

    /**
     * Get main statistics
     */
    private function getStatistics()
    {
        $totalUsers = User::count();
        $verifiedUsers = User::where('is_verified_applicant', true)->count();
        $pendingVerification = User::where('is_verified_applicant', false)->count();

        $activeUsers = User::where('status_account', 'active')->count();
        $inactiveUsers = User::where('status_account', 'inactive')->count();

        $totalCourses = Course::where('is_active', true)->count();
        $totalFaculties = Faculty::count();
        $totalPrograms = StudyProgram::count();

        $usersWithDocuments = UserDocument::whereNotNull('student_card_file')
            ->orWhereNotNull('cv_file')
            ->orWhereNotNull('latest_transcript_file')
            ->distinct('user_id')
            ->count();

        $averageGpa = User::whereNotNull('gpa')->avg('gpa');
        $gpaDistribution = $this->getGpaDistribution();

        return [
            'total_users' => $totalUsers,
            'verified_users' => $verifiedUsers,
            'pending_verification' => $pendingVerification,
            'active_users' => $activeUsers,
            'inactive_users' => $inactiveUsers,
            'total_courses' => $totalCourses,
            'total_faculties' => $totalFaculties,
            'total_programs' => $totalPrograms,
            'users_with_documents' => $usersWithDocuments,
            'average_gpa' => $averageGpa ? round($averageGpa, 2) : 0,
            'gpa_distribution' => $gpaDistribution,
            'verification_percentage' => $totalUsers > 0
                ? round(($verifiedUsers / $totalUsers) * 100, 1)
                : 0,
        ];
    }

    /**
     * Get GPA distribution
     */
    private function getGpaDistribution()
    {
        return [
            '3.50 - 4.00' => User::where('gpa', '>=', 3.50)->where('gpa', '<=', 4.00)->count(),
            '3.00 - 3.49' => User::where('gpa', '>=', 3.00)->where('gpa', '<', 3.50)->count(),
            '2.50 - 2.99' => User::where('gpa', '>=', 2.50)->where('gpa', '<', 3.00)->count(),
            '2.00 - 2.49' => User::where('gpa', '>=', 2.00)->where('gpa', '<', 2.50)->count(),
            '< 2.00' => User::where('gpa', '<', 2.00)->whereNotNull('gpa')->count(),
            'No GPA' => User::whereNull('gpa')->count(),
        ];
    }

    /**
     * Get recent registrations
     */
    private function getRecentRegistrations()
    {
        return User::with(['studyProgram.faculty', 'userDocument'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'student_number' => $user->student_number,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'program_name' => $user->studyProgram->program_name ?? '-',
                    'faculty_name' => $user->studyProgram->faculty->faculty_name ?? '-',
                    'is_verified' => $user->is_verified_applicant,
                    'status_account' => $user->status_account,
                    'has_documents' => $user->userDocument ? true : false,
                    'created_at' => $user->created_at->diffForHumans(),
                    'gpa' => $user->gpa,
                ];
            });
    }

    /**
     * Get chart data for dashboard
     */
    private function getChartData()
    {
        // Monthly registrations for the last 6 months
        $monthlyRegistrations = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('M Y');
            $count = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $monthlyRegistrations[$month] = $count;
        }

        // Verification status distribution
        $verificationStatus = [
            'Terverifikasi' => User::where('is_verified_applicant', true)->count(),
            'Belum Verifikasi' => User::where('is_verified_applicant', false)->count(),
        ];

        // Account status distribution
        $accountStatus = [
            'Aktif' => User::where('status_account', 'active')->count(),
            'Nonaktif' => User::where('status_account', 'inactive')->count(),
        ];

        // Gender distribution
        $genderDistribution = [
            'Laki-laki' => User::where('gender', 'male')->count(),
            'Perempuan' => User::where('gender', 'female')->count(),
            'Tidak Diketahui' => User::whereNull('gender')->count(),
        ];

        return [
            'monthly_registrations' => $monthlyRegistrations,
            'verification_status' => $verificationStatus,
            'account_status' => $accountStatus,
            'gender_distribution' => $genderDistribution,
        ];
    }

    /**
     * Get active events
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
     * Get recent activities
     */
    private function getRecentActivities()
    {
        $activities = collect();

        // Recent user registrations
        $recentUsers = User::latest()->take(5)->get()->map(function ($user) {
            return [
                'type' => 'registration',
                'user' => $user->full_name,
                'description' => "Mahasiswa {$user->full_name} ({$user->student_number}) mendaftar",
                'time' => $user->created_at->diffForHumans(),
                'icon' => 'user-plus',
                'color' => 'primary',
            ];
        });

        // Recent verifications
        $recentVerifications = User::where('is_verified_applicant', true)
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->map(function ($user) {
                return [
                    'type' => 'verification',
                    'user' => $user->full_name,
                    'description' => "Akun {$user->full_name} ({$user->student_number}) telah diverifikasi",
                    'time' => $user->updated_at->diffForHumans(),
                    'icon' => 'check-circle',
                    'color' => 'success',
                ];
            });

        // Recent document uploads
        $recentDocuments = UserDocument::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->filter(function ($doc) {
                return $doc->user && ($doc->cv_file || $doc->latest_transcript_file);
            })
            ->map(function ($doc) {
                return [
                    'type' => 'document',
                    'user' => $doc->user->full_name,
                    'description' => "{$doc->user->full_name} mengupload dokumen persyaratan",
                    'time' => $doc->created_at->diffForHumans(),
                    'icon' => 'file-text',
                    'color' => 'warning',
                ];
            });

        // Merge and sort activities by time
        $activities = $activities->merge($recentUsers)
            ->merge($recentVerifications)
            ->merge($recentDocuments)
            ->sortByDesc(function ($item) {
                // Sort by time string (you may want to store actual timestamps)
                return $item['time'];
            })
            ->take(15);

        return $activities;
    }
}