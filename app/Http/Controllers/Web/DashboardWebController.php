<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\Pengguna;
use App\Models\Pengumpulan;
use App\Models\Tugas;

class DashboardWebController extends Controller
{
    public function index()
    {
        $user                = auth()->user();
        $stats               = [];
        $courses             = collect();
        $upcomingAssignments = collect();
        $announcements       = collect();

        if ($user->isStudent()) {
            $enrollments = Pendaftaran::where('pengguna_id', $user->id)
                ->where('status', 'active')
                ->with('course.instructor')
                ->get();

            $courses = $enrollments->pluck('course');

            $stats = [
                'total_courses'     => $courses->count(),
                'pending_grading'   => 0,
                'total_students'    => 0,
                'total_submissions' => Pengumpulan::where('pengguna_id', $user->id)->count(),
            ];

            $upcomingAssignments = Tugas::whereHas('module.course.enrollments', function ($query) use ($user) {
                $query->where('pengguna_id', $user->id)->where('status', 'active');
            })
                ->where('due_date', '>', now())
                ->with('module.course')
                ->orderBy('due_date', 'asc')
                ->limit(5)
                ->get();

        } elseif ($user->isInstructor()) {
            $courses = Kelas::where('instruktur_id', $user->id)
                ->withCount(['modules', 'students'])
                ->get();

            $totalStudents = Pendaftaran::whereHas('course', function ($query) use ($user) {
                $query->where('instruktur_id', $user->id);
            })
                ->where('status', 'active')
                ->distinct('pengguna_id')
                ->count();

            $pendingGrading = Pengumpulan::whereHas('assignment.module.course', function ($query) use ($user) {
                $query->where('instruktur_id', $user->id);
            })
                ->whereNull('grade')
                ->count();

            $stats = [
                'total_courses'     => $courses->count(),
                'pending_grading'   => $pendingGrading,
                'total_students'    => $totalStudents,
                'total_submissions' => Pengumpulan::whereHas('assignment.module.course', function ($query) use ($user) {
                    $query->where('instruktur_id', $user->id);
                })->count(),
            ];

            $upcomingAssignments = Tugas::whereHas('module.course', function ($query) use ($user) {
                $query->where('instruktur_id', $user->id);
            })
                ->where('due_date', '>', now())
                ->with('module.course')
                ->orderBy('due_date', 'asc')
                ->limit(5)
                ->get();

        } elseif ($user->isAdmin()) {
            $courses = Kelas::withCount(['modules', 'students'])->get();

            $stats = [
                'total_courses'     => Kelas::count(),
                'pending_grading'   => Pengumpulan::whereNull('grade')->count(),
                'total_students'    => Pengguna::where('role_id', 'student')->count(),
                'total_submissions' => Pengumpulan::count(),
            ];
        }

        // Get today's schedules for the user
        $todaySchedules = $this->getTodaySchedules($user);

        // Get this week's schedules
        $weekSchedules = $this->getWeekSchedules($user);

        return view('dashboard', compact('stats', 'courses', 'upcomingAssignments', 'announcements', 'todaySchedules', 'weekSchedules'));
    }

    private function getTodaySchedules($user)
    {
        $dayOfWeek = strtolower(now()->format('l'));

        if ($user->isStudent()) {
            return Jadwal::whereHas('course.enrollments', function ($query) use ($user) {
                $query->where('pengguna_id', $user->id)->where('status', 'active');
            })
                ->where('day_of_week', $dayOfWeek)
                ->with('course.instructor')
                ->orderBy('start_time')
                ->get();
        } elseif ($user->isInstructor()) {
            return Jadwal::whereHas('course', function ($query) use ($user) {
                $query->where('instruktur_id', $user->id);
            })
                ->where('day_of_week', $dayOfWeek)
                ->with('course')
                ->orderBy('start_time')
                ->get();
        } elseif ($user->isAdmin()) {
            return Jadwal::where('day_of_week', $dayOfWeek)
                ->with('course.instructor')
                ->orderBy('start_time')
                ->get();
        }

        return collect();
    }

    private function getWeekSchedules($user)
    {
        $days      = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        $schedules = [];

        foreach ($days as $day) {
            if ($user->isStudent()) {
                $schedules[$day] = Jadwal::whereHas('course.enrollments', function ($query) use ($user) {
                    $query->where('pengguna_id', $user->id)->where('status', 'active');
                })
                    ->where('day_of_week', $day)
                    ->with('course.instructor')
                    ->orderBy('start_time')
                    ->get();
            } elseif ($user->isInstructor()) {
                $schedules[$day] = Jadwal::whereHas('course', function ($query) use ($user) {
                    $query->where('instruktur_id', $user->id);
                })
                    ->where('day_of_week', $day)
                    ->with('course')
                    ->orderBy('start_time')
                    ->get();
            } elseif ($user->isAdmin()) {
                $schedules[$day] = Jadwal::where('day_of_week', $day)
                    ->with('course.instructor')
                    ->orderBy('start_time')
                    ->get();
            }
        }

        return $schedules;
    }
}

