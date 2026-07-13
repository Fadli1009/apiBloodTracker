<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreRiwayatDonorRequest;
use App\Http\Resources\Api\RiwayatDonorResource;
use App\Models\RiwayatDonor;
use Illuminate\Http\JsonResponse;

class RiwayatDonorController extends Controller
{
    public function index(): JsonResponse
    {
        $data = RiwayatDonor::with(['pendonor', 'lokasiDonor', 'dicatatOleh'])->latest('tanggal_donor')->get();

        return response()->json([
            'success' => true,
            'data' => RiwayatDonorResource::collection($data),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $riwayat = RiwayatDonor::with(['pendonor', 'lokasiDonor', 'dicatatOleh'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new RiwayatDonorResource($riwayat),
        ]);
    }

    /**
     * Store riwayat donor baru.
     * 
     * status_validasi itu tipe string : 'menunggu', 'valid', 'tidak_valid', 'dihapus'.
     */
    public function store(StoreRiwayatDonorRequest $request): JsonResponse
    {
        $riwayat = RiwayatDonor::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Riwayat donor berhasil dicatat.',
            'data' => new RiwayatDonorResource($riwayat->load(['pendonor', 'lokasiDonor', 'dicatatOleh'])),
        ], 201);
    }
}
