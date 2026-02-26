@extends('layouts.app')

@section('title', 'Create Package')
@section('breadcrumb', 'Home / Test Management / Packages / Create')

@section('content')
    <div class="page-header">
        <h2>Create New Package</h2>
        <p>Bundle multiple tests together with a discounted price.</p>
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
            <form method="POST" action="{{ route('test-management.packages.store') }}" class="user-form" style="max-width:100%">
                @csrf

                <div class="form-grid" style="margin-bottom:24px">
                    <div class="form-group">
                        <label class="form-label">Package Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               placeholder="e.g. Complete Health Package" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-input form-select">
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:24px">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-input @error('description') is-invalid @enderror"
                              placeholder="Describe this package (optional)" rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Test Selection --}}
                <div class="form-group" style="margin-bottom:24px">
                    <label class="form-label">Select Tests <span class="required">*</span></label>
                    <p style="font-size:12px;color:var(--gray-500);margin-bottom:12px">Select the tests to include in this package. Total price will update automatically.</p>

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
                                       {{ in_array($test->id, old('tests', [])) ? 'checked' : '' }}>
                                <div class="test-pick-info">
                                    <span class="test-pick-name">{{ $test->name }}</span>
                                    <span class="test-pick-price">Rs {{ number_format($test->price, 2) }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Discount Section --}}
                <div class="form-grid" style="margin-bottom:24px">
                    <div class="form-group">
                        <label class="form-label">Discount Type</label>
                        <select name="discount_type" id="discount-type" class="form-input form-select">
                            <option value="">None (Manual Override)</option>
                            <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                            <option value="percentage" {{ old('discount_type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Discount Value</label>
                        <input type="number" name="discount_value" id="discount-value" class="form-input @error('discount_value') is-invalid @enderror"
                               placeholder="e.g. 500 or 10" value="{{ old('discount_value') }}" min="0" step="0.01">
                        @error('discount_value')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Price Section --}}
                <div class="form-grid" style="margin-bottom:0">
                    <div class="form-group">
                        <label class="form-label">Calculated Base Price (Rs)</label>
                        <input type="text" id="calculated-price" class="form-input" value="0.00" disabled style="background:var(--gray-50)">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Final Price (Rs) <span class="required">*</span></label>
                        <input type="number" name="total_price" id="total-price" class="form-input @error('total_price') is-invalid @enderror"
                               placeholder="Enter discounted price" value="{{ old('total_price', '0') }}" min="0" step="0.01" required>
                        @error('total_price')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <span style="font-size:11px;color:var(--gray-400);margin-top:4px">You can override the calculated price to apply a manual discount.</span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Create Package
                    </button>
                    <a href="{{ route('test-management.packages.index') }}" class="btn btn-outline">Cancel</a>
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
        const totalEl = document.getElementById('total-price');
        const typeEl = document.getElementById('discount-type');
        const valueEl = document.getElementById('discount-value');

        function recalculate() {
            let sum = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) sum += parseFloat(cb.dataset.price) || 0;
            });

            calculatedEl.value = sum.toFixed(2);

            let discountType = typeEl.value;
            let discountValue = parseFloat(valueEl.value) || 0;
            let finalPrice = sum;

            if (discountType === 'fixed') {
                finalPrice = Math.max(0, sum - discountValue);
            } else if (discountType === 'percentage') {
                finalPrice = Math.max(0, sum - (sum * (discountValue / 100)));
            }

            // Only update total price if it was 0 or matches previous sum to preserve manual override if intended
            // But usually, when changing checkboxes or discount type, the user expects it to update.
            totalEl.value = finalPrice.toFixed(2);
        }

        checkboxes.forEach(cb => cb.addEventListener('change', recalculate));
        typeEl.addEventListener('change', recalculate);
        valueEl.addEventListener('input', recalculate);

        recalculate();
    });
</script>
@endsection
