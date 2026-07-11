<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreStokDarahRequest;
use App\Http\Requests\Api\UpdateStokDarahRequest;
use App\Http\Resources\Api\StokDarahResource;
use App\Models\StokDarah;
use Illuminate\Http\JsonResponse;

class StokDarahController extends Controller
{
    public function index(): JsonResponse
    {
        $data = StokDarah::with(['golonganDarah', 'lokasiDonor'])->get();

        return response()->json([
            'success' => true,
            'data' => StokDarahResource::collection($data),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $stokDarah = StokDarah::with(['golonganDarah', 'lokasiDonor'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new StokDarahResource($stokDarah),
        ]);
    }

    public function store(StoreStokDarahRequest $request): JsonResponse
    {
        $stokDarah = StokDarah::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Stok darah berhasil ditambahkan.',
            'data' => new StokDarahResource($stokDarah->load(['golonganDarah', 'lokasiDonor'])),
        ], 201);
    }

    public function update(UpdateStokDarahRequest $request, int $id): JsonResponse
    {
        $stokDarah = StokDarah::findOrFail($id);
        $stokDarah->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Stok darah berhasil diperbarui.',
            'data' => new StokDarahResource($stokDarah->fresh()->load(['golonganDarah', 'lokasiDonor'])),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $stokDarah = StokDarah::findOrFail($id);
        $stokDarah->delete();

        return response()->json([
            'success' => true,
            'message' => 'Stok darah berhasil dihapus.',
        ]);
    }
}
