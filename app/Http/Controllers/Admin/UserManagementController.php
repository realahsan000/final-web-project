<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\SecurityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    /**
     * Display a listing of all users.
     */
    public function index(): View
    {
        $users = User::with('role')->orderBy('created_at', 'desc')->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $roles = Role::all();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user in the database.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create([
            'name'                 => $request->name,
            'username'             => $request->username,
            'email'                => $request->email,
            'password'             => Hash::make($request->password),
            'role_id'              => $request->role_id,
            'is_active'            => true,
            'must_change_password' => true, // Force new users to change on first login
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully. They will be asked to change their password on first login.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $roles = Role::all();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in the database.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = [
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'role_id'  => $request->role_id,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Toggle the active status of a user.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $status = $user->is_active ? 'activated' : 'deactivated';

        return redirect()->route('admin.users.index')
            ->with('success', "User {$status} successfully.");
    }

    /**
     * Reset a user's password (admin action).
     * Sets a temporary password and forces user to change it on next login.
     */
    public function resetPassword(User $user): RedirectResponse
    {
        // Don't allow resetting own password through this route
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Use the Change Password page to update your own password.');
        }

        // Generate a temporary password
        $tempPassword = 'Temp@' . Str::random(8);

        $user->update([
            'password'             => Hash::make($tempPassword),
            'must_change_password' => true,
            'failed_attempts'      => 0,
            'locked_until'         => null,
        ]);

        // Log the reset action
        SecurityLog::log($user->id, SecurityLog::ACTION_PASSWORD_RESET);

        return redirect()->route('admin.users.index')
            ->with('success', "Password for {$user->name} has been reset. Temporary password: {$tempPassword}");
    }

    /**
     * Remove the specified user from the database.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
