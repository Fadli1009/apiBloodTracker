<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateNotifikasiRequest;
use App\Http\Resources\Api\NotifikasiResource;
use App\Models\Notifikasi;
use Illuminate\Http\JsonResponse;

class NotifikasiController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => NotifikasiResource::collection($data),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $notifikasi = Notifikasi::where('user_id', auth()->id())->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new NotifikasiResource($notifikasi),
        ]);
    }

    public function update(UpdateNotifikasiRequest $request, int $id): JsonResponse
    {
        $notifikasi = Notifikasi::where('user_id', auth()->id())->findOrFail($id);
        $notifikasi->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil diperbarui.',
            'data' => new NotifikasiResource($notifikasi->fresh()),
        ]);
    }
}
