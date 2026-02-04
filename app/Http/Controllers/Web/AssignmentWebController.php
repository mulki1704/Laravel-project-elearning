<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Http\Request;

class AssignmentWebController extends Controller
{
    public function index(Request $request)
    {
        $user  = auth()->user();
        $query = Tugas::with(['module.course', 'submissions']);

        if ($user->isStudent()) {
            // Student sees assignments from enrolled courses
            $query->whereHas('module.course.enrollments', function ($q) use ($user) {
                $q->where('pengguna_id', $user->id)->where('status', 'active');
            });

            $status = $request->get('status', 'all');
            if ($status === 'pending') {
                $query->whereDoesntHave('submissions', function ($q) use ($user) {
                    $q->where('pengguna_id', $user->id);
                })->where('due_date', '>', now());
            } elseif ($status === 'submitted') {
                $query->whereHas('submissions', function ($q) use ($user) {
                    $q->where('pengguna_id', $user->id);
                });
            }
        } elseif ($user->isInstructor()) {
            // Instructor sees assignments from their courses
            $query->whereHas('module.course', function ($q) use ($user) {
                $q->where('instruktur_id', $user->id);
            });

            $status = $request->get('status');
            if ($status === 'grading') {
                $query->whereHas('submissions', function ($q) {
                    $q->whereNull('grade');
                });
            }
        }

        $assignments = $query->orderBy('due_date', 'asc')->paginate(10);

        return view('assignments.index', compact('assignments'));
    }

    public function show($id)
    {
        $assignment = Tugas::with([
            'module.course.instructor',
            'submissions.user',
        ])->findOrFail($id);

        $userSubmission = null;
        if (auth()->user()->isStudent()) {
            $userSubmission = $assignment->submissions()
                ->where('pengguna_id', auth()->id())
                ->first();
        }

        return view('assignments.show', compact('assignment', 'userSubmission'));
    }

    public function submit(Request $request, $id)
    {
        $assignment = Tugas::findOrFail($id);

        $request->validate([
            'content' => 'nullable|string',
            'file'    => 'nullable|file|max:10240',
        ]);

        // At least one of content or file must be provided
        if (empty($request->content) && ! $request->hasFile('file')) {
            return back()->withErrors(['error' => 'Harap isi jawaban atau upload file lampiran.'])->withInput();
        }

        // Check if already submitted
        $existing = Pengumpulan::where('tugas_id', $id)
            ->where('pengguna_id', auth()->id())
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah mengumpulkan tugas ini.');
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions', 'public');
        }

        Pengumpulan::create([
            'tugas_id'     => $id,
            'pengguna_id'  => auth()->id(),
            'content'      => $request->content ?? '', // Default to empty string if null
            'file_path'    => $filePath,
            'submitted_at' => now(),
        ]);

        return redirect()->route('assignments.show', $id)
            ->with('success', 'Tugas berhasil dikumpulkan!');
    }

    public function getSubmission($assignmentId, $submissionId)
    {
        try {
            $assignment = Tugas::with('module.course')->findOrFail($assignmentId);
            $course     = $assignment->module->course;

            // Check authorization
            if ($course->instruktur_id != auth()->id() && ! auth()->user()->isAdmin()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $submission = Pengumpulan::with('user')
                ->where('id', $submissionId)
                ->where('tugas_id', $assignmentId)
                ->firstOrFail();

            // Debug log
            \Log::info('Submission data:', [
                'submission_id' => $submission->id,
                'pengguna_id'   => $submission->pengguna_id,
                'user_exists'   => $submission->user ? 'yes' : 'no',
                'user_data'     => $submission->user,
            ]);

            // Check if user exists
            if (! $submission->user) {
                return response()->json([
                    'error'         => 'User data not found',
                    'submission_id' => $submission->id,
                    'pengguna_id'   => $submission->pengguna_id,
                ], 500);
            }

            return response()->json([
                'id'           => $submission->id,
                'user'         => [
                    'nama'  => $submission->user->nama ?? 'Unknown',
                    'email' => $submission->user->email ?? 'N/A',
                ],
                'content'      => $submission->content ?? '',
                'file_path'    => $submission->file_path,
                'submitted_at' => $submission->submitted_at,
                'grade'        => $submission->grade,
                'feedback'     => $submission->feedback,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getSubmission: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function grade(Request $request, $assignmentId, $submissionId)
    {
        $assignment = Tugas::findOrFail($assignmentId);
        $course     = $assignment->module->course;

        // Check authorization
        if ($course->instruktur_id != auth()->id() && ! auth()->user()->isAdmin()) {
            abort(403);
        }

        $submission = Pengumpulan::where('id', $submissionId)
            ->where('tugas_id', $assignmentId)
            ->firstOrFail();

        $data = $request->json()->all();

        $submission->update([
            'grade'    => $data['grade'],
            'feedback' => $data['feedback'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nilai berhasil diberikan!',
        ]);
    }
}
