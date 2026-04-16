<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('[User] User Auth')]
class AuthController extends Controller
{
    #[Endpoint('Register')]
    #[BodyParam('phone', 'string', '', true, example: '081234567890')]
    #[BodyParam('password', 'string', '', true, example: '123456')]
    #[BodyParam('password_confirmation', 'string', '', true, example: '123456')]
    #[BodyParam('token', 'string', '', true)]
    #[BodyParam('whatsapp_token', 'string', '', true)]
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

    #[Endpoint('Login')]
    #[BodyParam('email', 'string', '', true, example: 'tes')]
    #[BodyParam('password', 'string', '', true, example: '123456')]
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
