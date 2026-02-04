<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Modul;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssignmentController extends Controller
{
    /**
     * Get all assignments for a module
     */
    public function index($moduleId)
    {
        $assignments = Tugas::where('modul_id', $moduleId)
            ->with('submissions')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $assignments,
        ]);
    }

    /**
     * Get single assignment
     */
    public function show($id)
    {
        $assignment = Tugas::with(['module.course', 'submissions.user'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $assignment,
        ]);
    }

    /**
     * Create new assignment (instructor/admin only)
     */
    public function store(Request $request, $moduleId)
    {
        $module = Modul::findOrFail($moduleId);
        $course = $module->course;

        // Check authorization
        if ($course->instruktur_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $assignment = Tugas::create([
            'modul_id'   => $moduleId,
            'title'       => $request->title,
            'description' => $request->description,
            'due_date'    => $request->due_date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Assignment created successfully',
            'data'    => $assignment,
        ], 201);
    }

    /**
     * Update assignment
     */
    public function update(Request $request, $id)
    {
        $assignment = Tugas::findOrFail($id);
        $course     = $assignment->module->course;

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
            'due_date'    => 'sometimes|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $assignment->update($request->only(['title', 'description', 'due_date']));

        return response()->json([
            'success' => true,
            'message' => 'Assignment updated successfully',
            'data'    => $assignment,
        ]);
    }

    /**
     * Delete assignment
     */
    public function destroy(Request $request, $id)
    {
        $assignment = Tugas::findOrFail($id);
        $course     = $assignment->module->course;

        // Check authorization
        if ($course->instruktur_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $assignment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Assignment deleted successfully',
        ]);
    }

    /**
     * Submit assignment (student)
     */
    public function submit(Request $request, $id)
    {
        $assignment = Tugas::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'content' => 'required|string',
            'file'    => 'nullable|file|max:10240', // 10MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Check if already submitted
        $existing = Pengumpulan::where('tugas_id', $id)
            ->where('pengguna_id', $request->user()->id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Already submitted this assignment',
            ], 422);
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions', 'public');
        }

        $submission = Pengumpulan::create([
            'tugas_id' => $id,
            'pengguna_id'       => $request->user()->id,
            'content'       => $request->content,
            'file_path'     => $filePath,
            'submitted_at'  => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Assignment submitted successfully',
            'data'    => $submission,
        ], 201);
    }

    /**
     * Grade submission (instructor/admin only)
     */
    public function grade(Request $request, $assignmentId, $submissionId)
    {
        $assignment = Tugas::findOrFail($assignmentId);
        $course     = $assignment->module->course;

        // Check authorization
        if ($course->instruktur_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $submission = Pengumpulan::where('id', $submissionId)
            ->where('tugas_id', $assignmentId)
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'grade'    => 'required|numeric|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $submission->update([
            'grade'    => $request->grade,
            'feedback' => $request->feedback,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Submission graded successfully',
            'data'    => $submission,
        ]);
    }

    /**
     * Get my submissions
     */
    public function mySubmissions(Request $request)
    {
        $submissions = Pengumpulan::with('assignment.module.course')
            ->where('pengguna_id', $request->user()->id)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $submissions,
        ]);
    }
}

