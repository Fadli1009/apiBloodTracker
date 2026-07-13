<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrganizationRequest;
use App\Http\Requests\Api\UpdateOrganizationRequest;
use App\Http\Requests\UpdateStatusOrganization;
use App\Http\Resources\Api\OrganizationResource;
use App\Models\Organization;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Organization::with('creator')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function store(StoreOrganizationRequest $request): JsonResponse
    {
        $organization = Organization::create([
            ...$request->validated(),
            'user_id' => $request->user_id ?? auth('api')->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Organisasi berhasil ditambahkan.',
            'data' => new OrganizationResource($organization->load('creator')),
        ], 201);
    }

    public function show(Organization $organization): JsonResponse
    {
        $organization->load('creator')->loadCount('users');

        return response()->json([
            'success' => true,
            'data' => new OrganizationResource($organization),
        ]);
    }

    public function update(UpdateOrganizationRequest $request, Organization $organization): JsonResponse
    {
        $organization->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Organisasi berhasil diperbarui.',
            'data' => new OrganizationResource($organization->fresh()->load('creator')->loadCount('users')),
        ]);
    }

    public function destroy(Organization $organization): JsonResponse
    {
        $organization->delete();

        return response()->json([
            'success' => true,
            'message' => 'Organisasi berhasil dihapus.',
        ]);
    }

    public function updateStatus(UpdateStatusOrganization $request, $id): JsonResponse
    {
        // dd($id);
        DB::beginTransaction();
        try {
            $organization = Organization::findOrFail($id);
            // dd($organization);
            $organization->update([
                'status' => $request->status,
                'approved_at' => in_array($request->status, ['active', 'rejected'])
                    ? ($organization->approved_at ?? now())
                    : null,
                'approved_by' => in_array($request->status, ['active', 'rejected'])
                    ? ($organization->approved_by ?? auth('api')->id())
                    : null,
            ]);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Status organisasi berhasil diperbarui.',
                'data' => new OrganizationResource($organization->fresh()->load('creator')),
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status organisasi.',
                'error' => $th->getMessage(),
            ], 500);
        }

    }
}
