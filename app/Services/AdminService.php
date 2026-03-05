<?php

namespace App\Services;

use App\Models\Admin;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminService
{
    public function getProfile($admin)
    {
        return $admin;
    }

    public function updateProfile(Admin $admin, array $data)
    {
        $admin->update($data);
        return $admin;
    }

    public function updateProfileImage(Admin $admin, $image)
    {
        if ($admin->image) {
            Storage::disk('public')->delete('profile_images/' . $admin->image);
        }

        $imageName = time() . '.' . $image->extension();
        $image->storeAs('profile_images', $imageName, 'public');

        $admin->update(['image' => $imageName]);
        return $admin;
    }

    public function removeProfileImage(Admin $admin)
    {
        if ($admin->image) {
            Storage::disk('public')->delete('profile_images/' . $admin->image);
            $admin->update(['image' => null]);
        }
        return $admin;
    }

    public function changePassword(Admin $admin, string $newPassword)
    {
        $admin->update(['password' => Hash::make($newPassword)]);
        return $admin;
    }
}
