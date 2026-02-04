<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Diskusi;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\Pengguna;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (! auth()->user()->isAdmin()) {
                abort(403, 'Unauthorized access');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $stats = [
            'total_users'         => Pengguna::count(),
            'total_students'      => Pengguna::where('role_id', 'student')->count(),
            'total_instructors'   => Pengguna::where('role_id', 'instructor')->count(),
            'total_courses'       => Kelas::count(),
            'total_enrollments'   => Pendaftaran::where('status', 'active')->count(),
            'total_assignments'   => Tugas::count(),
            'total_submissions'   => Pengumpulan::count(),
            'pending_submissions' => Pengumpulan::whereNull('grade')->count(),
            'total_discussions'   => Diskusi::count(),
        ];

        // Recent activities
        $recentUsers       = Pengguna::orderBy('created_at', 'desc')->limit(5)->get();
        $recentSubmissions = Pengumpulan::with(['user', 'assignment.module.course'])
            ->orderBy('submitted_at', 'desc')
            ->limit(10)
            ->get();

        // Course statistics
        $courseStats = Kelas::withCount(['students', 'modules'])
            ->with('instructor')
            ->orderBy('students_count', 'desc')
            ->limit(10)
            ->get();

        // User growth by month
        $userGrowth = Pengguna::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentSubmissions', 'courseStats', 'userGrowth'));
    }

    public function manageCourses()
    {
        $courses = Kelas::withCount(['students', 'modules'])
            ->with('instructor')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $instructors = Pengguna::where('role_id', 'instructor')->get();

        return view('admin.courses', compact('courses', 'instructors'));
    }

    public function manageEnrollments()
    {
        $enrollments = Pendaftaran::with(['user', 'course.instructor'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $courses  = Kelas::all();
        $students = Pengguna::where('role_id', 'student')->get();

        return view('admin.enrollments', compact('enrollments', 'courses', 'students'));
    }

    public function storeEnrollment(Request $request)
    {
        $request->validate([
            'pengguna_id' => 'required|exists:pengguna,id',
            'kelas_id'    => 'required|exists:kelas,id',
        ]);

        // Check if already enrolled
        $exists = Pendaftaran::where('pengguna_id', $request->pengguna_id)
            ->where('kelas_id', $request->kelas_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['error' => 'Mahasiswa sudah terdaftar di kelas ini!']);
        }

        Pendaftaran::create([
            'pengguna_id'     => $request->pengguna_id,
            'kelas_id'        => $request->kelas_id,
            'enrollment_date' => now()->toDateString(),
            'status'          => 'active',
        ]);

        return back()->with('success', 'Enrollment berhasil ditambahkan!');
    }

    public function updateEnrollmentStatus($id)
    {
        $enrollment         = Pendaftaran::findOrFail($id);
        $enrollment->status = $enrollment->status === 'active' ? 'completed' : 'active';
        $enrollment->save();

        return back()->with('success', 'Status enrollment berhasil diubah!');
    }

    public function deleteEnrollment($id)
    {
        $enrollment = Pendaftaran::findOrFail($id);
        $enrollment->delete();

        return back()->with('success', 'Enrollment berhasil dihapus!');
    }

    public function systemSettings()
    {
        // Placeholder for system settings
        $settings = [
            'app_name'     => config('app.name'),
            'app_url'      => config('app.url'),
            'semester'     => '2025/2026 Genap',
            'tahun_ajaran' => '2025/2026',
        ];

        return view('admin.settings', compact('settings'));
    }

    public function reports()
    {
        $stats = [
            'submission_rate'    => [
                'total'     => Tugas::count(),
                'submitted' => Pengumpulan::distinct('tugas_id')->count(),
            ],
            'completion_rate'    => [
                'graded'  => Pengumpulan::whereNotNull('grade')->count(),
                'pending' => Pengumpulan::whereNull('grade')->count(),
            ],
            'course_popularity'  => Kelas::withCount('students')
                ->orderBy('students_count', 'desc')
                ->limit(5)
                ->get(),
            'active_instructors' => Pengguna::where('role_id', 'instructor')
                ->withCount('coursesAsInstructor')
                ->having('courses_as_instructor_count', '>', 0)
                ->count(),
        ];

        return view('admin.reports', compact('stats'));
    }

    public function manageSchedules()
    {
        $schedules = Jadwal::with(['course.instructor'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $courses = Kelas::with('instructor')->orderBy('title')->get();

        // Group schedules by day
        $schedulesByDay = [
            'monday'    => [],
            'tuesday'   => [],
            'wednesday' => [],
            'thursday'  => [],
            'friday'    => [],
        ];

        foreach ($schedules as $schedule) {
            $schedulesByDay[$schedule->day_of_week][] = $schedule;
        }

        return view('admin.schedules', compact('schedulesByDay', 'courses'));
    }

    public function storeSchedule(Request $request)
    {
        $request->validate([
            'kelas_id'    => 'required|exists:kelas,id',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday',
            'start_time'  => 'required|date_format:H:i',
            'end_time'    => 'required|date_format:H:i|after:start_time',
            'room'        => 'nullable|string|max:100',
        ]);

        // Check for schedule conflicts
        $conflict = Jadwal::where('kelas_id', $request->kelas_id)
            ->where('day_of_week', $request->day_of_week)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->exists();

        if ($conflict) {
            return redirect()->back()
                ->with('error', 'Jadwal bertabrakan dengan jadwal yang sudah ada!');
        }

        Jadwal::create($request->all());

        return redirect()->route('admin.schedules')
            ->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function deleteSchedule($id)
    {
        $schedule = Jadwal::findOrFail($id);
        $schedule->delete();

        return redirect()->route('admin.schedules')
            ->with('success', 'Jadwal berhasil dihapus!');
    }
}
