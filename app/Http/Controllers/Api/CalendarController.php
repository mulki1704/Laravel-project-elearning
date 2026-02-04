<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CalendarController extends Controller
{
    /**
     * Get calendar events with filters
     */
    public function index(Request $request)
    {
        $query = CalendarEvent::with(['creator', 'course']);

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->dateRange($request->start_date, $request->end_date);
        }

        // Filter by month and year
        if ($request->has('month') && $request->has('year')) {
            $startDate = "{$request->year}-{$request->month}-01";
            $endDate   = date('Y-m-t', strtotime($startDate));
            $query->dateRange($startDate, $endDate);
        }

        // Filter by event type
        if ($request->has('type')) {
            $query->ofType($request->type);
        }

        // Filter by course
        if ($request->has('course_id')) {
            $query->where('kelas_id', $request->course_id);
        }

        // Only show public events for students, or their course-specific events
        $user = $request->user();
        if ($user->isStudent()) {
            $query->where(function ($q) use ($user) {
                $q->where('is_public', true)
                    ->orWhereHas('course.enrollments', function ($subQ) use ($user) {
                        $subQ->where('pengguna_id', $user->id);
                    });
            });
        }

        $events = $query->orderBy('event_date', 'asc')->get();

        return response()->json([
            'success' => true,
            'data'    => $events,
        ]);
    }

    /**
     * Get single event
     */
    public function show($id)
    {
        $event = CalendarEvent::with(['creator', 'course'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $event,
        ]);
    }

    /**
     * Create new event (instructor/admin only)
     */
    public function store(Request $request)
    {
        if (! $request->user()->isInstructor() && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only instructors and admins can create events.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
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

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // If instructor, can only create events for their courses
        if ($request->user()->isInstructor() && $request->kelas_id) {
            $course = \App\Models\Kelas::find($request->kelas_id);
            if ($course->instruktur_id != $request->user()->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. You can only create events for your own courses.',
                ], 403);
            }
        }

        $event = CalendarEvent::create([
            'title'       => $request->title,
            'description' => $request->description,
            'event_date'  => $request->event_date,
            'start_time'  => $request->start_time,
            'end_time'    => $request->end_time,
            'event_type'  => $request->event_type,
            'color'       => $request->color ?? '#3b82f6',
            'kelas_id'    => $request->kelas_id,
            'is_public'   => $request->is_public ?? true,
            'created_by'  => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Event created successfully',
            'data'    => $event->load(['creator', 'course']),
        ], 201);
    }

    /**
     * Update event
     */
    public function update(Request $request, $id)
    {
        $event = CalendarEvent::findOrFail($id);

        // Check authorization
        if ($event->created_by != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'event_date'  => 'sometimes|date',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i|after:start_time',
            'event_type'  => 'sometimes|in:holiday,exam,assignment,meeting,announcement,other',
            'color'       => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'kelas_id'    => 'nullable|exists:kelas,id',
            'is_public'   => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $event->update($request->only([
            'title',
            'description',
            'event_date',
            'start_time',
            'end_time',
            'event_type',
            'color',
            'kelas_id',
            'is_public',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Event updated successfully',
            'data'    => $event->load(['creator', 'course']),
        ]);
    }

    /**
     * Delete event
     */
    public function destroy(Request $request, $id)
    {
        $event = CalendarEvent::findOrFail($id);

        // Check authorization
        if ($event->created_by != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully',
        ]);
    }

    /**
     * Get events for a specific date
     */
    public function getEventsByDate(Request $request, $date)
    {
        $events = CalendarEvent::with(['creator', 'course'])
            ->where('event_date', $date);

        // Apply same filtering as index
        $user = $request->user();
        if ($user->isStudent()) {
            $events->where(function ($q) use ($user) {
                $q->where('is_public', true)
                    ->orWhereHas('course.enrollments', function ($subQ) use ($user) {
                        $subQ->where('pengguna_id', $user->id);
                    });
            });
        }

        return response()->json([
            'success' => true,
            'data'    => $events->get(),
        ]);
    }
}
