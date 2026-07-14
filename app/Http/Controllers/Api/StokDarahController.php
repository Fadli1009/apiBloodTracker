<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreStokDarahRequest;
use App\Http\Requests\Api\UpdateStokDarahRequest;
use App\Http\Resources\Api\StokDarahResource;
use App\Http\Resources\StokDarahCollection;
use App\Models\StokDarah;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class StokDarahController extends Controller
{
    public function index()
    {
        $data = StokDarah::with(['golonganDarah', 'lokasiDonor', 'organization'])->paginate(10);

        return new StokDarahCollection($data);
    }

    public function show(int $id): JsonResponse
    {
        $stokDarah = StokDarah::with(['golonganDarah', 'lokasiDonor', 'organization'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new StokDarahResource($stokDarah),
        ]);
    }

    public function store(StoreStokDarahRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validate([
                'organization_id' => 'required|exists:organizations,id',
                'golongan_darah_kode' => 'required|exists:golongan_darah,kode',
                'lokasi_id' => 'required|exists:lokasi_donor,id',
                'jumlah' => 'required|integer|min:0',
            ]);
            $id_organizaion = intval($data['organization_id']);
            $data['organization_id'] = $id_organizaion;
            // dd($data);
            $stokDarah = StokDarah::create($data);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Stok darah berhasil ditambahkan.',
                'data' => new StokDarahResource($stokDarah->load(['golonganDarah', 'lokasiDonor', 'organization'])),
            ], 201);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menambahkan stok darah.',
                'error' => $th->getMessage(),
            ], 500);
        }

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

    public function showStockByOrganization(?int $organizationId = null): JsonResponse
    {
        $query = StokDarah::with(['golonganDarah', 'lokasiDonor', 'organization']);

        if ($organizationId !== null) {
            $query->where('organization_id', $organizationId);
        }

        return response()->json([
            'success' => true,
            'data' => StokDarahResource::collection($query->get()),
        ]);
    }
}
