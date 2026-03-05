<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Helpers\ApiResponseHelper;
use Illuminate\Http\Request;
use Exception;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request)
    {
        try {
            $user = $this->authService->apiUserLogin($request->validated());

            if (!$user) {
                return ApiResponseHelper::error('Invalid credentials', 'unauthorized', 401);
            }

            $token = $user->createToken('user_token')->plainTextToken;

            return ApiResponseHelper::success([
                'user' => new UserResource($user),
                'token' => $token
            ], 'Login successful');

        } catch (Exception $e) {
            return ApiResponseHelper::error($e->getMessage(), 'try_catch', 500, [], $e->getMessage());
        }
    }

    public function profile(Request $request)
    {
        try {
            return ApiResponseHelper::success(new UserResource($request->user()), 'Profile fetched');
        } catch (Exception $e) {
            return ApiResponseHelper::error($e->getMessage(), 'try_catch', 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $this->authService->apiLogout($request->user());
            return ApiResponseHelper::success([], 'Logged out successfully');
        } catch (Exception $e) {
            return ApiResponseHelper::error($e->getMessage(), 'try_catch', 500);
        }
    }
}
