@extends('layouts.app')

@section('title', 'Edit Package')
@section('breadcrumb', 'Home / Test Management / Packages / Edit')

@section('content')
    <div class="page-header">
        <h2>Edit Package</h2>
        <p>Update the package details and included tests.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            Please fix the errors below and try again.
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>Package Information</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('test-management.packages.update', $package) }}" class="user-form" style="max-width:100%">
                @csrf
                @method('PUT')

                <div class="form-grid" style="margin-bottom:24px">
                    <div class="form-group">
                        <label class="form-label">Package Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               placeholder="e.g. Complete Health Package" value="{{ old('name', $package->name) }}" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-input form-select">
                            <option value="1" {{ old('is_active', $package->is_active) ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ ! old('is_active', $package->is_active) ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                @php
                    $selectedTestIds = old('tests', $package->tests->pluck('id')->toArray());
                @endphp

                {{-- Test Selection --}}
                <div class="form-group" style="margin-bottom:24px">
                    <label class="form-label">Select Tests <span class="required">*</span></label>
                    <p style="font-size:12px;color:var(--gray-500);margin-bottom:12px">Select the tests to include in this package.</p>

                    @error('tests')
                        <div class="alert alert-danger" style="margin-bottom:12px">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="test-picker">
                        @foreach ($tests as $test)
                            <label class="test-pick-item">
                                <input type="checkbox" name="tests[]" value="{{ $test->id }}"
                                       data-price="{{ $test->price }}"
                                       class="test-checkbox"
                                       {{ in_array($test->id, $selectedTestIds) ? 'checked' : '' }}>
                                <div class="test-pick-info">
                                    <span class="test-pick-name">{{ $test->name }}</span>
                                    <span class="test-pick-price">Rs {{ number_format($test->price, 2) }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Price Section --}}
                <div class="form-grid" style="margin-bottom:0">
                    <div class="form-group">
                        <label class="form-label">Calculated Price (Rs)</label>
                        <input type="text" id="calculated-price" class="form-input" value="0.00" disabled style="background:var(--gray-50)">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Final Price (Rs) <span class="required">*</span></label>
                        <input type="number" name="total_price" id="total-price" class="form-input @error('total_price') is-invalid @enderror"
                               placeholder="Enter discounted price" value="{{ old('total_price', $package->total_price) }}" min="0" step="0.01" required>
                        @error('total_price')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <span style="font-size:11px;color:var(--gray-400);margin-top:4px">You can override the calculated price to apply a discount.</span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Update Package
                    </button>
                    <a href="{{ route('test-management.packages.show', $package) }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.test-checkbox');
        const calculatedEl = document.getElementById('calculated-price');

        function recalculate() {
            let sum = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) sum += parseFloat(cb.dataset.price) || 0;
            });
            calculatedEl.value = sum.toFixed(2);
        }

        checkboxes.forEach(cb => cb.addEventListener('change', recalculate));
        recalculate();
    });
</script>
@endsection
