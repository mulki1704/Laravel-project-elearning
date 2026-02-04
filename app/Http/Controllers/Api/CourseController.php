<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    /**
     * Get all courses
     */
    public function index(Request $request)
    {
        $query = Kelas::with(['instructor', 'modules']);

        // Filter by instructor if user is instructor
        if ($request->user()->isInstructor()) {
            $query->where('instruktur_id', $request->user()->id);
        }

        $courses = $query->get();

        return response()->json([
            'success' => true,
            'data'    => $courses,
        ]);
    }

    /**
     * Get single course
     */
    public function show($id)
    {
        $course = Kelas::with(['instructor', 'modules.assignments', 'students', 'discussions.user', 'discussions.replies'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $course,
        ]);
    }

    /**
     * Create new course (instructor/admin only)
     */
    public function store(Request $request)
    {
        if (! $request->user()->isInstructor() && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only instructors and admins can create courses.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $course = Kelas::create([
            'title'         => $request->title,
            'description'   => $request->description,
            'instruktur_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Course created successfully',
            'data'    => $course,
        ], 201);
    }

    /**
     * Update course
     */
    public function update(Request $request, $id)
    {
        $course = Kelas::findOrFail($id);

        // Check authorization
        if ($course->instruktur_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $course->update($request->only(['title', 'description']));

        return response()->json([
            'success' => true,
            'message' => 'Course updated successfully',
            'data'    => $course,
        ]);
    }

    /**
     * Delete course
     */
    public function destroy(Request $request, $id)
    {
        $course = Kelas::findOrFail($id);

        // Check authorization
        if ($course->instruktur_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $course->delete();

        return response()->json([
            'success' => true,
            'message' => 'Course deleted successfully',
        ]);
    }

    /**
     * Enroll student to course
     */
    public function enroll(Request $request, $id)
    {
        $course = Kelas::findOrFail($id);

        // Check if already enrolled
        $existing = Pendaftaran::where('pengguna_id', $request->user()->id)
            ->where('kelas_id', $id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Already enrolled in this course',
            ], 422);
        }

        $enrollment = Pendaftaran::create([
            'pengguna_id'     => $request->user()->id,
            'kelas_id'        => $id,
            'enrollment_date' => now(),
            'status'          => 'active',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Enrolled successfully',
            'data'    => $enrollment,
        ], 201);
    }

    /**
     * Get user's enrolled courses
     */
    public function myEnrollments(Request $request)
    {
        $enrollments = Pendaftaran::with('course.instructor')
            ->where('pengguna_id', $request->user()->id)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $enrollments,
        ]);
    }
}

