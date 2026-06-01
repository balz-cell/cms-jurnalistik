<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Content $content): JsonResponse
    {
        $existing = $content->likes()->where('user_id', $request->user()->id)->first();

        if ($existing) {
            $existing->delete();
            return response()->json([
                'message' => 'Unlike berhasil.',
                'data' => ['is_liked' => false, 'like_count' => $content->likes()->count()],
            ]);
        }

        $content->likes()->create(['user_id' => $request->user()->id]);

        return response()->json([
            'message' => 'Like berhasil.',
            'data' => ['is_liked' => true, 'like_count' => $content->likes()->count()],
        ]);
    }

    public function count(Content $content): JsonResponse
    {
        return response()->json([
            'data' => ['like_count' => $content->likes()->count()],
        ]);
    }
}