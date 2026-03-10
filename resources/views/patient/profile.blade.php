@extends('layouts.patient')

@section('title', 'My Profile')
@section('breadcrumb', 'Patient Portal › Profile')

@section('content')
    <div class="page-header">
        <h2>Profile Settings</h2>
        <p>Update your contact information and password.</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
        {{-- Patient Info Card (Read-Only) --}}
        <div class="card">
            <div class="card-header">
                <h3>Patient Information</h3>
                <span class="status completed" style="font-size:11px;">Verified</span>
            </div>
            <div class="card-body">
                <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
                    <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg, var(--primary-500), var(--primary-700));color:#fff;font-size:24px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        {{ strtoupper(substr($patient->name, 0, 1)) }}
                    </div>
                    <div>
                        <div style="font-size:18px;font-weight:700;color:var(--gray-900);">{{ $patient->name }}</div>
                        <div style="font-size:13px;color:var(--gray-500);">MR# {{ $patient->mr_number }}</div>
                    </div>
                </div>

                <div style="display:grid;gap:14px;">
                    <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-100);">
                        <span style="font-size:13px;font-weight:500;color:var(--gray-500);">Gender</span>
                        <span style="font-size:13px;font-weight:600;color:var(--gray-800);">{{ $patient->gender }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-100);">
                        <span style="font-size:13px;font-weight:500;color:var(--gray-500);">Age</span>
                        <span style="font-size:13px;font-weight:600;color:var(--gray-800);">{{ $patient->age }} years</span>
                    </div>
                    @if($patient->blood_group)
                    <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-100);">
                        <span style="font-size:13px;font-weight:500;color:var(--gray-500);">Blood Group</span>
                        <span style="font-size:13px;font-weight:600;color:var(--gray-800);">{{ $patient->blood_group }}</span>
                    </div>
                    @endif
                    @if($patient->cnic)
                    <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-100);">
                        <span style="font-size:13px;font-weight:500;color:var(--gray-500);">CNIC</span>
                        <span style="font-size:13px;font-weight:600;color:var(--gray-800);">{{ $patient->cnic }}</span>
                    </div>
                    @endif
                    @if($patient->registration_date)
                    <div style="display:flex;justify-content:space-between;padding:10px 0;">
                        <span style="font-size:13px;font-weight:500;color:var(--gray-500);">Registered</span>
                        <span style="font-size:13px;font-weight:600;color:var(--gray-800);">{{ $patient->registration_date->format('M d, Y') }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Editable Profile Form --}}
        <div class="card">
            <div class="card-header">
                <h3>Update Contact Info</h3>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div style="margin-bottom:16px;padding:12px 16px;background:#fee2e2;color:#991b1b;border-radius:8px;font-size:13px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('patient.profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom:18px;">
                        <label style="display:block;font-size:13px;font-weight:500;color:var(--gray-700);margin-bottom:6px;">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}" class="form-input" style="width:100%;padding:10px 14px;border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:13px;outline:none;" required>
                    </div>

                    <div style="margin-bottom:18px;">
                        <label style="display:block;font-size:13px;font-weight:500;color:var(--gray-700);margin-bottom:6px;">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $patient->email) }}" class="form-input" style="width:100%;padding:10px 14px;border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:13px;outline:none;" required>
                    </div>

                    <div style="margin-bottom:24px;">
                        <label style="display:block;font-size:13px;font-weight:500;color:var(--gray-700);margin-bottom:6px;">Address</label>
                        <textarea name="address" rows="3" class="form-input" style="width:100%;padding:10px 14px;border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:13px;outline:none;resize:vertical;">{{ old('address', $patient->address) }}</textarea>
                    </div>

                    {{-- Password Update Section --}}
                    <div style="border-top:1px solid var(--gray-100);padding-top:20px;margin-top:8px;">
                        <h4 style="font-size:14px;font-weight:600;color:var(--gray-800);margin-bottom:14px;">Change Password</h4>
                        <p style="font-size:12px;color:var(--gray-400);margin-bottom:14px;">Leave blank if you don't want to change your password.</p>

                        <div style="margin-bottom:14px;">
                            <label style="display:block;font-size:13px;font-weight:500;color:var(--gray-700);margin-bottom:6px;">Current Password</label>
                            <input type="password" name="current_password" class="form-input" style="width:100%;padding:10px 14px;border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:13px;outline:none;" placeholder="Enter current password">
                        </div>

                        <div style="margin-bottom:14px;">
                            <label style="display:block;font-size:13px;font-weight:500;color:var(--gray-700);margin-bottom:6px;">New Password</label>
                            <input type="password" name="new_password" class="form-input" style="width:100%;padding:10px 14px;border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:13px;outline:none;" placeholder="Minimum 8 characters">
                        </div>

                        <div style="margin-bottom:20px;">
                            <label style="display:block;font-size:13px;font-weight:500;color:var(--gray-700);margin-bottom:6px;">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" class="form-input" style="width:100%;padding:10px 14px;border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:13px;outline:none;" placeholder="Re-enter new password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
