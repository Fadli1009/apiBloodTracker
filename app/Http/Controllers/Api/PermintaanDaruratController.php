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

    /**
     * membuat permintaan darurat baru.
     * 
     * statusnya itu tipe string : 'stabil', 'menengah', 'mendesak'.
     */
    public function store(StorePermintaanDaruratRequest $request): JsonResponse
    {
        $data = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'dibuat_oleh' => 'required|exists:users,id',
            'golongan_darah' => 'required|exists:golongan_darah,kode',
            'lokasi_id' => 'required|exists:lokasi_donor,id',
            'jumlah_dibutuhkan' => 'required|integer|min:1',
            'batas_waktu' => 'required|date|after:now',
            'status' => 'required|string|in:stabil,menengah,mendesak',
            'judul' => 'required|string|max:255',
            'tujuan' => 'nullable|string',
            'kontak' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        $permintaan = PermintaanDarurat::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan darurat berhasil dibuat.',
            'data' => new PermintaanDaruratResource($permintaan->load([
                'dibuatOleh', 'golonganDarah', 'lokasiDonor', 'organization',
            ])),
        ], 201);
    }

    /**
     * Update status permintaan darurat.
     * 
     * statusnya itu tipe string : 'stabil', 'menengah', 'mendesak'.
     */
    public function update(UpdatePermintaanDaruratRequest $request, int $id): JsonResponse
    {
        // dd($request->all());
        $permintaan = PermintaanDarurat::findOrFail($id);
        $permintaan->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Status permintaan darurat berhasil diperbarui.',
            'data' => new PermintaanDaruratResource($permintaan->fresh()->load([
                'dibuatOleh', 'golonganDarah', 'lokasiDonor', 'responDonor.pendonor', 'organization',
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
