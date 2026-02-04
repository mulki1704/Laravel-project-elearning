<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Modul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ModuleController extends Controller
{
    /**
     * Get all modules for a course
     */
    public function index($courseId)
    {
        $modules = Modul::where('kelas_id', $courseId)
            ->with('assignments')
            ->orderBy('order')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $modules,
        ]);
    }

    /**
     * Get single module
     */
    public function show($id)
    {
        $module = Modul::with(['course', 'assignments'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $module,
        ]);
    }

    /**
     * Create new module (instructor/admin only)
     */
    public function store(Request $request, $courseId)
    {
        $course = Kelas::findOrFail($courseId);

        // Check authorization
        if ($course->instruktur_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title'   => 'required|string|max:255',
            'content' => 'nullable|string',
            'order'   => 'sometimes|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $module = Modul::create([
            'kelas_id' => $courseId,
            'title'     => $request->title,
            'content'   => $request->content,
            'order'     => $request->order ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Module created successfully',
            'data'    => $module,
        ], 201);
    }

    /**
     * Update module
     */
    public function update(Request $request, $id)
    {
        $module = Modul::findOrFail($id);
        $course = $module->course;

        // Check authorization
        if ($course->instruktur_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'title'   => 'sometimes|string|max:255',
            'content' => 'nullable|string',
            'order'   => 'sometimes|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $module->update($request->only(['title', 'content', 'order']));

        return response()->json([
            'success' => true,
            'message' => 'Module updated successfully',
            'data'    => $module,
        ]);
    }

    /**
     * Delete module
     */
    public function destroy(Request $request, $id)
    {
        $module = Modul::findOrFail($id);
        $course = $module->course;

        // Check authorization
        if ($course->instruktur_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $module->delete();

        return response()->json([
            'success' => true,
            'message' => 'Module deleted successfully',
        ]);
    }
}

