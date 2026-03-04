@extends('layouts.app')

@section('title', 'Edit Doctor')
@section('breadcrumb', 'Home / Doctors / Edit')

@section('content')
    <div class="page-header">
        <h2>Edit Doctor</h2>
        <p>Update the doctor's details and commission settings.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            Please fix the errors below and try again.
        </div>
    @endif

    <form method="POST" action="{{ route('doctors.update', $doctor) }}" class="user-form">
        @csrf
        @method('PUT')

        <div class="card" style="margin-bottom:1.5rem">
            <div class="card-header"><h3>Doctor Information</h3></div>
            <div class="card-body">
                <div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                    {{-- Doctor Name --}}
                    <div class="form-group">
                        <label class="form-label">Doctor Name <span class="required">*</span></label>
                        <input type="text" name="doctor_name" class="form-input @error('doctor_name') is-invalid @enderror"
                               placeholder="Enter doctor full name" value="{{ old('doctor_name', $doctor->doctor_name) }}" required>
                        @error('doctor_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="form-group">
                        <label class="form-label">Phone <span class="optional">(optional)</span></label>
                        <input type="text" name="phone" class="form-input @error('phone') is-invalid @enderror"
                               placeholder="e.g. 0300-1234567" value="{{ old('phone', $doctor->phone) }}">
                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Commission Type --}}
                    <div class="form-group">
                        <label class="form-label">Commission Type <span class="required">*</span></label>
                        <select name="commission_type" id="commissionType" class="form-input form-select @error('commission_type') is-invalid @enderror" required>
                            <option value="percentage" {{ old('commission_type', $doctor->commission_type) === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                            <option value="fixed" {{ old('commission_type', $doctor->commission_type) === 'fixed' ? 'selected' : '' }}>Fixed Amount (₨)</option>
                        </select>
                        @error('commission_type')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Commission Value --}}
                    <div class="form-group">
                        <label class="form-label" id="commissionValueLabel">Commission Value <span class="required">*</span></label>
                        <input type="number" name="commission_value" id="commissionValue"
                               class="form-input @error('commission_value') is-invalid @enderror"
                               placeholder="e.g. 10" value="{{ old('commission_value', $doctor->commission_value) }}" min="0" step="0.01" required>
                        @error('commission_value')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small id="commissionHint" style="color:var(--text-secondary);margin-top:4px;display:block">
                            Enter a value between 0 and 100 for percentage.
                        </small>
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="status" class="form-input form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $doctor->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $doctor->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions" style="display:flex;gap:1rem;flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                </svg>
                Update Doctor
            </button>
            <a href="{{ route('doctors.index') }}" class="btn btn-outline" style="background:#e5e7eb;color:#374151;border:none;">Cancel</a>
        </div>
    </form>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('commissionType');
    const valueInput = document.getElementById('commissionValue');
    const hint = document.getElementById('commissionHint');

    function updateHint() {
        if (typeSelect.value === 'percentage') {
            valueInput.setAttribute('max', '100');
            hint.textContent = 'Enter a value between 0 and 100 for percentage.';
        } else {
            valueInput.removeAttribute('max');
            hint.textContent = 'Enter the fixed commission amount in ₨.';
        }
    }

    typeSelect.addEventListener('change', updateHint);
    updateHint();
});
</script>
@endsection
