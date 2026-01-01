<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = auth()->user();
   

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // role column contains 'admin' or 'seller'
        if (!in_array($user->role, $roles)) {
            return response()->json([
                'status' => false,
                'message' => 'Permission denied'
            ], 403);
        }

        return $next($request);
    }
}
