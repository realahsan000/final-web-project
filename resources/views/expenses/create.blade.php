@extends('layouts.app')

@section('title', 'Log New Expense')
@section('breadcrumb', 'Expenses / Log Expense')

@section('content')
<div class="page-header" style="margin-bottom:24px;">
    <h2>Log Laboratory Expense</h2>
    <p>Fill out the details of the operational cost. Values above Rs 5,000 will be routed to Administration for approval.</p>
</div>

<form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="grid-2" style="align-items:start;">
        <div class="card">
            <div class="card-header">
                <h3>Primary Details</h3>
            </div>
            <div class="card-body">
                <div class="form-group" style="margin-bottom:16px;">
                    <label>Expense Title *</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required placeholder="e.g. June Internet Bill">
                    @error('title') <span class="text-danger" style="color:var(--danger); font-size:12px;">{{ $message }}</span> @enderror
                </div>

                <div class="grid-2" style="margin-bottom:16px;">
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="expense_category_id" class="form-control" required>
                            <option value="">Select Category...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('expense_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Total Amount (₨) *</label>
                        <input type="number" name="amount" min="1" step="0.01" class="form-control" value="{{ old('amount') }}" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:16px;">
                    <label>Description (Optional)</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Provide any additional context or breakdown of the bill...">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Payment & Audit Reference</h3>
            </div>
            <div class="card-body">
                <div class="grid-2" style="margin-bottom:16px;">
                    <div class="form-group">
                        <label>Date of Expense *</label>
                        <input type="date" name="expense_date" class="form-control" value="{{ old('expense_date') ?? \Carbon\Carbon::today()->toDateString() }}" max="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                    </div>
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash from Drawer</option>
                            <option value="Bank" {{ old('payment_method') == 'Bank' ? 'selected' : '' }}>Bank Transfer / Check</option>
                            <option value="Online" {{ old('payment_method') == 'Online' ? 'selected' : '' }}>Online Card</option>
                        </select>
                    </div>
                </div>

                <div class="grid-2" style="margin-bottom:16px;">
                    <div class="form-group">
                        <label>Vendor / Payee Name</label>
                        <input type="text" name="vendor" class="form-control" value="{{ old('vendor') }}" placeholder="e.g. PTCL / WAPDA">
                    </div>
                    <div class="form-group">
                        <label>Reference # / Receipt ID</label>
                        <input type="text" name="reference_number" class="form-control" value="{{ old('reference_number') }}">
                    </div>
                </div>

                <hr style="margin:24px 0; border:none; border-top:1px solid #eee;">

                <div class="form-group">
                    <label>Attach Proof (Receipt / Bill PDF or Image) - <i>Optional</i></label>
                    <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf" style="padding:10px;">
                    <small style="color:var(--gray-500); display:block; margin-top:4px;">Max file size: 5MB</small>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:24px; display:flex; gap:16px;">
        <button type="submit" class="btn btn-primary" style="padding:12px 24px; font-size:16px;">✓ Finalize & Log Expense</button>
        <a href="{{ route('expenses.index') }}" class="btn btn-outline" style="padding:12px 24px;">Cancel</a>
    </div>
</form>
@endsection
