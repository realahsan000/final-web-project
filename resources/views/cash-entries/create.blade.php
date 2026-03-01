@extends('layouts.app')

@section('title', 'Add Cash Entry')
@section('breadcrumb', 'Home / Financial / Cash Entries / Add')

@section('content')
<div class="page-header">
    <h2>Record Cash Transaction</h2>
    <p>Manually adjust the cash drawer logic.</p>
</div>

<div class="card" style="max-width:600px">
    <div class="card-body">
        <form action="{{ route('cash-entries.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="type">Transaction Type <span style="color:red">*</span></label>
                <select name="type" id="type" class="form-input form-select" required onchange="updateCategories()">
                    <option value="in">Cash IN (Receiving money)</option>
                    <option value="out">Cash OUT (Giving/Spending money)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="category">Category <span style="color:red">*</span></label>
                <select name="category" id="category" class="form-input form-select" required>
                    <!-- Options populated via JS depending on Type -->
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="amount">Amount (Rs.) <span style="color:red">*</span></label>
                <input type="number" name="amount" id="amount" class="form-input" min="0.01" step="0.01" value="{{ old('amount') }}" required>
                @error('amount')
                    <span style="color:var(--danger-color);font-size:13px;margin-top:4px">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="reason">Reason / Notes (Optional)</label>
                <textarea name="reason" id="reason" class="form-input" rows="3" placeholder="e.g., Office supplies, internet bill...">{{ old('reason') }}</textarea>
                @error('reason')
                    <span style="color:var(--danger-color);font-size:13px;margin-top:4px">{{ $message }}</span>
                @enderror
            </div>

            <div style="display:flex;gap:12px;margin-top:24px">
                <a href="{{ route('cash-entries.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Entry</button>
            </div>
        </form>
    </div>
</div>

<script>
    const categories = {
        'in': [
            {value: 'opening_balance', text: 'Opening Balance (Start of Day)'},
            {value: 'misc_income', text: 'Miscellaneous Income'},
            {value: 'correction', text: 'Correction / Adjustment (Add)'}
        ],
        'out': [
            {value: 'closing_balance', text: 'Closing / Handover to Bank'},
            {value: 'expense', text: 'Daily Expense / Bills'},
            {value: 'refund', text: 'Refund to Patient'},
            {value: 'correction', text: 'Correction / Adjustment (Subtract)'}
        ]
    };

    function updateCategories() {
        const typeSelect = document.getElementById('type');
        const categorySelect = document.getElementById('category');
        const selectedType = typeSelect.value;
        const oldCategory = "{{ old('category') }}"; // Retain on validation fail

        categorySelect.innerHTML = '';
        categories[selectedType].forEach(cat => {
            const option = document.createElement('option');
            option.value = cat.value;
            option.textContent = cat.text;
            if(cat.value === oldCategory) option.selected = true;
            categorySelect.appendChild(option);
        });
    }

    // Run on load
    updateCategories();
</script>
@endsection
