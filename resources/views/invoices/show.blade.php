@extends('layouts.app')

@section('title', 'Invoice Preview')
@section('breadcrumb', 'Home / Billing / Invoice #' . $invoice->invoice_number)

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
    <div>
        <h2>Invoice {{ $invoice->invoice_number }}</h2>
        <p>Issued on: {{ $invoice->created_at?->format('d M Y, h:i A') }}</p>
    </div>
    <div style="display:flex;gap:12px;">
        <button onclick="window.print()" class="btn btn-outline hide-on-print">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print
        </button>
        <a href="{{ route('invoices.index') }}" class="btn btn-outline hide-on-print">Back</a>
    </div>
</div>

{{-- Alerts --}}
@if (session('success'))
    <div class="alert alert-success hide-on-print">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger hide-on-print">
        {{ session('error') }}
    </div>
@endif

<div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap">
    
    {{-- Invoice Paper Details --}}
    <div class="card invoice-paper" style="flex:1;min-width:600px;padding:40px;background:#fff">
        <div style="display:flex;justify-content:space-between;border-bottom:2px solid #e2e8f0;padding-bottom:24px;margin-bottom:24px">
            <div>
                <h1 style="margin:0;color:var(--primary-color)">INVOICE</h1>
                <p style="margin:4px 0 0 0;color:#64748b;font-weight:500">{{ $invoice->invoice_number }}</p>
            </div>
            <div style="text-align:right">
                <h3 style="margin:0">{{ config('app.name', 'Laboratory Management System') }}</h3>
                <p style="margin:4px 0 0 0;color:#64748b">123 Lab Street, Medical City<br>Phone: (123) 456-7890</p>
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;margin-bottom:32px">
            <div>
                <p style="margin:0;color:#64748b;font-size:13px;text-transform:uppercase;font-weight:600">Billed To:</p>
                <p style="margin:8px 0 0 0;font-weight:bold;font-size:16px">{{ $invoice->patient?->name }}</p>
                <p style="margin:4px 0 0 0;color:#475569">MR Number: {{ $invoice->patient?->mr_number }}</p>
                <p style="margin:4px 0 0 0;color:#475569">Phone: {{ $invoice->patient?->phone ?? 'N/A' }}</p>
            </div>
            <div style="text-align:right">
                <div style="margin-bottom:12px">
                    <p style="margin:0;color:#64748b;font-size:13px;text-transform:uppercase;font-weight:600">Status:</p>
                    <div style="margin-top:4px">
                        @if ($invoice->status === 'Paid')
                            <span class="status completed" style="font-size:14px;padding:4px 12px">PAID</span>
                        @elseif ($invoice->status === 'Partial')
                            <span class="status" style="background:#fef3c7;color:#b45309;font-size:14px;padding:4px 12px">PARTIAL</span>
                        @else
                            <span class="status pending" style="font-size:14px;padding:4px 12px">UNPAID</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <table style="width:100%;border-collapse:collapse;margin-bottom:32px">
            <thead>
                <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0;border-top:1px solid #e2e8f0;text-align:left">
                    <th style="padding:12px">Item Description</th>
                    <th style="padding:12px;text-align:right">Qty</th>
                    <th style="padding:12px;text-align:right">Unit Price</th>
                    <th style="padding:12px;text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:12px">
                            <span style="font-weight:500">{{ $item->description }}</span>
                            <br><span style="font-size:12px;color:#64748b">{{ class_basename($item->item_type) }}</span>
                        </td>
                        <td style="padding:12px;text-align:right">{{ $item->quantity }}</td>
                        <td style="padding:12px;text-align:right">Rs. {{ number_format($item->unit_price, 2) }}</td>
                        <td style="padding:12px;text-align:right;font-weight:500">Rs. {{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display:flex;justify-content:flex-end;margin-bottom:32px">
            <div style="width:300px">
                <div style="display:flex;justify-content:space-between;padding:8px 12px">
                    <span style="color:#64748b">Subtotal</span>
                    <span style="font-weight:600">Rs. {{ number_format($invoice->subtotal, 2) }}</span>
                </div>
                @if($invoice->discount_value > 0)
                    <div style="display:flex;justify-content:space-between;padding:8px 12px;color:var(--danger-color)">
                        <span>Discount ({{ $invoice->discount_type === 'percentage' ? $invoice->discount_value . '%' : 'Fixed' }})</span>
                        <span style="font-weight:600">- Rs. {{ number_format($invoice->subtotal - $invoice->total_amount, 2) }}</span>
                    </div>
                @endif
                <div style="display:flex;justify-content:space-between;padding:12px;background:#f8fafc;border-radius:4px;margin-top:8px">
                    <span style="font-weight:bold;font-size:16px">Total Payables</span>
                    <span style="font-weight:bold;font-size:16px;color:var(--primary-color)">Rs. {{ number_format($invoice->total_amount, 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 12px;margin-top:8px">
                    <span style="color:#64748b">Amount Paid</span>
                    <span style="font-weight:600;color:var(--success-color)">Rs. {{ number_format($invoice->paid_amount, 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 12px;border-top:2px solid #cbd5e1;margin-top:4px">
                    <span style="font-weight:bold;font-size:16px">Remaining Balance</span>
                    <span style="font-weight:bold;font-size:16px;color:{{ ($invoice->total_amount - $invoice->paid_amount) > 0 ? 'var(--danger-color)' : 'var(--success-color)' }}">
                        Rs. {{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}
                    </span>
                </div>
            </div>
        </div>

        <div style="border-top:1px solid #e2e8f0;padding-top:24px;color:#64748b;font-size:13px;text-align:center">
            <p style="margin:0">Thank you for trusting {{ config('app.name') }}.</p>
            <p style="margin:4px 0 0 0">Generated by {{ $invoice->creator?->name }} on {{ $invoice->created_at?->format('d M Y, h:i A') }}</p>
        </div>
    </div>

    {{-- Side Panel: Payments --}}
    <div style="width:380px" class="hide-on-print">
        
        {{-- Payment Add Form (if unpaid/partial) --}}
        @if($invoice->status !== 'Paid')
            <div class="card" style="margin-bottom:24px">
                <div class="card-header">
                    <h3>Add Payment</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('invoices.payments.store', $invoice) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Payment Amount (Rs.)</label>
                            <input type="number" name="amount" class="form-input" min="1" max="{{ $invoice->total_amount - $invoice->paid_amount }}" step="0.01" value="{{ $invoice->total_amount - $invoice->paid_amount }}" required>
                            <p style="font-size:12px;color:#64748b;margin-top:4px">Max receivable: Rs. {{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}</p>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Method</label>
                            <select name="payment_method" class="form-input form-select" required>
                                <option value="Cash">Cash</option>
                                <option value="Card">Bank Card</option>
                                <option value="Online">Online Transfer</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea name="notes" class="form-input" rows="2" placeholder="e.g. Transaction ID"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%">Receive Payment</button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Payment History --}}
        <div class="card">
            <div class="card-header">
                <h3>Payment History</h3>
            </div>
            <div class="card-body" style="padding:0">
                @if($invoice->payments->count() > 0)
                    <ul style="list-style:none;padding:0;margin:0">
                        @foreach($invoice->payments as $payment)
                            <li style="padding:16px;border-bottom:1px solid #e2e8f0">
                                <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                                    <span style="font-weight:600">Rs. {{ number_format($payment->amount, 2) }}</span>
                                    <span style="color:#64748b;font-size:13px">{{ $payment->payment_date->format('d M, h:i A') }}</span>
                                </div>
                                <div style="display:flex;justify-content:space-between;font-size:13px">
                                    <span style="color:#475569">Method: {{ $payment->payment_method }}</span>
                                    <span style="color:#475569">By: {{ $payment->receiver->name }}</span>
                                </div>
                                @if($payment->notes)
                                    <p style="margin:8px 0 0 0;font-size:13px;color:#64748b;background:#f8fafc;padding:6px;border-radius:4px">
                                        {{ $payment->notes }}
                                    </p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div style="padding:24px;text-align:center;color:#64748b">
                        No payments recorded yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .hide-on-print { display: none !important; }
    body { background: white; margin: 0; padding: 0; }
    .page-header { margin: 0; padding: 0; border: none; }
    .invoice-paper { box-shadow: none !important; border: none !important; padding: 0 !important; }
}
</style>
@endsection
