<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Admin;

class AuthService
{
    /**
     * Login logic for Web User
     */
    public function webUserLogin(array $credentials, bool $remember = false)
    {
        return Auth::guard('web')->attempt($credentials, $remember);
    }

    /**
     * Login logic for Web Admin
     */
    public function webAdminLogin(array $credentials, bool $remember = false)
    {
        return Auth::guard('admin')->attempt($credentials, $remember);
    }

    /**
     * Login logic for API User
     */
    public function apiUserLogin(array $credentials)
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return null;
        }

        return $user;
    }

    /**
     * Logout logic for Web
     */
    public function webLogout(string $guard)
    {
        Auth::guard($guard)->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    /**
     * Logout logic for API
     */
    public function apiLogout($user)
    {
        $user->tokens()->delete();
    }
}
