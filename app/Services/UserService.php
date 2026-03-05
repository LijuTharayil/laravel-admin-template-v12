<?php

namespace App\Services;

use App\Models\User;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserService
{
    public function getProfile($user)
    {
        return $user;
    }

    public function updateProfile(User $user, array $data)
    {
        $user->update($data);
        return $user;
    }

    public function updateProfileImage(User $user, $image)
    {
        if ($user->image) {
            Storage::disk('public')->delete('profile_images/' . $user->image);
        }

        $imageName = time() . '.' . $image->extension();
        $image->storeAs('profile_images', $imageName, 'public');

        $user->update(['image' => $imageName]);
        return $user;
    }

    public function removeProfileImage(User $user)
    {
        if ($user->image) {
            Storage::disk('public')->delete('profile_images/' . $user->image);
            $user->update(['image' => null]);
        }
        return $user;
    }

    public function changePassword(User $user, string $newPassword)
    {
        $user->update(['password' => Hash::make($newPassword)]);
        return $user;
    }
}
