<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnggotaJurnalResource;
use App\Http\Resources\DivisionResource;
use App\Models\AnggotaJurnal;
use App\Models\Division;
use Illuminate\Http\JsonResponse;

class OrganizationController extends Controller
{
    public function structure(): JsonResponse
    {
        $divisions = Division::with(['anggotaJurnals' => function ($q) {
            $q->with('divisions');
        }])->orderBy('order')->get();

        $leaders = AnggotaJurnal::with('divisions')
            ->whereIn('position', ['Ketua', 'Wakil', 'Bendahara 1', 'Bendahara 2', 'Sekretaris 1', 'Sekretaris 2'])
            ->orderByRaw("FIELD(position, 'Ketua', 'Wakil', 'Sekretaris 1', 'Sekretaris 2', 'Bendahara 1', 'Bendahara 2')")
            ->get();

        $divisionHeads = AnggotaJurnal::with('divisions')
            ->whereIn('position', [
                'Ketua divisi kameramen',
                'Ketua divisi penulis',
                'Ketua divisi editor',
                'Ketua divisi reporter',
            ])->get();

        return response()->json([
            'data' => [
                'leaders' => AnggotaJurnalResource::collection($leaders),
                'division_heads' => AnggotaJurnalResource::collection($divisionHeads),
                'divisions' => DivisionResource::collection($divisions),
            ],
        ]);
    }

    public function members(): JsonResponse
    {
        $anggota = AnggotaJurnal::with(['user', 'divisions'])
            ->orderBy('position')
            ->get();

        return response()->json(['data' => AnggotaJurnalResource::collection($anggota)]);
    }
}
