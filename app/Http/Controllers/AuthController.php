<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuthRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserNotificationMail;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{

        # register (User / Admin)

    public function register(StoreAuthRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
            'status'   => 'active',
        ]);

        Mail::to($user->email)->send(
            new UserNotificationMail($user, 'register')
        );

        return response()->json([
            'success' => true,
            'message' => $user->role === 'admin'
                ? 'Admin registered successfully'
                : 'User registered successfully',
            'data' => $user
        ], 201);
    }

                       #login
    public function login(StoreAuthRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        $user->api_token = bin2hex(random_bytes(30));
        $user->save();

        Mail::to($user->email)->send(
            new UserNotificationMail($user, 'login')
        );

        return response()->json([
            'success' => true,
            'message' => 'Login successful, email sent',
            'token'   => $user->api_token,
            'user'    => $user
        ]);
    }

             # logout
    public function logout(): JsonResponse
    {
        $token = request()->bearerToken();

        $user = User::where('api_token', $token)->first();

        if ($user) {
            $user->api_token = null;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }


    // public function me(): JsonResponse
    // {
    //     $token = request()->bearerToken();

    //     $user = User::where('api_token', $token)->first();

    //     if (!$user) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unauthorized'
    //         ], 401);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'user' => $user
    //     ]);
    // }
}
