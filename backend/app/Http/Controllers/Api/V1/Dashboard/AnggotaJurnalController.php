<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnggotaJurnalResource;
use App\Models\AnggotaJurnal;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnggotaJurnalController extends Controller
{
    public function __construct(
        private ImageUploadService $imageUploadService
    ) {}

    public function index(): JsonResponse
    {
        $anggota = AnggotaJurnal::with(['user', 'divisions'])->orderBy('position')->orderBy('joined_at', 'desc')->get();
        return response()->json(['data' => AnggotaJurnalResource::collection($anggota)]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nis' => 'nullable|string|max:50',
            'full_name' => 'required_without:user_id|string|max:150',
            'position' => 'required|string|max:100',
            'status' => 'nullable|string|max:50',
            'joined_at' => 'nullable|date',
            'division_ids' => 'nullable|array',
            'division_ids.*' => 'exists:divisions,id',
            'photo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $this->imageUploadService->upload($request->file('photo'), 'anggota');
        }

        $anggota = AnggotaJurnal::create($validated);

        if ($request->has('division_ids')) {
            $anggota->divisions()->sync($request->division_ids);
        }

        $anggota->load(['user', 'divisions']);

        return response()->json([
            'message' => 'Anggota berhasil ditambahkan.',
            'data' => new AnggotaJurnalResource($anggota),
        ], 201);
    }

    public function show(AnggotaJurnal $anggotaJurnal): JsonResponse
    {
        $anggotaJurnal->load(['user', 'divisions']);
        return response()->json(['data' => new AnggotaJurnalResource($anggotaJurnal)]);
    }

    public function update(Request $request, AnggotaJurnal $anggotaJurnal): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nis' => 'nullable|string|max:50',
            'full_name' => 'required_without:user_id|string|max:150',
            'position' => 'required|string|max:100',
            'status' => 'nullable|string|max:50',
            'joined_at' => 'nullable|date',
            'division_ids' => 'nullable|array',
            'division_ids.*' => 'exists:divisions,id',
            'photo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'delete_photo' => 'nullable|boolean',
        ]);

        if ($request->hasFile('photo')) {
            $oldPhoto = $anggotaJurnal->photo;
            $validated['photo'] = $this->imageUploadService->upload($request->file('photo'), 'anggota', $oldPhoto);
        }

        if ($request->boolean('delete_photo') && $anggotaJurnal->photo) {
            $this->imageUploadService->delete($anggotaJurnal->photo);
            $validated['photo'] = null;
        }

        $anggotaJurnal->update($validated);

        if ($request->has('division_ids')) {
            $anggotaJurnal->divisions()->sync($request->division_ids);
        }

        $anggotaJurnal->load(['user', 'divisions']);

        return response()->json([
            'message' => 'Anggota berhasil diupdate.',
            'data' => new AnggotaJurnalResource($anggotaJurnal),
        ]);
    }

    public function destroy(AnggotaJurnal $anggotaJurnal): JsonResponse
    {
        if ($anggotaJurnal->photo) {
            $this->imageUploadService->delete($anggotaJurnal->photo);
        }
        $anggotaJurnal->delete();
        return response()->json(['message' => 'Anggota berhasil dihapus.']);
    }
}
