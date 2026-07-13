<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreLokasiDonorRequest;
use App\Http\Requests\Api\UpdateLokasiDonorRequest;
use App\Http\Resources\Api\LokasiDonorResource;
use App\Models\LokasiDonor;
use App\Models\Organization;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class LokasiDonorController extends Controller
{
    public function index(): JsonResponse
    {
        $user = auth('api')->user()->load('role', 'organizations');
        $data = LokasiDonor::where('organization_id', $user->organizations->id)->get();

        return response()->json([
            'success' => true,
            'data' => $data,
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
        try {
            $data = $request->validate([
                'organization_id' => 'required|exists:organizations,id',
                'nama' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'kota' => 'required|string|max:255',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'telepon' => 'nullable|string|max:20',
                'jam_operasional' => 'nullable|string|max:255',
            ]);
            $organisasi = Organization::find($data['organization_id']);
            // dd($organisasi);
            if ($organisasi->status == 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Organisasi belum diverifikasi.',
                ], 403);
            }

            $lokasiDonor = LokasiDonor::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Lokasi donor berhasil ditambahkan.',
                'data' => new LokasiDonorResource($lokasiDonor),
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan lokasi donor.',
                'response' => $th->getMessage(),
            ], 500);
        }

    }

    public function update(UpdateLokasiDonorRequest $request, int $id): JsonResponse
    {
        // dd($id);
        DB::beginTransaction();
        try {
            $request->validate([
                'organization_id' => 'required|exists:organizations,id',
                'nama' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'kota' => 'required|string|max:255',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'telepon' => 'nullable|string|max:20',
                'jam_operasional' => 'nullable|string|max:255',
            ]);
            $lokasiDonor = LokasiDonor::findOrFail($id);
            $lokasiDonor->update($request->validated());
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Lokasi donor berhasil diperbarui.',
                'data' => new LokasiDonorResource($lokasiDonor->fresh()),
            ]);
        } catch (\Throwable $th) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui lokasi donor.',
                'response' => $th->getMessage(),
            ], 500);
        }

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
