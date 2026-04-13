<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $user = new User();
        $user->fill($request->all());
        $user->password = $request['password'];
        $user->save();

        return response()->json([
            'message' => 'User successfully registered',
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $user = User::query()->where('email', $request['email'])
            ->where('password', $request['password'])
            ->first();

        if (!$user) {

            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        $token = $user->createToken('token-name')->accessToken;

        return response()->json([
            'access_token' => $token,
            'message' => 'User successfully logged in',
        ]);
    }
}
