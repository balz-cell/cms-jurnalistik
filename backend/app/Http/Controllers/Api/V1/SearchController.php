<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContentListResource;
use App\Models\Content;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $category = $request->get('category');

        if (empty($query) && empty($category)) {
            return response()->json([
                'data' => [],
                'meta' => ['total' => 0],
            ]);
        }

        $contents = Content::published()
            ->with(['author', 'category'])
            ->withCount(['likes', 'approvedComments as comments_count'])
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('title', 'like', "%{$query}%")
                       ->orWhere('excerpt', 'like', "%{$query}%")
                       ->orWhere('content', 'like', "%{$query}%");
                });
            })
            ->when($category, function ($q) use ($category) {
                $q->whereHas('category', fn($c) => $c->where('slug', $category));
            })
            ->latest('published_at')
            ->paginate(12);

        return response()->json([
            'data' => ContentListResource::collection($contents),
            'meta' => [
                'current_page' => $contents->currentPage(),
                'last_page' => $contents->lastPage(),
                'total' => $contents->total(),
                'query' => $query,
            ],
        ]);
    }
}