@extends('layouts.app')

@section('title', 'Edit Test')
@section('breadcrumb', 'Home / Test Management / Tests / Edit')

@section('content')
    <div class="page-header">
        <h2>Edit Test</h2>
        <p>Update the test details below.</p>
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
            <form method="POST" action="{{ route('test-management.tests.update', $test) }}" class="user-form">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Test Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               placeholder="e.g. Complete Blood Count" value="{{ old('name', $test->name) }}" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Short Name <span class="optional">(optional)</span></label>
                        <input type="text" name="short_name" class="form-input @error('short_name') is-invalid @enderror"
                               placeholder="e.g. CBC" value="{{ old('short_name', $test->short_name) }}">
                        @error('short_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category <span class="required">*</span></label>
                        <select name="category_id" class="form-input form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $test->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Price (Rs) <span class="required">*</span></label>
                        <input type="number" name="price" class="form-input @error('price') is-invalid @enderror"
                               placeholder="e.g. 500" value="{{ old('price', $test->price) }}" min="0" step="0.01" required>
                        @error('price')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Unit <span class="optional">(optional)</span></label>
                        <input type="text" name="unit" class="form-input @error('unit') is-invalid @enderror"
                               placeholder="e.g. mg/dL, g/dL, mmol/L" value="{{ old('unit', $test->unit) }}">
                        @error('unit')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Test Frequency <span class="optional">(optional)</span></label>
                        <select name="test_frequency" class="form-input form-select @error('test_frequency') is-invalid @enderror">
                            <option value="">Select Frequency</option>
                            <option value="Everyday" {{ old('test_frequency', $test->test_frequency) == 'Everyday' ? 'selected' : '' }}>Everyday</option>
                            <option value="Twice a Week" {{ old('test_frequency', $test->test_frequency) == 'Twice a Week' ? 'selected' : '' }}>Twice a Week</option>
                            <option value="Weekly" {{ old('test_frequency', $test->test_frequency) == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                            <option value="Monthly" {{ old('test_frequency', $test->test_frequency) == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                        </select>
                        @error('test_frequency')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Report Turnaround <span class="optional">(optional)</span></label>
                        <select name="report_turnaround" class="form-input form-select @error('report_turnaround') is-invalid @enderror">
                            <option value="">Select Turnaround</option>
                            <option value="Same Day" {{ old('report_turnaround', $test->report_turnaround) == 'Same Day' ? 'selected' : '' }}>Same Day</option>
                            <option value="Next Day" {{ old('report_turnaround', $test->report_turnaround) == 'Next Day' ? 'selected' : '' }}>Next Day</option>
                            <option value="After 4 Days" {{ old('report_turnaround', $test->report_turnaround) == 'After 4 Days' ? 'selected' : '' }}>After 4 Days</option>
                            <option value="After 10 Days" {{ old('report_turnaround', $test->report_turnaround) == 'After 10 Days' ? 'selected' : '' }}>After 10 Days</option>
                        </select>
                        @error('report_turnaround')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-input form-select">
                            <option value="1" {{ old('is_active', $test->is_active) ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ ! old('is_active', $test->is_active) ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Update Test
                    </button>
                    <a href="{{ route('test-management.tests.show', $test) }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
