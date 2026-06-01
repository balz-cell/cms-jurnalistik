<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Gallery\GalleryRequest;
use App\Http\Resources\GalleryResource;
use App\Models\Gallery;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;

class GalleryController extends Controller
{
    public function __construct(
        private ImageUploadService $imageUploadService
    ) {}

    public function index(): JsonResponse
    {
        $galleries = Gallery::with('uploader')
            ->latest()
            ->paginate(20);

        return response()->json([
            'data' => GalleryResource::collection($galleries),
            'meta' => [
                'current_page' => $galleries->currentPage(),
                'last_page' => $galleries->lastPage(),
                'total' => $galleries->total(),
            ],
        ]);
    }

    public function store(GalleryRequest $request): JsonResponse
    {
        $path = $this->imageUploadService->upload($request->file('image'), 'galleries');

        $gallery = Gallery::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $path,
            'uploaded_by' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Galeri berhasil ditambahkan.',
            'data' => new GalleryResource($gallery->load('uploader')),
        ], 201);
    }

    public function destroy(Gallery $gallery): JsonResponse
    {
        $this->imageUploadService->delete($gallery->image_path);
        $gallery->delete();

        return response()->json([
            'message' => 'Galeri berhasil dihapus.',
        ]);
    }
}