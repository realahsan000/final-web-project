@extends('layouts.app')

@section('title', 'Invoices & Billing')
@section('breadcrumb', 'Home / Billing')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Billing & Invoices</h2>
            <p>Manage patient invoices and payments</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Create Invoice
        </a>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>Recent Invoices</h3>
            <span style="font-size:13px;color:var(--gray-500)">{{ $invoices->total() }} total</span>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $invoice)
                            <tr>
                                <td style="font-weight:600">{{ $invoice->invoice_number }}</td>
                                <td>{{ $invoice->patient?->name }}</td>
                                <td>{{ $invoice->created_at?->format('d M Y') }}</td>
                                <td>Rs. {{ number_format($invoice->total_amount, 2) }}</td>
                                <td style="color:var(--gray-600)">Rs. {{ number_format($invoice->paid_amount, 2) }}</td>
                                <td style="font-weight:bold; color: {{ ($invoice->total_amount - $invoice->paid_amount) > 0 ? 'var(--danger-color)' : 'var(--success-color)' }}">
                                    Rs. {{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}
                                </td>
                                <td>
                                    @if ($invoice->status === 'Paid')
                                        <span class="status completed">Paid</span>
                                    @elseif ($invoice->status === 'Partial')
                                        <span class="status" style="background:var(--warning-light, #fef3c7);color:var(--warning-dark, #b45309);">Partial</span>
                                    @else
                                        <span class="status pending">Unpaid</span>
                                    @endif
                                </td>
                                <td>{{ $invoice->creator?->name ?? '—' }}</td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('invoices.show', $invoice) }}" class="action-btn edit" title="View Invoice">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align:center;padding:40px;color:var(--gray-400)">
                                    No invoices generated yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($invoices->hasPages())
        <div class="pagination-wrapper">
            {{ $invoices->links() }}
        </div>
    @endif
@endsection
