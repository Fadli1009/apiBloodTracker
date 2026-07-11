<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreLokasiDonorRequest;
use App\Http\Requests\Api\UpdateLokasiDonorRequest;
use App\Http\Resources\Api\LokasiDonorResource;
use App\Models\LokasiDonor;
use Illuminate\Http\JsonResponse;

class LokasiDonorController extends Controller
{
    public function index(): JsonResponse
    {
        $data = LokasiDonor::all();

        return response()->json([
            'success' => true,
            'data' => LokasiDonorResource::collection($data),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $lokasiDonor = LokasiDonor::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new LokasiDonorResource($lokasiDonor),
        ]);
    }

    public function store(StoreLokasiDonorRequest $request): JsonResponse
    {
        $lokasiDonor = LokasiDonor::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Lokasi donor berhasil ditambahkan.',
            'data' => new LokasiDonorResource($lokasiDonor),
        ], 201);
    }

    public function update(UpdateLokasiDonorRequest $request, int $id): JsonResponse
    {
        $lokasiDonor = LokasiDonor::findOrFail($id);
        $lokasiDonor->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Lokasi donor berhasil diperbarui.',
            'data' => new LokasiDonorResource($lokasiDonor->fresh()),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $lokasiDonor = LokasiDonor::findOrFail($id);
        $lokasiDonor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lokasi donor berhasil dihapus.',
        ]);
    }
}
