<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Resources\AdminLoginResource;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Enums\HttpStatus;

class AdminLoginController extends Controller
{
    public function login(AdminLoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // Attempt login
        if (!Auth::attempt($credentials)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], HttpStatus::UNAUTHORIZED->value);
        }

        $user = User::with('role')->where('email', $request->email)->first();

        // Check if user is admin
        if ($user->role->role_name !== 'admin') {
            Auth::logout();
            return response()->json([
                'status' => false,
                'message' => 'Access denied. Not an admin.'
            ], HttpStatus::FORBIDDEN->value);
        }

        // Generate personal access token
        $token = $user->createToken('admin_token')->plainTextToken;

        // Save token in user instance for Resource
        $user->token = $token;

        // Create session
        Session::put('admin_id', $user->id);
        Session::put('admin_name', $user->name);

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'data' => new AdminLoginResource($user)
        ], HttpStatus::OK->value);
    }

    public function logout()
    {
        $user = Auth::user();
        if ($user) {
            // Revoke all tokens
            $user->tokens()->delete();

            // Clear session
            Session::flush();

            Auth::logout();
        }

        return response()->json([
            'status' => true,
            'message' => 'Logout successful'
        ], HttpStatus::OK->value);
    }
}
