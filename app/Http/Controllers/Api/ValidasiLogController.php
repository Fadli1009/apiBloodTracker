<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreValidasiLogRequest;
use App\Http\Resources\Api\ValidasiLogResource;
use App\Models\ValidasiLog;
use Illuminate\Http\JsonResponse;

class ValidasiLogController extends Controller
{
    public function index(): JsonResponse
    {
        $data = ValidasiLog::with('divalidasiOleh')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => ValidasiLogResource::collection($data),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $log = ValidasiLog::with('divalidasiOleh')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new ValidasiLogResource($log),
        ]);
    }

    public function store(StoreValidasiLogRequest $request): JsonResponse
    {
        $log = ValidasiLog::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Log validasi berhasil dicatat.',
            'data' => new ValidasiLogResource($log->load('divalidasiOleh')),
        ], 201);
    }
}
