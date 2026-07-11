<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreResponDonorRequest;
use App\Http\Requests\Api\UpdateResponDonorRequest;
use App\Http\Resources\Api\ResponDonorResource;
use App\Models\ResponDonor;
use Illuminate\Http\JsonResponse;

class ResponDonorController extends Controller
{
    public function index(): JsonResponse
    {
        $data = ResponDonor::with(['permintaanDarurat', 'pendonor'])->latest()->get();

        return response()->json([
            'success' => true,
            'data' => ResponDonorResource::collection($data),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $respon = ResponDonor::with(['permintaanDarurat', 'pendonor'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new ResponDonorResource($respon),
        ]);
    }

    public function store(StoreResponDonorRequest $request): JsonResponse
    {
        $respon = ResponDonor::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Respon donor berhasil dikirim.',
            'data' => new ResponDonorResource($respon->load(['permintaanDarurat', 'pendonor'])),
        ], 201);
    }

    public function update(UpdateResponDonorRequest $request, int $id): JsonResponse
    {
        $respon = ResponDonor::findOrFail($id);
        $respon->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Status respon berhasil diperbarui.',
            'data' => new ResponDonorResource($respon->fresh()->load(['permintaanDarurat', 'pendonor'])),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $respon = ResponDonor::findOrFail($id);
        $respon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Respon donor berhasil dihapus.',
        ]);
    }
}
