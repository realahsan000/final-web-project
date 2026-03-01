@extends('layouts.app')

@section('title', 'Financial Dashboard')
@section('breadcrumb', 'Home / Financial / Dashboard')

@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center">
    <div>
        <h2>Financial Overview</h2>
        <p>Real-time insights for {{ \Illuminate\Support\Carbon::today()->format('d M Y') }}</p>
    </div>
    <div style="display:flex;gap:12px;">
        <a href="{{ route('cash-entries.index') }}" class="btn btn-outline">Cash Entries</a>
        <a href="{{ route('financial-reports.daily') }}" class="btn btn-primary">Daily Report (EOD)</a>
    </div>
</div>

<div class="metrics-grid" style="display:grid;grid-template-columns:repeat(4, 1fr);gap:24px;margin-bottom:24px">
    
    {{-- Metric 1: Today's Revenue --}}
    <div class="card" style="padding:20px;border-left:4px solid var(--primary-color)">
        <h4 style="color:var(--gray-500);font-size:14px;margin:0 0 8px 0;text-transform:uppercase">Today's Revenue</h4>
        <h2 style="margin:0;font-size:28px">Rs. {{ number_format($metrics['today']['total_revenue'], 2) }}</h2>
        <p style="margin:8px 0 0 0;font-size:13px;color:{{ $metrics['revenue_growth'] >= 0 ? 'var(--success-color)' : 'var(--danger-color)' }}">
            @if($metrics['revenue_growth'] >= 0)
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                +{{ $metrics['revenue_growth'] }}% from yesterday
            @else
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 17 13.5 8.5 8.5 13.5 2 7"/><polyline points="16 17 22 17 22 11"/></svg>
                {{ $metrics['revenue_growth'] }}% from yesterday
            @endif
        </p>
    </div>

    {{-- Metric 2: Today's Collections --}}
    <div class="card" style="padding:20px;border-left:4px solid var(--success-color)">
        <h4 style="color:var(--gray-500);font-size:14px;margin:0 0 8px 0;text-transform:uppercase">Today's Collections</h4>
        <h2 style="margin:0;font-size:28px">Rs. {{ number_format($metrics['today']['total_received'], 2) }}</h2>
        <p style="margin:8px 0 0 0;font-size:13px;color:{{ $metrics['collections_growth'] >= 0 ? 'var(--success-color)' : 'var(--danger-color)' }}">
            @if($metrics['collections_growth'] >= 0)
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                +{{ $metrics['collections_growth'] }}% from yesterday
            @else
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 17 13.5 8.5 8.5 13.5 2 7"/><polyline points="16 17 22 17 22 11"/></svg>
                {{ $metrics['collections_growth'] }}% from yesterday
            @endif
        </p>
    </div>

    {{-- Metric 3: Pending Payments --}}
    <div class="card" style="padding:20px;border-left:4px solid var(--warning-dark)">
        <h4 style="color:var(--gray-500);font-size:14px;margin:0 0 8px 0;text-transform:uppercase">Pending on Today's Inv.</h4>
        <h2 style="margin:0;font-size:28px">Rs. {{ number_format($metrics['pending_payments'], 2) }}</h2>
        <p style="margin:8px 0 0 0;font-size:13px;color:var(--gray-500)">
            {{ $metrics['today']['total_invoices'] }} invoices generated
        </p>
    </div>

    {{-- Metric 4: Drawer Estimate --}}
    <div class="card" style="padding:20px;border-left:4px solid var(--gray-600)">
        <h4 style="color:var(--gray-500);font-size:14px;margin:0 0 8px 0;text-transform:uppercase">Est. Cash in Drawer</h4>
        <h2 style="margin:0;font-size:28px">Rs. {{ number_format($metrics['today']['calculated_cash_in_drawer'], 2) }}</h2>
        <p style="margin:8px 0 0 0;font-size:13px;color:var(--gray-500)">
            Opening (Rs. {{ number_format($metrics['today']['opening_cash']) }}) + Collections
        </p>
    </div>

</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    {{-- Collection Breakdown --}}
    <div class="card">
        <div class="card-header">
            <h3>Collection Breakdown (Today)</h3>
        </div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:16px">
                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Cash</span>
                        <span style="font-weight:600">Rs. {{ number_format($metrics['today']['invoice_cash_received'], 2) }}</span>
                    </div>
                    <div style="width:100%;background:#e2e8f0;border-radius:4px;height:8px;overflow:hidden">
                        @php 
                            $total = $metrics['today']['total_received'] > 0 ? $metrics['today']['total_received'] : 1;
                            $pct = ($metrics['today']['invoice_cash_received'] / $total) * 100;
                        @endphp
                        <div style="width:{{ $pct }}%;background:var(--primary-color);height:100%"></div>
                    </div>
                </div>

                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Card</span>
                        <span style="font-weight:600">Rs. {{ number_format($metrics['today']['invoice_card_received'], 2) }}</span>
                    </div>
                    <div style="width:100%;background:#e2e8f0;border-radius:4px;height:8px;overflow:hidden">
                        @php 
                            $pct = ($metrics['today']['invoice_card_received'] / $total) * 100;
                        @endphp
                        <div style="width:{{ $pct }}%;background:var(--success-color);height:100%"></div>
                    </div>
                </div>

                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Online / Other</span>
                        <span style="font-weight:600">Rs. {{ number_format($metrics['today']['invoice_online_received'], 2) }}</span>
                    </div>
                    <div style="width:100%;background:#e2e8f0;border-radius:4px;height:8px;overflow:hidden">
                        @php 
                            $pct = ($metrics['today']['invoice_online_received'] / $total) * 100;
                        @endphp
                        <div style="width:{{ $pct }}%;background:var(--warning-dark);height:100%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Drawer Activity --}}
    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3>Drawer Cash Flow</h3>
            <a href="{{ route('cash-entries.create') }}" class="btn btn-outline btn-sm">Adjust</a>
        </div>
        <div class="card-body">
            <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:12px">
                <li style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid #e2e8f0">
                    <span style="color:var(--gray-600)">Opening Balance</span>
                    <span style="font-weight:600">Rs. {{ number_format($metrics['today']['opening_cash'], 2) }}</span>
                </li>
                <li style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid #e2e8f0">
                    <span style="color:var(--success-color)">+ Invoice Cash</span>
                    <span style="font-weight:600;color:var(--success-color)">Rs. {{ number_format($metrics['today']['invoice_cash_received'], 2) }}</span>
                </li>
                <li style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid #e2e8f0">
                    <span style="color:var(--success-color)">+ Misc. Cash In</span>
                    <span style="font-weight:600;color:var(--success-color)">Rs. {{ number_format($metrics['today']['cash_in'], 2) }}</span>
                </li>
                <li style="display:flex;justify-content:space-between;padding-bottom:12px;border-bottom:1px solid #e2e8f0">
                    <span style="color:var(--danger-color)">- Misc. Cash Out</span>
                    <span style="font-weight:600;color:var(--danger-color)">Rs. {{ number_format($metrics['today']['cash_out'], 2) }}</span>
                </li>
                <li style="display:flex;justify-content:space-between;padding-top:4px">
                    <span style="font-weight:bold;font-size:16px">Expected Drawer Status</span>
                    <span style="font-weight:bold;font-size:16px">Rs. {{ number_format($metrics['today']['calculated_cash_in_drawer'], 2) }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
