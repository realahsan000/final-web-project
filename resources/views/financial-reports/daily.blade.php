@extends('layouts.app')

@section('title', 'Daily Sales Report')
@section('breadcrumb', 'Home / Financial / Daily Sales Report')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
    <div>
        <h2>Daily Sales & EOD Report</h2>
        <p>Comprehensive transaction breakdown for {{ \Illuminate\Support\Carbon::parse($date)->format('l, d M Y') }}</p>
    </div>
    <div style="display:flex;gap:12px">
        <form method="GET" action="{{ route('financial-reports.daily') }}" style="display:flex;gap:8px">
            <input type="date" name="date" value="{{ $date }}" class="form-input" style="width:160px" onchange="this.form.submit()">
        </form>
        <button onclick="window.print()" class="btn btn-outline hide-on-print">Print Report</button>
    </div>
</div>

<div class="card invoice-paper">
    <div style="padding:40px;background:#fff">
        <div style="text-align:center;margin-bottom:32px;border-bottom:2px solid #e2e8f0;padding-bottom:24px">
            <h1 style="margin:0;font-size:24px;color:var(--primary-color)">{{ config('app.name', 'Laboratory Management System') }}</h1>
            <p style="margin:4px 0 0 0;color:#64748b">End of Day (EOD) Sales Report</p>
            <h3 style="margin:12px 0 0 0">{{ \Illuminate\Support\Carbon::parse($date)->format('l, d F Y') }}</h3>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-bottom:40px">
            
            {{-- Billing Overview --}}
            <div>
                <h4 style="border-bottom:1px solid #e2e8f0;padding-bottom:8px;margin-bottom:16px;color:var(--primary-color)">1. Billing Overview</h4>
                <table style="width:100%;border-collapse:collapse">
                    <tbody>
                        <tr>
                            <td style="padding:8px 0;color:#475569">Total Invoices Generated</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600">{{ $summary['total_invoices'] }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:#475569">Gross Revenue</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600">Rs. {{ number_format($summary['total_revenue'], 2) }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:var(--danger-color)">Total Discounts Applied</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600;color:var(--danger-color)">- Rs. {{ number_format($summary['total_discounts'], 2) }}</td>
                        </tr>
                        <tr style="border-top:1px dashed #cbd5e1">
                            <td style="padding:12px 0 8px 0;font-weight:bold">Net Receivable (Expected)</td>
                            <td style="padding:12px 0 8px 0;text-align:right;font-weight:bold">Rs. {{ number_format($summary['net_receivable'], 2) }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:#b45309">Pending Balances (Unpaid)</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600;color:#b45309">Rs. {{ number_format($summary['total_pending'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Collections Overview --}}
            <div>
                <h4 style="border-bottom:1px solid #e2e8f0;padding-bottom:8px;margin-bottom:16px;color:var(--primary-color)">2. Actual Collections</h4>
                <table style="width:100%;border-collapse:collapse">
                    <tbody>
                        <tr>
                            <td style="padding:8px 0;color:#475569">Invoice Payments (Cash)</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600">Rs. {{ number_format($summary['invoice_cash_received'], 2) }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:#475569">Invoice Payments (Card)</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600">Rs. {{ number_format($summary['invoice_card_received'], 2) }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:#475569">Invoice Payments (Online)</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600">Rs. {{ number_format($summary['invoice_online_received'], 2) }}</td>
                        </tr>
                        <tr style="border-top:1px dashed #cbd5e1">
                            <td style="padding:12px 0 8px 0;font-weight:bold;font-size:16px">Total Collected Today</td>
                            <td style="padding:12px 0 8px 0;text-align:right;font-weight:bold;font-size:16px;color:var(--success-color)">Rs. {{ number_format($summary['total_received'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

        {{-- Cash Drawer Reconciliation --}}
        <div>
            <h4 style="border-bottom:1px solid #e2e8f0;padding-bottom:8px;margin-bottom:16px;color:var(--primary-color)">3. Cash Drawer Reconciliation (Cash Only)</h4>
            <div style="background:#f8fafc;padding:24px;border-radius:6px;border:1px solid #e2e8f0">
                <table style="width:100%;border-collapse:collapse">
                    <tbody>
                        <tr>
                            <td style="padding:8px 0;color:#475569">Opening Cash Balance</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600">Rs. {{ number_format($summary['opening_cash'], 2) }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:var(--success-color)">+ Invoice Cash Collected</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600;color:var(--success-color)">Rs. {{ number_format($summary['invoice_cash_received'], 2) }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:var(--success-color)">+ Miscellaneous Cash In</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600;color:var(--success-color)">Rs. {{ number_format($summary['cash_in'], 2) }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:var(--danger-color)">- Miscellaneous Cash Out / Expenses</td>
                            <td style="padding:8px 0;text-align:right;font-weight:600;color:var(--danger-color)">Rs. {{ number_format($summary['cash_out'], 2) }}</td>
                        </tr>
                        <tr style="border-top:2px solid #cbd5e1">
                            <td style="padding:16px 0 8px 0;font-weight:bold;font-size:18px">Expected Cash in Drawer</td>
                            <td style="padding:16px 0 8px 0;text-align:right;font-weight:bold;font-size:18px">Rs. {{ number_format($summary['calculated_cash_in_drawer'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="margin-top:40px;padding-top:24px;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;color:#64748b;font-size:14px">
            <div>
                Printed On: {{ \Illuminate\Support\Carbon::now()->format('d M Y, h:i A') }}<br>
                Generated By: {{ auth()->user()->name }}
            </div>
            <div style="text-align:center">
                <div style="width:200px;border-bottom:1px solid #94a3b8;margin-bottom:8px;height:30px"></div>
                Manager Signature
            </div>
        </div>

    </div>
</div>

<style>
@media print {
    .hide-on-print { display: none !important; }
    body, .main-wrapper, .content { background: white !important; margin: 0; padding: 0; }
    .sidebar, .topbar { display: none !important; }
    .page-header { margin-bottom: 20px; }
    .card { box-shadow: none !important; border: none !important; padding: 0 !important; }
}
</style>
@endsection
