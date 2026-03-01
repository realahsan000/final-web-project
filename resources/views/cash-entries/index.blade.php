@extends('layouts.app')

@section('title', 'Cash Entries')
@section('breadcrumb', 'Home / Financial / Cash Entries')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
    <div>
        <h2>Cash Ledger (In/Out)</h2>
        <p>Record opening balances, expenses, and miscellaneous income.</p>
    </div>
    <a href="{{ route('cash-entries.create') }}" class="btn btn-primary">
        + Add Cash Entry
    </a>
</div>

{{-- Alerts --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h3>Recent Transactions</h3>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Reason / Notes</th>
                        <th>Entered By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($entries as $entry)
                        <tr>
                            <td>{{ $entry->entry_date->format('d M Y, h:i A') }}</td>
                            <td>
                                @if($entry->type === 'in')
                                    <span style="color:var(--success-color);font-weight:600;display:flex;align-items:center;gap:4px">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                                        IN
                                    </span>
                                @else
                                    <span style="color:var(--danger-color);font-weight:600;display:flex;align-items:center;gap:4px">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 17 13.5 8.5 8.5 13.5 2 7"/><polyline points="16 17 22 17 22 11"/></svg>
                                        OUT
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span style="background:#f1f5f9;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:500;color:#475569">
                                    {{ ucwords(str_replace('_', ' ', $entry->category)) }}
                                </span>
                            </td>
                            <td style="font-weight:bold;color:{{ $entry->type === 'in' ? 'var(--success-color)' : 'var(--danger-color)' }}">
                                {{ $entry->type === 'in' ? '+' : '-' }} Rs. {{ number_format($entry->amount, 2) }}
                            </td>
                            <td style="color:#64748b">{{ $entry->reason ?? '—' }}</td>
                            <td>{{ $entry->user->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:40px;color:var(--gray-400)">
                                No cash entries found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($entries->hasPages())
    <div class="pagination-wrapper">
        {{ $entries->links() }}
    </div>
@endif
@endsection
