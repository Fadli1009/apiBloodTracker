<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StorePermintaanDaruratRequest;
use App\Http\Requests\Api\UpdatePermintaanDaruratRequest;
use App\Http\Resources\Api\PermintaanDaruratResource;
use App\Models\PermintaanDarurat;
use Illuminate\Http\JsonResponse;

class PermintaanDaruratController extends Controller
{
    public function index(): JsonResponse
    {
        $data = PermintaanDarurat::with([
            'dibuatOleh', 'golonganDarah', 'lokasiDonor', 'responDonor.pendonor',
        ])->latest()->get();

        return response()->json([
            'success' => true,
            'data' => PermintaanDaruratResource::collection($data),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $permintaan = PermintaanDarurat::with([
            'dibuatOleh', 'golonganDarah', 'lokasiDonor', 'responDonor.pendonor',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PermintaanDaruratResource($permintaan),
        ]);
    }

    public function store(StorePermintaanDaruratRequest $request): JsonResponse
    {
        $permintaan = PermintaanDarurat::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Permintaan darurat berhasil dibuat.',
            'data' => new PermintaanDaruratResource($permintaan->load([
                'dibuatOleh', 'golonganDarah', 'lokasiDonor',
            ])),
        ], 201);
    }

    public function update(UpdatePermintaanDaruratRequest $request, int $id): JsonResponse
    {
        $permintaan = PermintaanDarurat::findOrFail($id);
        $permintaan->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Status permintaan darurat berhasil diperbarui.',
            'data' => new PermintaanDaruratResource($permintaan->fresh()->load([
                'dibuatOleh', 'golonganDarah', 'lokasiDonor', 'responDonor.pendonor',
            ])),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $permintaan = PermintaanDarurat::findOrFail($id);
        $permintaan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Permintaan darurat berhasil dihapus.',
        ]);
    }
}
