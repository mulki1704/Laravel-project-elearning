<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Get dashboard data based on user role
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isStudent()) {
            return $this->studentDashboard($user);
        } elseif ($user->isInstructor()) {
            return $this->instructorDashboard($user);
        } elseif ($user->isAdmin()) {
            return $this->adminDashboard($user);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid user role',
        ], 400);
    }

    /**
     * Student dashboard
     */
    private function studentDashboard($user)
    {
        // Get enrolled courses
        $enrolledCourses = Pendaftaran::with('course.instructor')
            ->where('pengguna_id', $user->id)
            ->where('status', 'active')
            ->get();

        // Get upcoming assignments
        $upcomingAssignments = Tugas::whereHas('module.course.enrollments', function ($query) use ($user) {
            $query->where('pengguna_id', $user->id)
                ->where('status', 'active');
        })
            ->where('due_date', '>', now())
            ->with('module.course')
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        // Get recent submissions
        $recentSubmissions = Pengumpulan::with('assignment.module.course')
            ->where('pengguna_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        // Get graded assignments count
        $gradedAssignments = Pengumpulan::where('pengguna_id', $user->id)
            ->whereNotNull('grade')
            ->count();

        // Get pending assignments count
        $pendingAssignments = Tugas::whereHas('module.course.enrollments', function ($query) use ($user) {
            $query->where('pengguna_id', $user->id)
                ->where('status', 'active');
        })
            ->whereDoesntHave('submissions', function ($query) use ($user) {
                $query->where('pengguna_id', $user->id);
            })
            ->where('due_date', '>', now())
            ->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'role'                 => 'student',
                'enrolled_courses'     => $enrolledCourses,
                'upcoming_assignments' => $upcomingAssignments,
                'recent_submissions'   => $recentSubmissions,
                'statistics'           => [
                    'total_courses'       => $enrolledCourses->count(),
                    'pending_assignments' => $pendingAssignments,
                    'graded_assignments'  => $gradedAssignments,
                ],
            ],
        ]);
    }

    /**
     * Instructor dashboard
     */
    private function instructorDashboard($user)
    {
        // Get courses taught by instructor
        $courses = Kelas::with(['modules', 'students'])
            ->where('instruktur_id', $user->id)
            ->get();

        // Get recent submissions for grading
        $pendingSubmissions = Pengumpulan::whereHas('assignment.module.course', function ($query) use ($user) {
            $query->where('instruktur_id', $user->id);
        })
            ->whereNull('grade')
            ->with(['user', 'assignment.module.course'])
            ->latest()
            ->limit(10)
            ->get();

        // Get total students across all courses
        $totalStudents = Pendaftaran::whereHas('course', function ($query) use ($user) {
            $query->where('instruktur_id', $user->id);
        })
            ->where('status', 'active')
            ->distinct('pengguna_id')
            ->count();

        // Get total assignments
        $totalAssignments = Tugas::whereHas('module.course', function ($query) use ($user) {
            $query->where('instruktur_id', $user->id);
        })->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'role'                => 'instructor',
                'courses'             => $courses,
                'pending_submissions' => $pendingSubmissions,
                'statistics'          => [
                    'total_courses'     => $courses->count(),
                    'total_students'    => $totalStudents,
                    'total_assignments' => $totalAssignments,
                    'pending_grading'   => $pendingSubmissions->count(),
                ],
            ],
        ]);
    }

    /**
     * Admin dashboard
     */
    private function adminDashboard($user)
    {
        // Get all statistics
        $totalUsers       = Pengguna::count();
        $totalCourses     = Kelas::count();
        $totalEnrollments = Pendaftaran::where('status', 'active')->count();
        $totalAssignments = Tugas::count();

        // Get recent courses
        $recentCourses = Kelas::with('instructor')
            ->latest()
            ->limit(5)
            ->get();

        // Get recent users
        $recentUsers = Pengguna::latest()
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'role'           => 'admin',
                'recent_courses' => $recentCourses,
                'recent_users'   => $recentUsers,
                'statistics'     => [
                    'total_users'       => $totalUsers,
                    'total_courses'     => $totalCourses,
                    'total_enrollments' => $totalEnrollments,
                    'total_assignments' => $totalAssignments,
                ],
            ],
        ]);
    }
}

