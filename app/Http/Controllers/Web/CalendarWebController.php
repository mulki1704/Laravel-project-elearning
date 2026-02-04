<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\Kelas;
use Illuminate\Http\Request;

class CalendarWebController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get current month/year or from request
        $month = $request->get('month', date('m'));
        $year  = $request->get('year', date('Y'));

        $startDate = "{$year}-{$month}-01";
        $endDate   = date('Y-m-t', strtotime($startDate));

        $query = CalendarEvent::with(['creator', 'course'])
            ->dateRange($startDate, $endDate);

        // Filter based on user role
        if ($user->isStudent()) {
            $query->where(function ($q) use ($user) {
                $q->where('is_public', true)
                    ->orWhereHas('course.enrollments', function ($subQ) use ($user) {
                        $subQ->where('pengguna_id', $user->id);
                    });
            });
        }

        $events = $query->orderBy('event_date')->get();

        // Get user courses for filter
        $courses = collect();
        if ($user->isInstructor()) {
            $courses = Kelas::where('instruktur_id', $user->id)->get();
        } elseif ($user->isStudent()) {
            $courses = $user->enrolledCourses;
        } elseif ($user->isAdmin()) {
            $courses = Kelas::with('instructor')->get();
        }

        return view('calendar.index', compact('events', 'courses', 'month', 'year'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (! $user->isInstructor() && ! $user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date'  => 'required|date',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i|after:start_time',
            'event_type'  => 'required|in:holiday,exam,assignment,meeting,announcement,other',
            'color'       => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'kelas_id'    => 'nullable|exists:kelas,id',
            'is_public'   => 'boolean',
        ]);

        // If instructor, verify course ownership
        if ($user->isInstructor() && $request->kelas_id) {
            $course = Kelas::find($request->kelas_id);
            if ($course->instruktur_id != $user->id) {
                abort(403);
            }
        }

        CalendarEvent::create([
            'title'       => $request->title,
            'description' => $request->description,
            'event_date'  => $request->event_date,
            'start_time'  => $request->start_time,
            'end_time'    => $request->end_time,
            'event_type'  => $request->event_type,
            'color'       => $request->color ?? '#3b82f6',
            'kelas_id'    => $request->kelas_id,
            'is_public'   => $request->has('is_public') ? true : false,
            'created_by'  => $user->id,
        ]);

        return redirect()->route('calendar.index')
            ->with('success', 'Event berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $event = CalendarEvent::findOrFail($id);

        // Check authorization
        if ($event->created_by != auth()->id() && ! auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date'  => 'required|date',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i|after:start_time',
            'event_type'  => 'required|in:holiday,exam,assignment,meeting,announcement,other',
            'color'       => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'kelas_id'    => 'nullable|exists:kelas,id',
            'is_public'   => 'boolean',
        ]);

        $event->update([
            'title'       => $request->title,
            'description' => $request->description,
            'event_date'  => $request->event_date,
            'start_time'  => $request->start_time,
            'end_time'    => $request->end_time,
            'event_type'  => $request->event_type,
            'color'       => $request->color ?? $event->color,
            'kelas_id'    => $request->kelas_id,
            'is_public'   => $request->has('is_public') ? true : false,
        ]);

        return redirect()->route('calendar.index')
            ->with('success', 'Event berhasil diupdate!');
    }

    public function destroy($id)
    {
        $event = CalendarEvent::findOrFail($id);

        // Check authorization
        if ($event->created_by != auth()->id() && ! auth()->user()->isAdmin()) {
            abort(403);
        }

        $event->delete();

        return redirect()->route('calendar.index')
            ->with('success', 'Event berhasil dihapus!');
    }

    public function getEventsJson(Request $request)
    {
        $user = auth()->user();

        $query = CalendarEvent::with(['creator', 'course']);

        // Filter based on user role
        if ($user->isStudent()) {
            $query->where(function ($q) use ($user) {
                $q->where('is_public', true)
                    ->orWhereHas('course.enrollments', function ($subQ) use ($user) {
                        $subQ->where('pengguna_id', $user->id);
                    });
            });
        }

        $events = $query->get()->map(function ($event) {
            return [
                'id'          => $event->id,
                'title'       => $event->title,
                'description' => $event->description,
                'start'       => $event->event_date . ($event->start_time ? ' ' . $event->start_time : ''),
                'end'         => $event->event_date . ($event->end_time ? ' ' . $event->end_time : ''),
                'color'       => $event->color,
                'type'        => $event->event_type,
                'typeName'    => $event->type_name,
                'course'      => $event->course ? $event->course->title : null,
                'creator'     => $event->creator ? $event->creator->username : null,
                'editable'    => auth()->id() == $event->created_by || auth()->user()->isAdmin(),
            ];
        });

        return response()->json($events);
    }
}
