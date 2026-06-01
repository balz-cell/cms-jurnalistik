<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Carousel\CarouselRequest;
use App\Http\Resources\CarouselResource;
use App\Models\Carousel;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;

class CarouselController extends Controller
{
    public function __construct(
        private ImageUploadService $imageUploadService
    ) {}

    public function index(): JsonResponse
    {
        $carousels = Carousel::ordered()->get();

        return response()->json([
            'data' => CarouselResource::collection($carousels),
        ]);
    }

    public function store(CarouselRequest $request): JsonResponse
    {
        $path = $this->imageUploadService->upload($request->file('image'), 'carousels');

        $carousel = Carousel::create(array_merge(
            $request->safe()->except('image'),
            ['image_path' => $path]
        ));

        return response()->json([
            'message' => 'Carousel berhasil ditambahkan.',
            'data' => new CarouselResource($carousel),
        ], 201);
    }

    public function update(CarouselRequest $request, Carousel $carousel): JsonResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageUploadService->upload(
                $request->file('image'),
                'carousels',
                $carousel->getOriginal('image_path')
            );
        }

        $carousel->update($data);

        return response()->json([
            'message' => 'Carousel berhasil diupdate.',
            'data' => new CarouselResource($carousel),
        ]);
    }

    public function destroy(Carousel $carousel): JsonResponse
    {
        $this->imageUploadService->delete($carousel->image_path);
        $carousel->delete();

        return response()->json([
            'message' => 'Carousel berhasil dihapus.',
        ]);
    }
}