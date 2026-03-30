@extends('layouts.app')

@section('title', 'Financial Analytics Dashboard')
@section('breadcrumb', 'Home / Financial / Analytics')

@section('content')
<div class="page-header sticky-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;background:#f8fafc;padding:15px 0;z-index:100;">
    <div>
        <h2 style="font-weight:800;color:#1e293b;margin:0">Financial Analytics</h2>
        <p style="color:#64748b;margin:5px 0 0 0">Performance overview for <span style="font-weight:600;color:var(--primary-color)">{{ ucfirst($filter) }}</span> period</p>
    </div>
    <div style="display:flex;gap:12px;align-items:center;">
        <form id="periodForm" method="GET" action="{{ route('financial-reports.dashboard') }}">
            <select name="period" class="premium-select" onchange="this.form.submit()">
                <option value="daily" {{ $filter == 'daily' ? 'selected' : '' }}>Today (Daily)</option>
                <option value="weekly" {{ $filter == 'weekly' ? 'selected' : '' }}>This Week</option>
                <option value="monthly" {{ $filter == 'monthly' ? 'selected' : '' }}>This Month</option>
                <option value="yearly" {{ $filter == 'yearly' ? 'selected' : '' }}>This Year (Annual)</option>
            </select>
        </form>
        <button onclick="window.print()" class="btn btn-outline" style="background:#fff;border-color:#e2e8f0;display:flex;align-items:center;gap:8px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print Report
        </button>
    </div>
</div>

{{-- Top Metrics Grid --}}
<div class="metrics-grid" style="display:grid;grid-template-columns:repeat(4, 1fr);gap:25px;margin-bottom:30px">
    
    <div class="premium-card card-revenue">
        <div class="pc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div class="pc-content">
            <span class="pc-label">Total Revenue</span>
            <h3 class="pc-value">Rs. {{ number_format($metrics['total_revenue'], 2) }}</h3>
        </div>
    </div>

    <div class="premium-card card-collection">
        <div class="pc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
        <div class="pc-content">
            <span class="pc-label">Total Collection</span>
            <h3 class="pc-value">Rs. {{ number_format($metrics['total_received'], 2) }}</h3>
        </div>
    </div>

    <div class="premium-card card-expense">
        <div class="pc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
        <div class="pc-content">
            <span class="pc-label">Total Expenses</span>
            <h3 class="pc-value">Rs. {{ number_format($metrics['total_expenses'], 2) }}</h3>
        </div>
    </div>

    <div class="premium-card card-profit">
        <div class="pc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div class="pc-content">
            <span class="pc-label">Net Surplus</span>
            <h3 class="pc-value">Rs. {{ number_format($metrics['net_profit'], 2) }}</h3>
        </div>
    </div>
</div>

