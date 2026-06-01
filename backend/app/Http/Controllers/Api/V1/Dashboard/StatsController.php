<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Content;
use App\Models\Like;
use App\Models\User;
use App\Models\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatsController extends Controller
{
    public function overview(): JsonResponse
    {
        return response()->json([
            'data' => [
                'total_contents' => Content::count(),
                'published_contents' => Content::published()->count(),
                'draft_contents' => Content::draft()->count(),
                'total_users' => User::count(),
                'total_categories' => Category::count(),
                'total_comments' => Comment::count(),
                'total_likes' => Like::count(),
                'total_views' => View::count(),
                'total_views_today' => View::whereDate('viewed_at', today())->count(),
                'recent_contents' => Content::with('author')
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(fn($c) => [
                        'id' => $c->id,
                        'title' => $c->title,
                        'status' => $c->status?->value,
                        'author' => $c->author?->full_name,
                        'published_at' => $c->published_at?->format('d M Y'),
                    ]),
            ],
        ]);
    }

    public function myStats(Request $request): JsonResponse
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return response()->json(['data' => [
                'total_contents' => 0,
                'published_contents' => 0,
                'draft_contents' => 0,
                'total_views' => 0,
                'total_likes' => 0,
                'total_comments' => 0,
            ]]);
        }

        $contents = Content::byAuthor($user->id);

        return response()->json([
            'data' => [
                'total_contents' => $contents->count(),
                'published_contents' => (clone $contents)->published()->count(),
                'draft_contents' => (clone $contents)->draft()->count(),
                'total_views' => View::whereIn('content_id', $contents->pluck('id'))->count(),
                'total_likes' => Like::whereIn('content_id', $contents->pluck('id'))->count(),
                'total_comments' => Comment::whereIn('content_id', $contents->pluck('id'))->count(),
            ],
        ]);
    }
}