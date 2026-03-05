<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserProfileRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use App\Helpers\ApiResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Exception;

class ProfileController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function profile(Request $request)
    {
        try {
            return ApiResponseHelper::success(new UserResource($request->user()), 'Profile fetched');
        } catch (Exception $e) {
            return ApiResponseHelper::error($e->getMessage());
        }
    }

    public function update(UpdateUserProfileRequest $request)
    {
        try {
            $user = $request->user();
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $user = $this->userService->updateProfileImage($user, $request->file('image'));
                unset($data['image']);
            }

            $user = $this->userService->updateProfile($user, $data);

            return ApiResponseHelper::success(new UserResource($user), 'Profile updated successfully');
        } catch (Exception $e) {
            return ApiResponseHelper::error($e->getMessage());
        }
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        try {
            $user = $request->user();

            if (!Hash::check($request->current_password, $user->password)) {
                return ApiResponseHelper::error('Current password does not match', 'invalid_password', 400);
            }

            $this->userService->changePassword($user, $request->new_password);

            return ApiResponseHelper::success([], 'Password changed successfully');
        } catch (Exception $e) {
            return ApiResponseHelper::error($e->getMessage());
        }
    }
}
