@extends('layouts.app')

@section('title', 'Change Password')
@section('breadcrumb', 'Security › Change Password')

@section('content')

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            {{ session('warning') }}
        </div>
    @endif

    <div class="card" style="max-width: 560px;">
        <div class="card-header">
            <h3>
                @if ($forceChange)
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--warning)" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Set Your New Password
                @else
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    Change Password
                @endif
            </h3>
        </div>

        @if ($forceChange)
            <div class="alert alert-warning" style="margin: 16px 20px 0;">
                Your password has been reset by an administrator. You must set a new password before accessing the system.
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="card-body">
            @csrf

            {{-- Current Password (only shown if NOT forced) --}}
            @unless ($forceChange)
                <div class="form-group">
                    <label class="form-label" for="current_password">
                        Current Password <span class="required">*</span>
                    </label>
                    <div class="input-icon-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               class="form-input {{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                               placeholder="Enter your current password"
                               required>
                    </div>
                    @error('current_password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            @endunless

            {{-- New Password --}}
            <div class="form-group">
                <label class="form-label" for="password">
                    New Password <span class="required">*</span>
                </label>
                <div class="input-icon-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        <circle cx="12" cy="16" r="1"/>
                    </svg>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                           placeholder="Enter new password"
                           required>
                </div>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Confirm New Password --}}
            <div class="form-group">
                <label class="form-label" for="password_confirmation">
                    Confirm New Password <span class="required">*</span>
                </label>
                <div class="input-icon-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="form-input"
                           placeholder="Re-enter new password"
                           required>
                </div>
            </div>

            {{-- Password Requirements --}}
            <div class="password-rules">
                <p class="rules-title">Password Requirements:</p>
                <ul class="rules-list">
                    <li>Minimum 8 characters</li>
                    <li>At least 1 uppercase letter (A–Z)</li>
                    <li>At least 1 number (0–9)</li>
                    <li>At least 1 special character (!@#$…)</li>
                </ul>
            </div>

            {{-- Submit --}}
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Update Password
                </button>

                @unless ($forceChange)
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                @endunless
            </div>
        </form>
    </div>

@endsection
