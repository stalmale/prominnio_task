<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\LoginResource;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Enums\HttpStatus;

class LoginController extends Controller
{
    public function login(LoginRequest $request)
    {
        try {
            // Get credentials
            $credentials = $request->only('email', 'password');

            // Attempt login
            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid credentials'
                ], HttpStatus::UNAUTHORIZED->value);
            }

            // Get user with role
            $user = User::with('role')->where('email', $request->email)->first();

            // Create token
            $token = $user->createToken('token')->plainTextToken;
            $user->token = $token;

            // Store in session (if needed)
            Session::put('id', $user->id);
            Session::put('name', $user->name);

            // Return response
            return response()->json([
                'status'  => true,
                'message' => 'Login successful',
                'data'    => new LoginResource($user)
            ], HttpStatus::OK->value);

        } catch (\Exception $e) {
            // Log error for debugging
            \Log::error('Login failed', ['error' => $e->getMessage()]);

            // Return error response
            return response()->json([
                'status'  => false,
                'message' => 'Login failed',
                'error'   => $e->getMessage()
            ], HttpStatus::INTERNAL_SERVER_ERROR->value);
        }
    }


}
