<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Content\StoreContentRequest;
use App\Http\Requests\Content\UpdateContentRequest;
use App\Http\Resources\ContentListResource;
use App\Http\Resources\ContentResource;
use App\Models\Content;
use App\Services\ContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ContentManagementController extends Controller
{
    public function __construct(
        private ContentService $contentService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Content::with(['author', 'category'])
            ->withCount(['likes', 'approvedComments as comments_count']);

        $user = Auth::guard('sanctum')->user();

        if ($user && $user->isKontributor()) {
            $query->byAuthor($user->id);
        }

        if (!$user || !$user->isAdmin()) {
            $query->published();
        }

        // Filter
        $query->when($request->status, fn($q, $s) => $q->where('status', $s))
              ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%{$s}%"));

        $contents = $query->latest()->paginate(15);

        return response()->json([
            'data' => ContentListResource::collection($contents),
            'meta' => [
                'current_page' => $contents->currentPage(),
                'last_page' => $contents->lastPage(),
                'total' => $contents->total(),
            ],
        ]);
    }

    public function store(StoreContentRequest $request): JsonResponse
    {
        Gate::authorize('create', Content::class);

        $content = $this->contentService->create($request->validated(), $request->user());

        return response()->json([
            'message' => 'Konten berhasil dibuat.',
            'data' => new ContentResource($content),
        ], 201);
    }

    public function show(Content $content): JsonResponse
    {
        $user = Auth::guard('sanctum')->user();

        if (!$content->isPublished() && (!$user || !$user->isAdmin())) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke resource ini.',
            ], 403);
        }

        return response()->json([
            'data' => new ContentResource($content->load(['author', 'category', 'topics'])),
        ]);
    }

    public function update(UpdateContentRequest $request, Content $content): JsonResponse
    {
        Gate::authorize('update', $content);

        $content = $this->contentService->update($content, $request->validated());

        return response()->json([
            'message' => 'Konten berhasil diupdate.',
            'data' => new ContentResource($content),
        ]);
    }

    public function destroy(Content $content): JsonResponse
    {
        Gate::authorize('delete', $content);

        $content->delete();

        return response()->json([
            'message' => 'Konten berhasil dihapus.',
        ]);
    }

    public function publish(Content $content): JsonResponse
    {
        Gate::authorize('publish', Content::class);

        $content = $this->contentService->publish($content);

        return response()->json([
            'message' => 'Konten berhasil dipublikasikan.',
            'data' => new ContentResource($content),
        ]);
    }

    public function archive(Content $content): JsonResponse
    {
        Gate::authorize('archive', Content::class);

        $content = $this->contentService->archive($content);

        return response()->json([
            'message' => 'Konten berhasil diarsipkan.',
            'data' => new ContentResource($content),
        ]);
    }
}