<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContentListResource;
use App\Http\Resources\ContentResource;
use App\Models\Content;
use App\Services\ViewTrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function __construct(
        private ViewTrackingService $viewTrackingService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $contents = Content::published()
            ->with(['author', 'category'])
            ->withCount(['likes', 'approvedComments as comments_count'])
            ->when($request->category, function ($query, $category) {
                $query->whereHas('category', fn($q) => $q->where('slug', $category));
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(12);

        return response()->json([
            'data' => ContentListResource::collection($contents),
            'meta' => [
                'current_page' => $contents->currentPage(),
                'last_page' => $contents->lastPage(),
                'per_page' => $contents->perPage(),
                'total' => $contents->total(),
            ],
        ]);
    }

    public function trending(Request $request): JsonResponse
    {
        $days = $request->get('days', 7);

        $contents = Content::trending($days)
            ->with(['author', 'category'])
            ->withCount(['likes', 'approvedComments as comments_count'])
            ->take(10)
            ->get();

        return response()->json([
            'data' => ContentListResource::collection($contents),
        ]);
    }

    public function featured(): JsonResponse
    {
        $contents = Content::published()
            ->featured()
            ->with(['author', 'category'])
            ->withCount(['likes', 'approvedComments as comments_count'])
            ->latest('published_at')
            ->take(6)
            ->get();

        return response()->json([
            'data' => ContentListResource::collection($contents),
        ]);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $content = Content::where('slug', $slug)
            ->with(['author', 'category', 'topics', 'approvedComments.user'])
            ->withCount(['likes', 'approvedComments as comments_count'])
            ->firstOrFail();

        // Track view
        $this->viewTrackingService->track($content, $request);

        // Check if current user liked
        $isLiked = false;
        if ($request->user()) {
            $isLiked = $content->likes()->where('user_id', $request->user()->id)->exists();
        }

        $content->is_liked = $isLiked;

        return response()->json([
            'data' => new ContentResource($content),
        ]);
    }
}