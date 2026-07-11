<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreGolonganDarahRequest;
use App\Http\Requests\Api\UpdateGolonganDarahRequest;
use App\Http\Resources\Api\GolonganDarahResource;
use App\Models\GolonganDarah;
use Illuminate\Http\JsonResponse;

class GolonganDarahController extends Controller
{
    public function index(): JsonResponse
    {
        $data = GolonganDarah::all();

        return response()->json([
            'success' => true,
            'data' => GolonganDarahResource::collection($data),
        ]);
    }

    public function show(string $kode): JsonResponse
    {
        $golonganDarah = GolonganDarah::findOrFail($kode);

        return response()->json([
            'success' => true,
            'data' => new GolonganDarahResource($golonganDarah),
        ]);
    }

    public function store(StoreGolonganDarahRequest $request): JsonResponse
    {
        $golonganDarah = GolonganDarah::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Golongan darah berhasil ditambahkan.',
            'data' => new GolonganDarahResource($golonganDarah),
        ], 201);
    }

    public function update(UpdateGolonganDarahRequest $request, string $kode): JsonResponse
    {
        $golonganDarah = GolonganDarah::findOrFail($kode);
        $golonganDarah->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Golongan darah berhasil diperbarui.',
            'data' => new GolonganDarahResource($golonganDarah->fresh()),
        ]);
    }

    public function destroy(string $kode): JsonResponse
    {
        $golonganDarah = GolonganDarah::findOrFail($kode);
        $golonganDarah->delete();

        return response()->json([
            'success' => true,
            'message' => 'Golongan darah berhasil dihapus.',
        ]);
    }
}
