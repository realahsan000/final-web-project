@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number)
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
    <div class="card invoice-paper" style="flex:1;min-width:600px;padding:0;background:#fff;overflow:hidden;border:none;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,0.08)">
        
        {{-- Gradient Header --}}
        <div class="invoice-header" style="background:linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);padding:32px 40px;color:#fff;position:relative;overflow:hidden">
            <div style="position:absolute;top:-30px;right:-30px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,0.1)"></div>
            <div style="position:absolute;bottom:-20px;right:60px;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.08)"></div>
            <div style="display:flex;justify-content:space-between;align-items:flex-start;position:relative;z-index:1">
                <div>
                    <h1 style="margin:0;font-size:32px;font-weight:800;letter-spacing:2px;text-shadow:0 2px 4px rgba(0,0,0,0.1)">INVOICE</h1>
                    <p style="margin:6px 0 0 0;opacity:0.85;font-weight:500;font-size:15px">{{ $invoice->invoice_number }}</p>
                    <p style="margin:4px 0 0 0;opacity:0.7;font-size:13px">Date: {{ $invoice->created_at?->format('d M Y') }}</p>
                </div>
                <div style="text-align:right">
                    <h3 style="margin:0;font-size:20px;font-weight:700">{{ config('app.name', 'Laboratory Management System') }}</h3>
                    <p style="margin:6px 0 0 0;opacity:0.8;font-size:13px;line-height:1.6">123 Lab Street, Medical City<br>Phone: (123) 456-7890</p>
                </div>
            </div>
        </div>

        {{-- Billed-To & Status Section --}}
        <div style="padding:28px 40px;display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #f1f5f9">
            <div>
                <p style="margin:0;color:#8b5cf6;font-size:12px;text-transform:uppercase;font-weight:700;letter-spacing:1.5px">Billed To</p>
                <p style="margin:10px 0 0 0;font-weight:700;font-size:18px;color:#1e293b">{{ $invoice->patient?->name }}</p>
                <div style="margin-top:8px;display:flex;gap:16px;flex-wrap:wrap">
                    <span style="display:inline-flex;align-items:center;gap:4px;color:#64748b;font-size:13px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        MR: {{ $invoice->patient?->mr_number }}
                    </span>
                    <span style="display:inline-flex;align-items:center;gap:4px;color:#64748b;font-size:13px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/></svg>
                        {{ $invoice->patient?->phone ?? 'N/A' }}
                    </span>
                </div>
            </div>
            <div style="text-align:right">
                <p style="margin:0;color:#8b5cf6;font-size:12px;text-transform:uppercase;font-weight:700;letter-spacing:1.5px">Status</p>
                <div style="margin-top:10px">
                    @if ($invoice->status === 'Paid')
                        <span style="display:inline-block;background:linear-gradient(135deg,#10b981,#059669);color:#fff;padding:6px 18px;border-radius:20px;font-size:13px;font-weight:700;letter-spacing:0.5px">✓ PAID</span>
                    @elseif ($invoice->status === 'Partial')
                        <span style="display:inline-block;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;padding:6px 18px;border-radius:20px;font-size:13px;font-weight:700;letter-spacing:0.5px">◐ PARTIAL</span>
                    @else
                        <span style="display:inline-block;background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;padding:6px 18px;border-radius:20px;font-size:13px;font-weight:700;letter-spacing:0.5px">✗ UNPAID</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Items Table --}}
        <div style="padding:0 40px;margin-top:24px">
            <table style="width:100%;border-collapse:separate;border-spacing:0;margin-bottom:28px;border-radius:8px;overflow:hidden;border:1px solid #e2e8f0">
                <thead>
                    <tr style="background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;text-align:left">
                        <th style="padding:14px 16px;font-weight:600;font-size:13px;letter-spacing:0.5px">ITEM DESCRIPTION</th>
                        <th style="padding:14px 16px;text-align:center;font-weight:600;font-size:13px;letter-spacing:0.5px">QTY</th>
                        <th style="padding:14px 16px;text-align:right;font-weight:600;font-size:13px;letter-spacing:0.5px">UNIT PRICE</th>
                        <th style="padding:14px 16px;text-align:right;font-weight:600;font-size:13px;letter-spacing:0.5px">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $index => $item)
                        <tr style="background:{{ $index % 2 === 0 ? '#fff' : '#f8fafc' }};border-bottom:1px solid #f1f5f9;transition:background 0.2s">
                            <td style="padding:14px 16px">
                                <span style="font-weight:600;color:#1e293b">{{ $item->description }}</span>
                                <br><span style="font-size:12px;color:#8b5cf6;font-weight:500">{{ class_basename($item->item_type) }}</span>
                            </td>
                            <td style="padding:14px 16px;text-align:center;font-weight:500;color:#475569">{{ $item->quantity }}</td>
                            <td style="padding:14px 16px;text-align:right;color:#475569">Rs. {{ number_format($item->unit_price, 2) }}</td>
                            <td style="padding:14px 16px;text-align:right;font-weight:600;color:#1e293b">Rs. {{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Financial Summary --}}
        <div style="padding:0 40px 32px 40px;display:flex;justify-content:flex-end">
            <div style="width:340px;border-radius:10px;overflow:hidden;border:1px solid #e2e8f0">
                <div style="display:flex;justify-content:space-between;padding:12px 16px;background:#f8fafc">
                    <span style="color:#64748b;font-weight:500">Subtotal</span>
                    <span style="font-weight:600;color:#1e293b">Rs. {{ number_format($invoice->subtotal, 2) }}</span>
                </div>
                @if($invoice->discount_value > 0)
                    <div style="display:flex;justify-content:space-between;padding:12px 16px;background:#fef2f2">
                        <span style="color:#dc2626;font-weight:500">Discount ({{ $invoice->discount_type === 'percentage' ? $invoice->discount_value . '%' : 'Fixed' }})</span>
                        <span style="font-weight:600;color:#dc2626">- Rs. {{ number_format($invoice->subtotal - $invoice->total_amount, 2) }}</span>
                    </div>
                @endif
                <div style="display:flex;justify-content:space-between;padding:16px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff">
                    <span style="font-weight:700;font-size:16px">Total Payable</span>
                    <span style="font-weight:800;font-size:16px">Rs. {{ number_format($invoice->total_amount, 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:12px 16px;background:#f0fdf4">
                    <span style="color:#15803d;font-weight:500">Amount Paid</span>
                    <span style="font-weight:700;color:#15803d">Rs. {{ number_format($invoice->paid_amount, 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:14px 16px;background:#f8fafc;border-top:2px solid #e2e8f0">
                    <span style="font-weight:700;font-size:15px;color:#1e293b">Balance Due</span>
                    <span style="font-weight:800;font-size:15px;color:{{ ($invoice->total_amount - $invoice->paid_amount) > 0 ? '#dc2626' : '#15803d' }}">
                        Rs. {{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}
                    </span>
                </div>
            </div>
        </div>

        @if($invoice->status !== 'Paid')
            <div style="padding:0 40px 20px 40px;display:flex;justify-content:flex-end" class="hide-on-print">
                <button onclick="document.querySelector('input[name=amount]').focus(); window.scrollTo({top: document.getElementById('payment-form-section').offsetTop - 100, behavior: 'smooth'});" class="btn btn-primary" style="background: linear-gradient(135deg, #f59e0b, #d97706); border: none; padding: 10px 20px; font-weight: 700; letter-spacing: 0.5px;">
                    💰 Add Partial Payment
                </button>
            </div>
        @endif

        {{-- Footer --}}
        <div style="background:linear-gradient(135deg,#f8fafc,#eef2ff);padding:20px 40px;border-top:2px solid #e2e8f0;text-align:center">
            <p style="margin:0;color:#6366f1;font-weight:600;font-size:14px">Thank you for trusting {{ config('app.name') }}!</p>
            <p style="margin:6px 0 0 0;color:#94a3b8;font-size:12px">Generated by {{ $invoice->creator?->name }} on {{ $invoice->created_at?->format('d M Y, h:i A') }}</p>
        </div>
    </div>

    {{-- Side Panel: Payments --}}
    <div style="width:380px" class="hide-on-print">
        
        {{-- Payment Add Form (if unpaid/partial) --}}
        @if($invoice->status !== 'Paid')
            <div class="card" style="margin-bottom:24px" id="payment-form-section">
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
    /* Hide all non-invoice elements */
    .hide-on-print { display: none !important; }
    .sidebar { display: none !important; }
    .topbar { display: none !important; }
    .page-header { display: none !important; }

    /* Make content full-width */
    .main-wrapper {
        margin: 0 !important;
        margin-left: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }
    .content {
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Clean up invoice paper */
    body { background: white !important; margin: 0; padding: 0; }
    .invoice-paper {
        box-shadow: none !important;
        border: none !important;
        min-width: 100% !important;
        border-radius: 0 !important;
    }

    /* Ensure gradient prints */
    .invoice-header {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }

    /* Force color printing for styled elements */
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}

/* Hover effect for table rows (screen only) */
@media screen {
    .invoice-paper table tbody tr:hover {
        background: #eef2ff !important;
    }
}
</style>
@endsection
