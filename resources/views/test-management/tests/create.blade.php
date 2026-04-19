@extends('layouts.app')

@section('title', 'Add Test')
@section('breadcrumb', 'Home / Test Management / Tests / Add')

@section('content')
    <div class="page-header">
        <h2>Add New Test</h2>
        <p>Create a new laboratory test with pricing and configuration.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            Please fix the errors below and try again.
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>Test Information</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('test-management.tests.store') }}" class="user-form">
                @csrf

                <div class="form-grid">
                    {{-- Test Name --}}
                    <div class="form-group">
                        <label class="form-label">Test Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               placeholder="e.g. Complete Blood Count" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Short Name --}}
                    <div class="form-group">
                        <label class="form-label">Short Name <span class="optional">(optional)</span></label>
                        <input type="text" name="short_name" class="form-input @error('short_name') is-invalid @enderror"
                               placeholder="e.g. CBC" value="{{ old('short_name') }}">
                        @error('short_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="form-group">
                        <label class="form-label">Category <span class="required">*</span></label>
                        <select name="category_id" class="form-input form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="form-group">
                        <label class="form-label">Price (Rs) <span class="required">*</span></label>
                        <input type="number" name="price" class="form-input @error('price') is-invalid @enderror"
                               placeholder="e.g. 500" value="{{ old('price') }}" min="0" step="0.01" required>
                        @error('price')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Unit --}}
                    <div class="form-group">
                        <label class="form-label">Unit <span class="optional">(optional)</span></label>
                        <input type="text" name="unit" class="form-input @error('unit') is-invalid @enderror"
                               placeholder="e.g. mg/dL, g/dL, mmol/L" value="{{ old('unit') }}">
                        @error('unit')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Test Frequency --}}
                    <div class="form-group">
                        <label class="form-label">Test Frequency <span class="optional">(optional)</span></label>
                        <select name="test_frequency" class="form-input form-select @error('test_frequency') is-invalid @enderror">
                            <option value="">Select Frequency</option>
                            <option value="Everyday" {{ old('test_frequency') == 'Everyday' ? 'selected' : '' }}>Everyday</option>
                            <option value="Twice a Week" {{ old('test_frequency') == 'Twice a Week' ? 'selected' : '' }}>Twice a Week</option>
                            <option value="Weekly" {{ old('test_frequency') == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="Monthly" {{ old('test_frequency') == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                        </select>
                        @error('test_frequency')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Report Turnaround --}}
                    <div class="form-group">
                        <label class="form-label">Report Turnaround <span class="optional">(optional)</span></label>
                        <select name="report_turnaround" class="form-input form-select @error('report_turnaround') is-invalid @enderror">
                            <option value="">Select Turnaround</option>
                            <option value="Same Day" {{ old('report_turnaround') == 'Same Day' ? 'selected' : '' }}>Same Day</option>
                            <option value="Next Day" {{ old('report_turnaround') == 'Next Day' ? 'selected' : '' }}>Next Day</option>
                            <option value="After 4 Days" {{ old('report_turnaround') == 'After 4 Days' ? 'selected' : '' }}>After 4 Days</option>
                            <option value="After 10 Days" {{ old('report_turnaround') == 'After 10 Days' ? 'selected' : '' }}>After 10 Days</option>
                        </select>
                        @error('report_turnaround')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Active Status --}}
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-input form-select">
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    {{-- Report Format --}}
                    <div class="form-group">
                        <label class="form-label">Report Format</label>
                        <select name="report_format" id="report_format" class="form-input form-select @error('report_format') is-invalid @enderror">
                            <option value="standard" {{ old('report_format') == 'standard' ? 'selected' : '' }}>Standard Table</option>
                            <option value="graphical_trend" {{ old('report_format') == 'graphical_trend' ? 'selected' : '' }}>Graphical Trend (e.g. ESR)</option>
                            <option value="glucose_bar" {{ old('report_format') == 'glucose_bar' ? 'selected' : '' }}>Glucose Bar Chart (e.g. Sugar)</option>
                        </select>
                        @error('report_format')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Report Description (for glucose_bar format) --}}
                    <div class="form-group" id="report_description_group" style="display: none;">
                        <label class="form-label">Report Description <span class="optional">(optional)</span></label>
                        <textarea name="report_description" class="form-input @error('report_description') is-invalid @enderror"
                                  rows="4" placeholder="e.g. A blood sample requires fasting of 12 hours...">{{ old('report_description') }}</textarea>
                        @error('report_description')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Report Reference (for glucose_bar format) --}}
                    <div class="form-group" id="report_reference_group" style="display: none;">
                        <label class="form-label">Report Reference <span class="optional">(optional)</span></label>
                        <input type="text" name="report_reference" class="form-input @error('report_reference') is-invalid @enderror"
                               placeholder="e.g. American Diabetes Association (ADA). Standards of medical care in diabetes - 2017" value="{{ old('report_reference') }}">
                        @error('report_reference')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Create Test
                    </button>
                    <a href="{{ route('test-management.tests.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formatSelect = document.getElementById('report_format');
        const descGroup = document.getElementById('report_description_group');
        const refGroup = document.getElementById('report_reference_group');

        function toggleGlucoseFields() {
            const show = formatSelect.value === 'glucose_bar';
            descGroup.style.display = show ? '' : 'none';
            refGroup.style.display = show ? '' : 'none';
        }

        formatSelect.addEventListener('change', toggleGlucoseFields);
        toggleGlucoseFields(); // Run on page load
    });
</script>
@endsection
