<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcademicCalendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcademicCalendarController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Only admin can manage academic calendar
        if ($user->role_id !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Get filter parameters
        $academicYear = $request->get('academic_year', $this->getCurrentAcademicYear());
        $category     = $request->get('category');

        // Get academic years for filter
        $academicYears = AcademicCalendar::selectRaw('DISTINCT academic_year')
            ->orderBy('academic_year', 'desc')
            ->pluck('academic_year');

        // Build query
        $query = AcademicCalendar::with('creator')
            ->where('academic_year', $academicYear)
            ->orderBy('start_date');

        if ($category) {
            $query->where('category', $category);
        }

        $events = $query->get();

        return view('academic-calendar.index', compact('events', 'academicYears', 'academicYear', 'category'));
    }

    public function getEventsJson(Request $request)
    {
        $academicYear = $request->get('academic_year', $this->getCurrentAcademicYear());

        $events = AcademicCalendar::where('academic_year', $academicYear)
            ->where('is_active', true)
            ->get()
            ->map(function ($event) {
                return [
                    'id'            => $event->id,
                    'title'         => $event->event_name,
                    'start'         => $event->start_date->format('Y-m-d'),
                    'end'           => $event->end_date->addDay()->format('Y-m-d'), // FullCalendar end is exclusive
                    'color'         => $event->color,
                    'extendedProps' => [
                        'description'  => $event->description,
                        'category'     => $event->category,
                        'categoryName' => $event->category_name,
                        'emoji'        => $event->category_emoji,
                        'durationDays' => $event->duration_days,
                    ],
                ];
            });

        return response()->json($events);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role_id !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'academic_year' => 'required|string',
            'event_name'    => 'required|string|max:255',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'description'   => 'nullable|string',
            'category'      => 'required|in:semester,exam,holiday,registration,other',
            'color'         => 'required|string|max:7',
        ]);

        $validated['created_by'] = $user->id;

        $event = AcademicCalendar::create($validated);

        return response()->json([
            'message' => 'Event akademik berhasil ditambahkan',
            'event'   => $event,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->role_id !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $event = AcademicCalendar::findOrFail($id);

        $validated = $request->validate([
            'academic_year' => 'sometimes|required|string',
            'event_name'    => 'sometimes|required|string|max:255',
            'start_date'    => 'sometimes|required|date',
            'end_date'      => 'sometimes|required|date|after_or_equal:start_date',
            'description'   => 'nullable|string',
            'category'      => 'sometimes|required|in:semester,exam,holiday,registration,other',
            'color'         => 'sometimes|required|string|max:7',
            'is_active'     => 'sometimes|boolean',
        ]);

        $event->update($validated);

        return response()->json([
            'message' => 'Event akademik berhasil diperbarui',
            'event'   => $event,
        ]);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->role_id !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $event = AcademicCalendar::findOrFail($id);
        $event->delete();

        return response()->json([
            'message' => 'Event akademik berhasil dihapus',
        ]);
    }

    private function getCurrentAcademicYear()
    {
        $now         = now();
        $currentYear = $now->year;
        $nextYear    = $currentYear + 1;

        // If current month is before July, academic year is previous year
        if ($now->month < 7) {
            $currentYear = $currentYear - 1;
            $nextYear    = $currentYear + 1;
        }

        return "{$currentYear}/{$nextYear}";
    }
}
