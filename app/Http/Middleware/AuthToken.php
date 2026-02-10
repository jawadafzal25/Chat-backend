<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class AuthToken
{
    public function handle($request, Closure $next)
{
    $token = $request->header('Authorization');

    if (!$token) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    $token = str_replace('Bearer ', '', $token);

    $user = User::where('api_token', $token)->first();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid token'
        ], 401);
    }


    $request->merge(['auth_user' => $user]);

    return $next($request);
}
}
