<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Diskusi;
use App\Models\Kelas;
use App\Models\Modul;
use Illuminate\Http\Request;

class CourseWebController extends Controller
{
    public function index()
    {
        $query = Kelas::with(['instructor', 'modules', 'students'])
            ->withCount(['modules', 'students']);

        if (auth()->user()->isInstructor()) {
            $query->where('instruktur_id', auth()->id());
        }

        $courses = $query->get();

        return view('courses.index', compact('courses'));
    }

    public function show($id)
    {
        $course = Kelas::with([
            'instructor',
            'modules.assignments.submissions',
            'students',
            'discussions.user',
            'discussions.replies',
        ])
            ->withCount(['modules', 'students'])
            ->findOrFail($id);

        // Load assignments relationship
        $course->load('assignments');

        return view('courses.show', compact('course'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $course = Kelas::create([
            'title'         => $request->title,
            'description'   => $request->description,
            'instruktur_id' => auth()->id(),
        ]);

        return redirect()->route('courses.index')
            ->with('success', 'Kelas berhasil dibuat!');
    }

    public function showModule($id)
    {
        $module = Modul::with([
            'course.instructor',
            'course.modules',
            'course.assignments',
            'course.enrollments',
        ])->findOrFail($id);

        return view('modules.show', compact('module'));
    }

    public function storeModule(Request $request, $courseId)
    {
        $course = Kelas::findOrFail($courseId);

        // Check authorization
        if ($course->instruktur_id != auth()->id() && ! auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'title'            => 'required|string|max:255',
            'content'          => 'nullable|string',
            'order'            => 'sometimes|integer',
            'attachment_type'  => 'nullable|in:pdf,video',
            'attachment_file'  => 'nullable|file|mimes:pdf|max:10240', // 10MB max
            'attachment_video' => 'nullable|url',
        ]);

        $attachmentUrl  = null;
        $attachmentType = $request->attachment_type;

        // Handle PDF upload
        if ($request->attachment_type === 'pdf' && $request->hasFile('attachment_file')) {
            $file          = $request->file('attachment_file');
            $attachmentUrl = $file->store('modules/pdfs', 'public');
        }

        // Handle video URL
        if ($request->attachment_type === 'video' && $request->attachment_video) {
            $attachmentUrl = $request->attachment_video;
        }

        Modul::create([
            'kelas_id'       => $courseId,
            'title'           => $request->title,
            'content'         => $request->content,
            'order'           => $request->order ?? 0,
            'attachment_type' => $attachmentType,
            'attachment_url'  => $attachmentUrl,
        ]);

        return redirect()->route('courses.show', $courseId)
            ->with('success', 'Modul berhasil ditambahkan!');
    }

    public function storeDiscussion(Request $request, $courseId)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Diskusi::create([
            'kelas_id' => $courseId,
            'pengguna_id'   => auth()->id(),
            'title'     => $request->title,
            'content'   => $request->content,
        ]);

        return redirect()->route('courses.show', $courseId)
            ->with('success', 'Diskusi berhasil dibuat!');
    }
}


