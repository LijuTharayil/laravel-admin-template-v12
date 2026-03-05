<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAdminProfileRequest;
use App\Http\Requests\ChangePasswordRequest;
use App\Services\AdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    public function index(Request $request)
    {
        return view('admin.profile', ['admin' => $request->user()]);
    }

    public function update(UpdateAdminProfileRequest $request)
    {
        $admin = $request->user();
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->adminService->updateProfileImage($admin, $request->file('image'));
            unset($data['image']);
        }

        $this->adminService->updateProfile($admin, $data);

        return back()->with('success', 'Profile updated successfully');
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $admin = $request->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match']);
        }

        $this->adminService->changePassword($admin, $request->new_password);

        return back()->with('success', 'Password changed successfully');
    }
}
