<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Resources\DivisionResource;
use App\Models\Division;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DivisionController extends Controller
{
    public function index(): JsonResponse
    {
        $divisions = Division::orderBy('order')->withCount('anggotaJurnals')->get();
        return response()->json(['data' => DivisionResource::collection($divisions)]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $division = Division::create($validated);

        return response()->json([
            'message' => 'Divisi berhasil ditambahkan.',
            'data' => new DivisionResource($division),
        ], 201);
    }

    public function update(Request $request, Division $division): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $division->update($validated);

        return response()->json([
            'message' => 'Divisi berhasil diupdate.',
            'data' => new DivisionResource($division),
        ]);
    }

    public function destroy(Division $division): JsonResponse
    {
        $division->delete();
        return response()->json(['message' => 'Divisi berhasil dihapus.']);
    }
}