<div class="grid-2-1" style="display:grid;grid-template-columns: 2.2fr 1fr;gap:25px;">
    {{-- Chart Section --}}
    <div class="card shadow-sm" style="padding:25px;border-radius:16px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h3 style="margin:0;font-weight:700">Financial Trends (Revenue vs Expenses)</h3>
            <span class="badge badge-indigo" style="background:#eef2ff;color:#4f46e5;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600">
                {{ strtoupper($filter) }} COMPARISON
            </span>
        </div>
        <div style="height:350px">
            <canvas id="financeChart"></canvas>
        </div>
    </div>

    {{-- Breakdown Section --}}
    <div class="card shadow-sm" style="padding:25px;border-radius:16px;">
        <h3 style="margin:0 0 20px 0;font-weight:700">Payment Methods</h3>
        <div style="display:flex;flex-direction:column;gap:20px">
            <div class="method-stat">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                    <span style="font-weight:600;color:#64748b">Cash Payments</span>
                    <span style="font-weight:700">Rs. {{ number_format($metrics['invoice_cash_received'], 2) }}</span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:{{ $metrics['total_received'] > 0 ? ($metrics['invoice_cash_received']/$metrics['total_received'])*100 : 0 }}%;background:#4f46e5"></div></div>
            </div>
            <div class="method-stat">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                    <span style="font-weight:600;color:#64748b">Card / POS</span>
                    <span style="font-weight:700">Rs. {{ number_format($metrics['invoice_card_received'], 2) }}</span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:{{ $metrics['total_received'] > 0 ? ($metrics['invoice_card_received']/$metrics['total_received'])*100 : 0 }}%;background:#10b981"></div></div>
            </div>
            <div class="method-stat">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                    <span style="font-weight:600;color:#64748b">Online Transfers</span>
                    <span style="font-weight:700">Rs. {{ number_format($metrics['invoice_online_received'], 2) }}</span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:{{ $metrics['total_received'] > 0 ? ($metrics['invoice_online_received']/$metrics['total_received'])*100 : 0 }}%;background:#f59e0b"></div></div>
            </div>
        </div>

        <div style="margin-top:30px;padding-top:20px;border-top:1px solid #f1f5f9">
            <div style="display:flex;justify-content:space-between;margin-bottom:12px">
                <span style="color:#64748b">Total Invoices</span>
                <span style="font-weight:700">{{ $metrics['total_invoices'] }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;color:#dc2626">
                <span>Pending Receivables</span>
                <span style="font-weight:700">Rs. {{ number_format($metrics['total_pending'], 2) }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Hidden Print View --}}
    @php
        $logoPath = public_path('images/logo.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoData = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . pathinfo($logoPath, PATHINFO_EXTENSION) . ';base64,' . base64_encode($logoData);
        }
    @endphp
    <div style="text-align:center;margin-bottom:30px">
        @if($logoBase64)
            <img src="{{ $logoBase64 }}" style="height: 80px; max-width: 300px; object-fit: contain; margin-bottom: 10px;">
        @else
            <h1>ALLIED CLINICAL LAB</h1>
        @endif
        <h3>Financial Summary Report ({{ ucfirst($filter) }})</h3>
        <p>Generated on {{ now()->format('d M Y, h:i A') }}</p>
    </div>
    <table style="width:100%;border-collapse:collapse" border="1">
        <tr><td>Total Revenue</td><td>Rs. {{ number_format($metrics['total_revenue'], 2) }}</td></tr>
        <tr><td>Total Collected</td><td>Rs. {{ number_format($metrics['total_received'], 2) }}</td></tr>
        <tr><td>Total Expenses</td><td>Rs. {{ number_format($metrics['total_expenses'], 2) }}</td></tr>
        <tr><td>Net Profit/Loss</td><td>Rs. {{ number_format($metrics['net_profit'], 2) }}</td></tr>
        <tr><td>Pending Amount</td><td>Rs. {{ number_format($metrics['total_pending'], 2) }}</td></tr>
    </table>
</div>

<style>
.premium-select {
    padding: 10px 15px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    font-weight: 600;
    color: #1e293b;
    background: #fff;
    cursor: pointer;
    min-width: 160px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}
.premium-card {
    background: #fff;
    padding: 25px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    transition: transform 0.2s;
}
.premium-card:hover { transform: translateY(-5px); }
.pc-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card-revenue .pc-icon { background: rgba(79, 70, 229, 0.1); color: #4f46e5; }
.card-collection .pc-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.card-expense .pc-icon { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
.card-profit .pc-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
.pc-label { font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
.pc-value { margin: 5px 0 0 0; font-size: 22px; font-weight: 800; color: #1e293b; }
.progress-bar { width: 100%; height: 8px; background: #f1f5f9; border-radius: 10px; overflow: hidden; }
.progress-fill { height: 100%; border-radius: 10px; }

@media print {
    .page-header, .metrics-grid, .grid-2-1, .sidebar, .top-bar { display: none !important; }
    #printReport { display: block !important; padding: 20px; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('financeChart').getContext('2d');
    
    // Gradient definitions
    const blueGradient = ctx.createLinearGradient(0, 0, 0, 400);
    blueGradient.addColorStop(0, 'rgba(79, 70, 229, 0.4)');
    blueGradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

    const redGradient = ctx.createLinearGradient(0, 0, 0, 400);
    redGradient.addColorStop(0, 'rgba(239, 68, 68, 0.4)');
    redGradient.addColorStop(1, 'rgba(239, 68, 68, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [
                {
                    label: 'Revenue (Collections)',
                    data: {!! json_encode($chartData['revenue']) !!},
                    borderColor: '#4f46e5',
                    backgroundColor: blueGradient,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 4
                },
                {
                    label: 'Expenses',
                    data: {!! json_encode($chartData['expenses']) !!},
                    borderColor: '#ef4444',
                    backgroundColor: redGradient,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#ef4444',
                    pointRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, padding: 20, font: { weight: '600' } } },
                tooltip: { backgroundColor: '#1e293b', padding: 12, titleFont: { size: 14 }, bodyFont: { size: 13 } }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { callback: (val) => '₨ ' + val.toLocaleString() }
                },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
@endsection
