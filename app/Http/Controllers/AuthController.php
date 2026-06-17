<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Laravel\Passport\Token;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

#[Group('Auth')]
class AuthController extends Controller
{
    #[Endpoint('Login')]
    #[BodyParam('email', 'string', '', true, example: 'leon@gmail.com')]
    #[BodyParam('password', 'string', '', true, example: '123456')]
    public function login(Request $request): JsonResponse
    {
        try {
            $user = User::query()->where('email', $request['email'])
                ->first();

            if (!Hash::check($request->get('password'), $user?->password)) {
                return response()->json([
                    'message' => __('error.wrong_email_or_password'),
                ], 401);
            }

            $response = Http::asForm()->post(config('app.url') . '/oauth/token', [
                'grant_type' => 'password',
                'client_id' => config('passport.clients.users.id'),
                'client_secret' => config('passport.clients.users.secret'),
                'username' => $request->email,
                'password' => $request->password,
                'scope' => '',
            ]);

        } catch (Exception $exception) {
            throw $exception;
        }

        return response()->json([
            'data' => $response->json(),
            'message' =>  __('success.login_success'),
        ]);
    }

    #[Endpoint('Register')]
    #[BodyParam('name', 'string', '', true, example: 'leon')]
    #[BodyParam('email', 'string', '', true, example: 'leon@gmail.com')]
    #[BodyParam('password', 'string', '', true, example: '123456')]
    public function register(Request $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $user = new User();
            $user->fill($request->all());
            $user->password = Hash::make($request->get('password'));
            $user->saveOrFail();

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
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
            $response = Http::asForm()->post(config('app.url') . '/oauth/token', [
                'grant_type' => 'refresh_token',
                'client_id' => config('passport.clients.users.id'),
                'client_secret' => config('passport.clients.users.secret'),
                'refresh_token' => $request->refresh_token,
                'scope' => '',
            ]);

        } catch (Exception $exception) {
            throw $exception;
        }

        return response()->json([
            'data'  => $response->json()
        ]);
    }

    #[Endpoint('Change Password')]
    #[BodyParam('old_password', 'string', '', true, example: 'tes')]
    #[BodyParam('new_password', 'string', '', true, example: '123456')]
    public function changePassword(Request $request): JsonResponse
    {
        $user = auth()->user();
        try {
            if (!Hash::check($request['old_password'], $user->password)) {
                throw new BadRequestHttpException(__('error.change_password_failed'));
            }

            $user->password = Hash::make($request['new_password']);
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
            auth()->user()->tokens()->each(function (Token $token) {
                $token->revoke();
                $token->refreshToken?->revoke();
            });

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
