<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Models\SecurityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordController extends Controller
{
    /**
     * Show the change-password form.
     */
    public function showChangeForm(): View
    {
        return view('auth.change-password', [
            'forceChange' => auth()->user()->mustChangePassword(),
        ]);
    }

    /**
     * Handle the password change.
     */
    public function changePassword(ChangePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'password'             => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        // Log the password change
        SecurityLog::log($user->id, SecurityLog::ACTION_PASSWORD_CHANGE);

        return redirect()->route('dashboard')
            ->with('success', 'Your password has been changed successfully.');
    }
}
