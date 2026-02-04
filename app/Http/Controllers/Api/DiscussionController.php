<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BalasanDiskusi;
use App\Models\Diskusi;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DiscussionController extends Controller
{
    /**
     * Get all discussions for a course
     */
    public function index($courseId)
    {
        $discussions = Diskusi::where('kelas_id', $courseId)
            ->with(['user', 'replies.user'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $discussions,
        ]);
    }

    /**
     * Get single discussion
     */
    public function show($id)
    {
        $discussion = Diskusi::with(['user', 'replies.user', 'course'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $discussion,
        ]);
    }

    /**
     * Create new discussion
     */
    public function store(Request $request, $courseId)
    {
        $course = Kelas::findOrFail($courseId);

        $validator = Validator::make($request->all(), [
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $discussion = Diskusi::create([
            'kelas_id' => $courseId,
            'pengguna_id'   => $request->user()->id,
            'title'     => $request->title,
            'content'   => $request->content,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Discussion created successfully',
            'data'    => $discussion->load('user'),
        ], 201);
    }

    /**
     * Reply to discussion
     */
    public function reply(Request $request, $discussionId)
    {
        $discussion = Diskusi::findOrFail($discussionId);

        $validator = Validator::make($request->all(), [
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $reply = BalasanDiskusi::create([
            'diskusi_id' => $discussionId,
            'pengguna_id'       => $request->user()->id,
            'content'       => $request->content,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reply posted successfully',
            'data'    => $reply->load('user'),
        ], 201);
    }

    /**
     * Delete discussion
     */
    public function destroy(Request $request, $id)
    {
        $discussion = Diskusi::findOrFail($id);

        // Check authorization - owner or admin
        if ($discussion->pengguna_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $discussion->delete();

        return response()->json([
            'success' => true,
            'message' => 'Discussion deleted successfully',
        ]);
    }

    /**
     * Delete reply
     */
    public function destroyReply(Request $request, $discussionId, $replyId)
    {
        $reply = BalasanDiskusi::where('id', $replyId)
            ->where('diskusi_id', $discussionId)
            ->firstOrFail();

        // Check authorization - owner or admin
        if ($reply->pengguna_id != $request->user()->id && ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $reply->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reply deleted successfully',
        ]);
    }
}

