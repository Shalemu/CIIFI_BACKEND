<?php

namespace App\Http\Controllers\api;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Resources\UserResource;

class AuthController extends Controller
{
    // Register user
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'Admin',
        ]);

        return response()->json([
            'message' => 'User successfully registered',
            'user' => new UserResource($user)
        ], 201);
    }

    // Login user
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = JWTAuth::setToken($token)->toUser();

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
            'user' => new UserResource($user)
        ]);
    }

    // Get profile
    public function profile()
    {
        $user = JWTAuth::parseToken()->authenticate();
        return response()->json(['user' => new UserResource($user)]);
    }

    // Logout user
    public function logout()
    {
        JWTAuth::parseToken()->invalidate();
        return response()->json(['message' => 'User successfully logged out']);
    }

    // Check if user exists
    public function checkUser(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            return response()->json([
                'exists' => true,
                'user_id' => $user->id,
                'name' => $user->name
            ]);
        }

        return response()->json(['exists' => false]);
    }

    // Auto-create user during checkout
    public function firstOrCreateUser($full_name, $email, $phone = null)
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $full_name,
                'phone' => $phone,
                'password' => Hash::make('default123'), // auto password
                 'role'     => 'Customer',
            ]
        );

        return $user;
    }
}
