<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Domain\User\Enums\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:admin,manager,collaborator',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        $user->assignRole(Role::from($data['role'])->value);

        $token = auth('api')->login($user);

        return response()->json(['data' => ['user' => $user->only('id', 'name', 'email'), 'token' => $token, 'token_type' => 'bearer']], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $token = auth('api')->attempt($request->only('email', 'password'));
        if (!$token) return response()->json(['error' => 'Invalid credentials'], 401);

        return response()->json(['data' => ['token' => $token, 'token_type' => 'bearer', 'expires_in' => auth('api')->factory()->getTTL() * 60]]);
    }

    public function refresh(): JsonResponse
    {
        $token = auth('api')->refresh();
        return response()->json(['data' => ['token' => $token, 'token_type' => 'bearer', 'expires_in' => auth('api')->factory()->getTTL() * 60]]);
    }

    public function me(): JsonResponse { return response()->json(['data' => auth('api')->user()]); }
    public function logout(): JsonResponse { auth('api')->logout(); return response()->json(['message' => 'Logged out']); }
}
