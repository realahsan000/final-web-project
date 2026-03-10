<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class PatientAuthController extends Controller
{
    // ─── Login ─────────────────────────────────────────────

    /**
     * Show the patient login form.
     */
    public function showLoginForm()
    {
        return view('patient.login');
    }

    /**
     * Handle patient login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Find the patient by email, ensure portal is enabled
        $patient = Patient::where('email', $request->email)
            ->where('portal_enabled', true)
            ->first();

        if (! $patient || ! Hash::check($request->password, $patient->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid credentials or portal not activated.']);
        }

        Auth::guard('patient')->login($patient, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('patient.dashboard'));
    }

    // ─── Registration ──────────────────────────────────────

    /**
     * Show the patient registration form.
     */
    public function showRegisterForm()
    {
        return view('patient.register');
    }

    /**
     * Handle patient registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            'mr_number' => 'required|string',
            'email'     => 'required|email',
            'phone'     => 'required|string|min:10',
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Find an existing patient by MR number
        $patient = Patient::where('mr_number', $request->mr_number)->first();

        if (! $patient) {
            return back()
                ->withInput($request->only('mr_number', 'email', 'phone'))
                ->withErrors(['mr_number' => 'No patient found with this MR Number. Please contact the lab.']);
        }

        // Verify phone matches the one on file
        $normalizedInput  = preg_replace('/[^0-9]/', '', $request->phone);
        $normalizedStored = preg_replace('/[^0-9]/', '', $patient->phone);

        if (! Str::endsWith($normalizedInput, substr($normalizedStored, -7))
            && ! Str::endsWith($normalizedStored, substr($normalizedInput, -7))) {
            return back()
                ->withInput($request->only('mr_number', 'email', 'phone'))
                ->withErrors(['phone' => 'The phone number does not match our records.']);
        }

        // Check if another patient already uses this email for portal
        $existingEmail = Patient::where('email', $request->email)
            ->where('portal_enabled', true)
            ->where('id', '!=', $patient->id)
            ->exists();

        if ($existingEmail) {
            return back()
                ->withInput($request->only('mr_number', 'email', 'phone'))
                ->withErrors(['email' => 'This email is already registered with another account.']);
        }

        // Check if already registered
        if ($patient->portal_enabled && $patient->password) {
            return back()
                ->withInput($request->only('mr_number', 'email'))
                ->withErrors(['mr_number' => 'This MR Number is already registered. Please log in instead.']);
        }

        // Activate the portal
        $patient->update([
            'email'          => $request->email,
            'password'       => $request->password, // auto-hashed via 'hashed' cast
            'portal_enabled' => true,
        ]);

        // Log them in
        Auth::guard('patient')->login($patient);
        $request->session()->regenerate();

        return redirect()->route('patient.dashboard')
            ->with('success', 'Welcome to the Patient Portal! Your account has been activated.');
    }

    // ─── Logout ────────────────────────────────────────────

    /**
     * Handle patient logout.
     */
    public function logout(Request $request)
    {
        Auth::guard('patient')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('patient.login')
            ->with('success', 'You have been logged out successfully.');
    }

    // ─── Forgot Password ──────────────────────────────────

    /**
     * Show the forgot password form.
     */
    public function showForgotForm()
    {
        return view('patient.forgot-password');
    }

    /**
     * Send password reset link to patient's email.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Check if patient with this email exists and has portal enabled
        $patient = Patient::where('email', $request->email)
            ->where('portal_enabled', true)
            ->first();

        // Always show success to prevent email enumeration
        if (! $patient) {
            return back()->with('status', 'If an account exists with that email, you will receive a reset link shortly.');
        }

        $status = Password::broker('patients')->sendResetLink(
            ['email' => $request->email]
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'If an account exists with that email, you will receive a reset link shortly.')
            : back()->withErrors(['email' => __($status)]);
    }

    // ─── Reset Password ───────────────────────────────────

    /**
     * Show the password reset form.
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('patient.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Handle password reset.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::broker('patients')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Patient $patient, string $password) {
                $patient->forceFill([
                    'password'       => $password, // auto-hashed via cast
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('patient.login')->with('success', 'Your password has been reset successfully. Please log in.')
            : back()->withErrors(['email' => [__($status)]]);
    }
}
