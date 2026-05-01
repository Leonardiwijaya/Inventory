<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

#[Group('[User] User Auth')]
class AuthController extends Controller
{
    #[Endpoint('Login')]
    #[BodyParam('email', 'string', '', true, example: 'tes')]
    #[BodyParam('password', 'string', '', true, example: '123456')]
    public function login(Request $request): JsonResponse
    {
        try {
            $user = User::query()->where('email', $request['email'])
                ->where('password', $request['password'])
                ->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Invalid credentials',
                ], 401);
            }

            $token = $user->createToken('token-name')->accessToken;

        } catch (Exception $exception) {
            throw $exception;
        }

        return response()->json([
            'access_token' => $token,
            'message' =>  __('success.login_success'),
        ]);
    }

    #[Endpoint('Register')]
    #[BodyParam('phone', 'string', '', true, example: '081234567890')]
    #[BodyParam('password', 'string', '', true, example: '123456')]
    #[BodyParam('password_confirmation', 'string', '', true, example: '123456')]
    #[BodyParam('token', 'string', '', true)]
    #[BodyParam('whatsapp_token', 'string', '', true)]
    public function register(Request $request): JsonResponse
    {
        try {
            $user = new User();
            $user->fill($request->all());
            $user->password = $request['password'];
            $user->save();

        } catch (Exception $exception) {
            throw $exception;
        }

        return response()->json([
            'message' => __('success.register_success'),
        ]);
    }

    #[Endpoint('Refresh')]
    #[BodyParam('refresh_token', 'string', '', true)]
    public function refresh(Request $request): JsonResponse
    {
        try {


        } catch (Exception $exception) {
            throw $exception;
        }

        return response()->json([
            'message' => __('success.register_success'),
        ]);
    }

    #[Endpoint('Change Password')]
    #[BodyParam('old_password', 'string', '', true, example: 'tes')]
    #[BodyParam('new_password', 'string', '', true, example: '123456')]
    public function changePassword(Request $request): JsonResponse
    {
        $user = auth()->user();
        try {
            if ($user->password !== $request['old_password']) {
                throw new BadRequestHttpException(__('error.change_password_failed'));
            }

            $user->password = $request['new_password'];
            $user->save();
        } catch (Exception $exception) {
            throw $exception;
        }

        return response()->json([
            'message' => __('success.change_password_success'),
        ]);
    }

    #[Endpoint('Revoke')]
    public function revoke(): JsonResponse
    {
        try {


        } catch (Exception) {
            throw new BadRequestHttpException(__('error.logout_failed'));
        }

        return response()->json([
            'message' => __('success.logout_success'),
        ]);
    }

    #[Endpoint('Get Me')]
    public function getMe(): UserResource
    {
        $user = auth()->user();

        return new UserResource($user);
    }

    #[Endpoint('update Me')]
    #[BodyParam('name', 'string', '', true)]
    #[BodyParam('email', 'string', '', true)]
    public function updateMe(Request $request): UserResource
    {
        DB::beginTransaction();
        try {
            $user = auth()->user();
            $user->fill($request->all());
            $user->saveOrFail();

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }

        $resource = new UserResource($user);

        return $resource->additional([
            'message' => __('success.update_profile_success'),
        ]);
    }
}
