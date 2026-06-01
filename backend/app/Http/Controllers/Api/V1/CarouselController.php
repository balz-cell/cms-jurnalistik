<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarouselResource;
use App\Models\Carousel;
use Illuminate\Http\JsonResponse;

class CarouselController extends Controller
{
    public function index(): JsonResponse
    {
        $carousels = Carousel::active()->ordered()->get();

        return response()->json([
            'data' => CarouselResource::collection($carousels),
        ]);
    }
}