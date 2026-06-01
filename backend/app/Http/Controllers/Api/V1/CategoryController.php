<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ContentListResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::withCount('contents')
            ->orderBy('name')
            ->get();

        return response()->json([
            'data' => CategoryResource::collection($categories),
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $category = Category::where('slug', $slug)
            ->withCount('contents')
            ->firstOrFail();

        return response()->json([
            'data' => new CategoryResource($category),
        ]);
    }

    public function contents(string $slug): JsonResponse
{
    $category = Category::where('slug', $slug)->firstOrFail();

    $contents = $category->contents()
        ->published()
        ->with(['author'])
        ->withCount(['likes', 'approvedComments as comments_count'])
        ->latest('published_at')
        ->paginate(12);

    return response()->json([
        'data' => [
            'category' => new CategoryResource($category),
            'contents' => ContentListResource::collection($contents),
        ],
        'meta' => [
            'current_page' => $contents->currentPage(),
            'last_page' => $contents->lastPage(),
            'total' => $contents->total(),
        ],
    ]);
}
}