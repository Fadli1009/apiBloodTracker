<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\UserResource;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string|min:6',
            ]);

            if (! $token = auth('api')->attempt($request->only('email', 'password'))) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $user = auth('api')->user()->load(['role', 'organizations']);

            return response()->json([
                'message' => 'Login successful',
                'token' => $token,
                'user' => new UserResource($user),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => 'Login failed', 'message' => $e->getMessage()], 500);
        }

        DB::commit();

    }

    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    public function me(): JsonResponse
    {
        try {
            // dd(auth('api')->user());
            if (! auth('api')->check()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            $user = auth('api')->user()->load(['role', 'organizations']);

            return response()->json(new UserResource($user));
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to retrieve user', 'message' => $e->getMessage()], 500);
        }

    }

    public function register(Request $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
                'role_id' => 'nullable|integer|exists:roles,id',
                'nama_organisasi' => 'required_if:role_id,4|string|max:255',
                'alamat_organisasi' => 'required_if:role_id,4|string|max:255',
                'telepon_organisasi' => 'required_if:role_id,4|string|max:20',
                'email_organisasi' => 'required_if:role_id,4|email|unique:organizations,email',
                'jenis_organisasi' => 'nullable|string|max:255',
            ]);

            $id_role = intval($request->role_id);
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role_id' => $id_role,
            ]);

            if ($user->role_id === 4) {
                Organization::create([
                    'user_id' => $user->id,
                    'nama' => $request->nama_organisasi,
                    'alamat' => $request->alamat_organisasi,
                    'telepon' => $request->telepon_organisasi,
                    'email' => $request->email_organisasi,
                    'status' => 'pending',
                    'jenis' => $request->jenis_organisasi ?? null,
                ]);
            }

            $token = auth('api')->login($user);
            DB::commit();
            $user->load('role');

            return response()->json([
                'message' => 'Registration successful',
                'token' => $token,
                'user' => new UserResource($user),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => 'Registration failed', 'message' => $e->getMessage()], 500);
        }

    }

}
