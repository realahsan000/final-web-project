@extends('layouts.app')

@section('title', 'Profit & Loss Statement')
@section('breadcrumb', 'Financial / Profit & Loss')

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <h2>Income Statement (P&L)</h2>
        <p>{{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
    </div>
    <div style="display:flex; gap:12px; align-items:center;">
        <a href="{{ route('profit-loss.export', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="btn btn-outline" target="_blank">🖨 Print Report</a>
    </div>
</div>

<!-- Period Filter -->
<div class="card" style="margin-bottom:24px; padding:16px;">
    <form method="GET" action="{{ route('profit-loss.index') }}" style="display:flex; gap:12px; align-items:end; flex-wrap:wrap;">
        <div class="form-group">
            <label>Period</label>
            <select name="preset" class="form-control" onchange="document.getElementById('customRange').style.display = this.value==='custom' ? 'flex' : 'none';" style="min-width:180px;">
                <option value="today" {{ $preset == 'today' ? 'selected' : '' }}>Today</option>
                <option value="this_week" {{ $preset == 'this_week' ? 'selected' : '' }}>This Week</option>
                <option value="this_month" {{ $preset == 'this_month' ? 'selected' : '' }}>This Month</option>
                <option value="last_month" {{ $preset == 'last_month' ? 'selected' : '' }}>Last Month</option>
                <option value="this_year" {{ $preset == 'this_year' ? 'selected' : '' }}>This Year</option>
                <option value="custom" {{ $preset == 'custom' ? 'selected' : '' }}>Custom Range</option>
            </select>
        </div>
        <div id="customRange" style="display:{{ $preset == 'custom' ? 'flex' : 'none' }}; gap:12px;">
            <div class="form-group">
                <label>From</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
            </div>
            <div class="form-group">
                <label>To</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
            </div>
        </div>
        <button type="submit" class="btn btn-primary" style="height:42px;">Apply</button>
    </form>
</div>

<!-- Top-Level KPIs -->
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom:24px;">
    <div class="stat-card" style="display:flex;">
        <div class="stat-icon green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></div>
        <div class="stat-body">
            <span class="stat-value" style="color:#16a34a;">₨ {{ number_format($statement['net_revenue']) }}</span>
            <span class="stat-label">Net Revenue</span>
        </div>
    </div>
    <div class="stat-card" style="display:flex;">
        <div class="stat-icon red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg></div>
        <div class="stat-body">
            <span class="stat-value" style="color:#dc2626;">₨ {{ number_format($statement['total_expenses']) }}</span>
            <span class="stat-label">Total Expenses</span>
        </div>
    </div>
    <div class="stat-card" style="display:flex;">
        <div class="stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div class="stat-body">
            <span class="stat-value" style="color:{{ $statement['gross_profit'] >= 0 ? '#16a34a' : '#dc2626' }};">₨ {{ number_format($statement['gross_profit']) }}</span>
            <span class="stat-label">Gross Profit</span>
        </div>
    </div>
    <div class="stat-card" style="display:flex;">
        <div class="stat-icon" style="color:var(--accent-dark); background:rgba(13,148,136,0.1);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></div>
        <div class="stat-body">
            <span class="stat-value" style="color:var(--accent-dark);">{{ $statement['profit_margin'] }}%</span>
            <span class="stat-label">Profit Margin</span>
        </div>
    </div>
</div>

<!-- Income Statement Table -->
<div class="grid-2" style="align-items:start;">
    <div class="card">
        <div class="card-header"><h3>📊 Income Statement</h3></div>
        <div class="card-body" style="padding:0;">
            <table style="width:100%; border-collapse:collapse;">
                <!-- REVENUE -->
                <thead>
                    <tr style="background:#f0fdf4;"><th colspan="2" style="padding:12px 16px; color:#166534; font-size:14px;">REVENUE</th></tr>
                </thead>
                <tbody>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:10px 16px;">Gross Revenue ({{ $statement['total_invoices'] }} invoices)</td>
                        <td style="padding:10px 16px; text-align:right; font-weight:bold;">₨ {{ number_format($statement['gross_revenue'], 2) }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:10px 16px; color:var(--gray-500);">Less: Discounts</td>
                        <td style="padding:10px 16px; text-align:right; color:#dc2626;">(₨ {{ number_format($statement['total_discounts'], 2) }})</td>
                    </tr>
                    <tr style="border-bottom:2px solid #16a34a; background:#f8fafc;">
                        <td style="padding:12px 16px; font-weight:bold;">Net Revenue</td>
                        <td style="padding:12px 16px; text-align:right; font-weight:bold; color:#16a34a;">₨ {{ number_format($statement['net_revenue'], 2) }}</td>
                    </tr>
                </tbody>

                <!-- EXPENSES -->
                <thead>
                    <tr style="background:#fef2f2;"><th colspan="2" style="padding:12px 16px; color:#991b1b; font-size:14px;">EXPENSES</th></tr>
                </thead>
                <tbody>
                    @forelse($expenseBreakdown as $cat)
                        <tr style="border-bottom:1px solid #eee;">
                            <td style="padding:10px 16px;">{{ $cat['category_name'] }}</td>
                            <td style="padding:10px 16px; text-align:right;">₨ {{ number_format($cat['total'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" style="padding:10px 16px; text-align:center; color:var(--gray-400);">No expenses recorded.</td></tr>
                    @endforelse
                    <tr style="border-bottom:2px solid #dc2626; background:#f8fafc;">
                        <td style="padding:12px 16px; font-weight:bold;">Total Expenses ({{ $statement['total_expense_count'] }})</td>
                        <td style="padding:12px 16px; text-align:right; font-weight:bold; color:#dc2626;">₨ {{ number_format($statement['total_expenses'], 2) }}</td>
                    </tr>
                </tbody>

                <!-- PROFIT -->
                <thead>
                    <tr style="background:{{ $statement['gross_profit'] >= 0 ? '#f0fdf4' : '#fef2f2' }};"><th colspan="2" style="padding:12px 16px; font-size:14px; color:{{ $statement['gross_profit'] >= 0 ? '#166534' : '#991b1b' }};">PROFIT</th></tr>
                </thead>
                <tbody>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:12px 16px; font-weight:bold; font-size:16px;">Gross Profit (Revenue − Expenses)</td>
                        <td style="padding:12px 16px; text-align:right; font-weight:bold; font-size:18px; color:{{ $statement['gross_profit'] >= 0 ? '#16a34a' : '#dc2626' }};">
                            ₨ {{ number_format($statement['gross_profit'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:12px 16px; font-size:14px; color:var(--gray-600);">Net Cash Profit (Collected − Expenses)</td>
                        <td style="padding:12px 16px; text-align:right; font-size:14px; color:{{ $statement['net_profit'] >= 0 ? '#16a34a' : '#dc2626' }};">
                            ₨ {{ number_format($statement['net_profit'], 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Collections & Comparison -->
    <div>
        <!-- Collection Breakdown -->
        <div class="card" style="margin-bottom:24px;">
            <div class="card-header"><h3>💰 Collections Breakdown</h3></div>
            <div class="card-body">
                <table style="width:100%; border-collapse:collapse;">
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:10px 0;">Cash Collections</td>
                        <td style="text-align:right; font-weight:bold;">₨ {{ number_format($statement['cash_collected'], 2) }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:10px 0;">Card Collections</td>
                        <td style="text-align:right; font-weight:bold;">₨ {{ number_format($statement['card_collected'], 2) }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:10px 0;">Online Collections</td>
                        <td style="text-align:right; font-weight:bold;">₨ {{ number_format($statement['online_collected'], 2) }}</td>
                    </tr>
                    <tr style="border-bottom:2px solid var(--accent); background:#f8fafc;">
                        <td style="padding:12px 0; font-weight:bold;">Total Collected</td>
                        <td style="text-align:right; font-weight:bold; color:var(--accent-dark);">₨ {{ number_format($statement['total_collected'], 2) }}</td>
                    </tr>
                    <tr>
                        <td style="padding:12px 0; color:#eab308;">Pending Receivables</td>
                        <td style="text-align:right; font-weight:bold; color:#eab308;">₨ {{ number_format($statement['pending_receivables'], 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Period Comparison -->
        <div class="card">
            <div class="card-header"><h3>📈 vs Previous Period</h3></div>
            <div class="card-body">
                <p style="font-size:12px; color:var(--gray-500); margin-bottom:16px;">
                    Comparing to {{ \Carbon\Carbon::parse($prevStart)->format('M d') }} — {{ \Carbon\Carbon::parse($prevEnd)->format('M d, Y') }}
                </p>
                <table style="width:100%; border-collapse:collapse;">
                    @php
                        $compareKeys = [
                            'net_revenue' => 'Net Revenue',
                            'total_expenses' => 'Total Expenses',
                            'gross_profit' => 'Gross Profit',
                            'total_collected' => 'Collections',
                        ];
                    @endphp
                    @foreach($compareKeys as $key => $label)
                        <tr style="border-bottom:1px solid #eee;">
                            <td style="padding:10px 0;">{{ $label }}</td>
                            <td style="text-align:right;">
                                @php $c = $comparison[$key]; @endphp
                                <span style="color:{{ $c['change'] >= 0 ? '#16a34a' : '#dc2626' }}; font-weight:bold;">
                                    {{ $c['change'] >= 0 ? '▲' : '▼' }} {{ abs($c['change_percent']) }}%
                                </span>
                                <br>
                                <span style="font-size:12px; color:var(--gray-500);">₨ {{ number_format($c['current']) }} vs ₨ {{ number_format($c['previous']) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <!-- Expense Category Chart (CSS-based bar chart) -->
        @if(count($expenseBreakdown) > 0)
        <div class="card" style="margin-top:24px;">
            <div class="card-header"><h3>📉 Expense Distribution</h3></div>
            <div class="card-body">
                @php $maxExp = max(array_column($expenseBreakdown, 'total')); @endphp
                @foreach($expenseBreakdown as $cat)
                    <div style="margin-bottom:12px;">
                        <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:4px;">
                            <span>{{ $cat['category_name'] }}</span>
                            <span style="font-weight:bold;">₨ {{ number_format($cat['total']) }}</span>
                        </div>
                        <div style="width:100%; height:8px; background:#f1f5f9; border-radius:4px; overflow:hidden;">
                            <div style="width:{{ $maxExp > 0 ? round(($cat['total'] / $maxExp) * 100, 1) : 0 }}%; height:100%; background:linear-gradient(90deg, #dc2626, #ef4444); border-radius:4px; transition:width 0.5s ease;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
