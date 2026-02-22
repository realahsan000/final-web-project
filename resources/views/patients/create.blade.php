@extends('layouts.app')

@section('title', 'Register Patient')
@section('breadcrumb', 'Home / Patients / Register')

@section('content')
    <div class="page-header">
        <h2>Register New Patient</h2>
        <p>Fill in the patient details below. MR Number will be generated automatically.</p>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            Please fix the errors below and try again.
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>Patient Information</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('patients.store') }}" class="user-form">
                @csrf

                <div class="form-grid">
                    {{-- Patient Name --}}
                    <div class="form-group">
                        <label class="form-label">Patient Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               placeholder="Enter patient full name" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Age --}}
                    <div class="form-group">
                        <label class="form-label">Age <span class="required">*</span></label>
                        <input type="number" name="age" class="form-input @error('age') is-invalid @enderror"
                               placeholder="e.g. 34" value="{{ old('age') }}" min="0" max="150" required>
                        @error('age')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Gender --}}
                    <div class="form-group">
                        <label class="form-label">Gender <span class="required">*</span></label>
                        <select name="gender" class="form-input form-select @error('gender') is-invalid @enderror" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="text" name="phone" class="form-input @error('phone') is-invalid @enderror"
                               placeholder="e.g. 0300-1234567" value="{{ old('phone') }}" required>
                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Referring Doctor --}}
                    <div class="form-group">
                        <label class="form-label">Referring Doctor <span class="required">*</span></label>
                        <input type="text" name="referring_doctor" class="form-input @error('referring_doctor') is-invalid @enderror"
                               placeholder="Enter doctor name" value="{{ old('referring_doctor') }}" required>
                        @error('referring_doctor')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div class="form-group">
                        <label class="form-label">Address <span class="optional">(optional)</span></label>
                        <input type="text" name="address" class="form-input @error('address') is-invalid @enderror"
                               placeholder="Enter address" value="{{ old('address') }}">
                        @error('address')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            <line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
                        </svg>
                        Register Patient
                    </button>
                    <a href="{{ route('patients.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
