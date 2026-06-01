<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\CommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Content;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index(Content $content): JsonResponse
    {
        $comments = $content->approvedComments()
            ->with('user')
            ->latest()
            ->paginate(15);

        return response()->json([
            'data' => CommentResource::collection($comments),
            'meta' => [
                'current_page' => $comments->currentPage(),
                'last_page' => $comments->lastPage(),
                'total' => $comments->total(),
            ],
        ]);
    }

    public function store(CommentRequest $request, Content $content): JsonResponse
    {
        $comment = $content->comments()->create([
            'user_id' => $request->user()->id,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'message' => 'Komentar berhasil ditambahkan.',
            'data' => new CommentResource($comment->load('user')),
        ], 201);
    }

    public function update(CommentRequest $request, Comment $comment): JsonResponse
    {
        Gate::authorize('update', $comment);

        $comment->update($request->validated());

        return response()->json([
            'message' => 'Komentar berhasil diupdate.',
            'data' => new CommentResource($comment->load('user')),
        ]);
    }

    public function destroy(Comment $comment): JsonResponse
    {
        Gate::authorize('delete', $comment);

        $comment->delete();

        return response()->json([
            'message' => 'Komentar berhasil dihapus.',
        ]);
    }
}