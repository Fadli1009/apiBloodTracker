<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roleSlugs): Response
    {
        $user = auth('api')->user();

        $allowedIds = Role::whereIn('slug', $roleSlugs)->pluck('id')->toArray();

        if (! $user || ! in_array($user->role_id, $allowedIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden: Anda tidak memiliki akses ke resource ini.',
            ], 403);
        }

        return $next($request);
    }
}
