@extends('layouts.app')

@section('title', 'Expense Entries')
@section('breadcrumb', 'Expenses / Expense Ledger')

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <h2>Laboratory Expense Ledger</h2>
        <p>Log and review all laboratory operational costs.</p>
    </div>
    <a href="{{ route('expenses.create') }}" class="btn btn-primary">+ Log Expense</a>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:24px; padding:16px;">
    <form method="GET" action="{{ route('expenses.index') }}" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:16px; align-items:end;">
        <div class="form-group">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        </div>
        <div class="form-group">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">Any Status</option>
                <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>
        <div class="form-group" style="display:flex; gap:8px;">
            <button type="submit" class="btn btn-outline" style="flex:1;">Filter</button>
            <a href="{{ route('expenses.index') }}" class="btn btn-icon" title="Reset Data" style="display:flex; align-items:center; justify-content:center; padding:0 12px;">↺</a>
        </div>
    </form>
</div>

<!-- Main Data -->
<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Title / Desc</th>
                        <th>Category</th>
                        <th>Payment</th>
                        <th>Logged By</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th style="text-align:right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $exp)
                        <tr>
                            <td style="color:var(--gray-600); font-size:13px;">{{ $exp->expense_date->format('d M y, h:i A') }}</td>
                            <td>
                                <strong>{{ $exp->title }}</strong><br>
                                <span style="font-size:12px; color:var(--gray-500);">{{ \Illuminate\Support\Str::limit($exp->description, 30) }}</span>
                            </td>
                            <td>{{ $exp->category?->name ?? 'Unknown' }}</td>
                            <td>{{ $exp->payment_method }}</td>
                            <td>{{ $exp->creator?->name ?? 'System' }}</td>
                            <td style="font-weight:bold;">₨ {{ number_format($exp->amount, 2) }}</td>
                            <td>
                                @if($exp->status === 'Approved')
                                    <span class="badge" style="background:#dcfce7; color:#166534; padding:4px 8px; border-radius:4px; font-size:12px;">Approved</span>
                                @elseif($exp->status === 'Pending')
                                    <span class="badge" style="background:#fef9c3; color:#854d0e; padding:4px 8px; border-radius:4px; font-size:12px;">Pending</span>
                                @else
                                    <span class="badge" style="background:#fee2e2; color:#991b1b; padding:4px 8px; border-radius:4px; font-size:12px;">Rejected</span>
                                @endif
                            </td>
                            <td style="text-align:right">
                                <a href="{{ route('expenses.show', $exp) }}" class="btn btn-outline" style="padding:6px 12px; font-size:12px;">Review</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center;">No expense records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="margin-top:16px;">
    {{ $expenses->links() }}
</div>
@endsection
