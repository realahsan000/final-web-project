@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Home / Dashboard')

@section('content')
    {{-- Motivational Headline Ticker --}}
    <div style="background: linear-gradient(135deg, #0a1628 0%, #162d54 60%, #0d9488 100%); color: #fff; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; justify-content: center; font-style: italic; font-weight: 500; font-size: 15px; box-shadow: 0 4px 15px -3px rgba(10, 22, 40, 0.25); letter-spacing: 0.01em;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#5eead4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 12px; flex-shrink: 0;"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        "Providing Excellence and Quality Service"
    </div>
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
        <div>
            <h2>Dashboard</h2>
            <p>Overview of lab operations for <strong>{{ $filter === 'today' ? 'Today' : ucwords(str_replace('_', ' ', $filter)) }}</strong></p>
        </div>
        <form id="filterForm" method="GET" action="{{ route('dashboard') }}">
            <select name="filter" class="filter-select" onchange="document.getElementById('filterForm').submit();">
                <option value="today" {{ $filter == 'today' ? 'selected' : '' }}>Today</option>
                <option value="yesterday" {{ $filter == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                <option value="this_week" {{ $filter == 'this_week' ? 'selected' : '' }}>This Week</option>
                <option value="last_week" {{ $filter == 'last_week' ? 'selected' : '' }}>Last Week</option>
                <option value="this_month" {{ $filter == 'this_month' ? 'selected' : '' }}>This Month</option>
                <option value="last_month" {{ $filter == 'last_month' ? 'selected' : '' }}>Last Month</option>
                <option value="this_year" {{ $filter == 'this_year' ? 'selected' : '' }}>Annual (This Year)</option>
            </select>
        </form>
    </div>

    {{-- Vibrant Stat Cards --}}
    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:24px; margin-bottom: 32px;">
        <a href="{{ route('patients.index') }}" class="vibrant-card card-indigo">
            <div class="vc-top">
                <div class="vc-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            <div class="vc-bottom">
                <h3 class="vc-value">{{ number_format($totalPatients) }}</h3>
                <span class="vc-label">Total Patients</span>
            </div>
        </a>

        <a href="{{ route('lab-reports.index') }}" class="vibrant-card card-emerald">
            <div class="vc-top">
                <div class="vc-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 3h6v11l-3 3-3-3V3z"/><path d="M6 21h12"/><path d="M6 21l3-6"/><path d="M18 21l-3-6"/></svg>
                </div>
            </div>
            <div class="vc-bottom">
                <h3 class="vc-value">{{ number_format($testsInPeriod) }}</h3>
                <span class="vc-label">Tests {{ ucwords(str_replace('_', ' ', $filter)) }}</span>
            </div>
        </a>

        <a href="{{ route('lab-reports.index', ['status' => 'Pending']) }}" class="vibrant-card card-amber">
            <div class="vc-top">
                <div class="vc-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
            </div>
            <div class="vc-bottom">
                <h3 class="vc-value">{{ number_format($pendingReports) }}</h3>
                <span class="vc-label">Pending Reports</span>
            </div>
        </a>

        <div onclick="toggleRevenue(event)" class="vibrant-card card-rose" style="cursor:pointer">
            <div class="vc-top">
                <div class="vc-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                </div>
            </div>
            <div class="vc-bottom">
                <h3 class="vc-value" style="font-size:1.75rem">
                    <span id="revenueHidden">₨ ••••••</span>
                    <span id="revenueVisible" style="display:none">₨ {{ number_format($revenueInPeriod) }}</span>
                </h3>
                <span class="vc-label">Revenue {{ ucwords(str_replace('_', ' ', $filter)) }} <span style="font-size:11px;opacity:0.7">(click to show)</span></span>
            </div>
        </div>

        <div onclick="toggleDue(event)" class="vibrant-card card-violet" style="cursor:pointer">
            <div class="vc-top">
                <div class="vc-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
            </div>
            <div class="vc-bottom">
                <h3 class="vc-value" style="font-size:1.75rem">
                    <span id="dueHidden">₨ ••••••</span>
                    <span id="dueVisible" style="display:none">₨ {{ number_format($dueAmount) }}</span>
                </h3>
                <span class="vc-label">Due Amount <span style="font-size:11px;opacity:0.7">(click to show)</span></span>
            </div>
        </div>
    </div>

    {{-- Recent Tests & Upcoming Appointments --}}
    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h3>Recent Tests</h3>
                <a href="{{ route('lab-reports.index') }}" class="btn btn-outline">View All</a>
            </div>
            <div class="card-body" style="padding:0">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead class="dashboard-table-header">
                            <tr>
                                <th>Patient</th>
                                <th>Test</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="dashboard-table">
                            @forelse($recentReports as $report)
                                <tr>
                                    <td>{{ $report->patient?->name ?? 'Unknown' }}</td>
                                    <td>
                                        @php
                                            $uniqueTests = $report->uniqueTestIds();
                                            $testNames = \App\Models\Test::whereIn('id', $uniqueTests)
                                                ->get()
                                                ->map(function($t) { return $t->short_name ?: $t->name; })
                                                ->take(2)
                                                ->implode(', ');
                                            if (count($uniqueTests) > 2) $testNames .= '...';
                                        @endphp
                                        <a href="{{ route('lab-reports.show', $report) }}" style="text-decoration:none; color:var(--accent)">{{ $testNames ?: 'Tests' }}</a>
                                    </td>
                                    <td>
                                        <span class="status {{ $report->isCompleted() ? 'completed' : 'pending' }}">
                                            {{ $report->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="text-align:center; color:var(--gray-400)">No recent tests found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Upcoming Appointments</h3>
                <a href="{{ url('/patients') }}" class="btn btn-outline">View All</a>
            </div>
            <div class="card-body" style="padding:0">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead class="dashboard-table-header">
                            <tr>
                                <th>Patient</th>
                                <th>Time</th>
                                <th>Test</th>
                            </tr>
                        </thead>
                        <tbody class="dashboard-table">
                            <tr><td>Ali Hassan</td><td>10:00 AM</td><td>CBC</td></tr>
                            <tr><td>Ayesha Malik</td><td>10:30 AM</td><td>X-Ray</td></tr>
                            <tr><td>Zain Abbas</td><td>11:00 AM</td><td>Urine Culture</td></tr>
                            <tr><td>Nadia Sheikh</td><td>11:30 AM</td><td>HbA1c</td></tr>
                            <tr><td>Hamza Tariq</td><td>12:00 PM</td><td>Liver Function</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    {{-- Low Stock Alert Widget (R19) --}}
    @if(($lowStockCount ?? 0) > 0)
        <div class="card" style="margin-top:20px;border-left:4px solid {{ ($criticalStockCount ?? 0) > 0 ? '#ef4444' : '#f59e0b' }}">
            <div class="card-header">
                <h3 style="display:flex;align-items:center;gap:8px">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="{{ ($criticalStockCount ?? 0) > 0 ? '#ef4444' : '#f59e0b' }}" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Inventory Alerts
                </h3>
                <a href="{{ route('low-stock.dashboard') }}" class="btn btn-outline">View All Alerts</a>
            </div>
            <div class="card-body">
                <div style="display:flex;gap:24px;align-items:center">
                    <div style="text-align:center;padding:8px 20px;background:rgba(245,158,11,0.1);border-radius:8px">
                        <div style="font-size:28px;font-weight:700;color:#f59e0b">{{ $lowStockCount }}</div>
                        <div style="font-size:12px;color:var(--gray-500)">Low Stock Items</div>
                    </div>
                    @if(($criticalStockCount ?? 0) > 0)
                        <div style="text-align:center;padding:8px 20px;background:rgba(239,68,68,0.1);border-radius:8px">
                            <div style="font-size:28px;font-weight:700;color:#ef4444">{{ $criticalStockCount }}</div>
                            <div style="font-size:12px;color:var(--gray-500)">Critical Items</div>
                        </div>
                    @endif
                    <div style="flex:1;padding-left:16px;border-left:1px solid var(--gray-200)">
                        <p style="margin:0;color:var(--gray-600);font-size:14px">
                            @if(($criticalStockCount ?? 0) > 0)
                                ⚠ <strong style="color:#ef4444">{{ $criticalStockCount }} critical item(s)</strong> need immediate attention.
                            @endif
                            There {{ $lowStockCount === 1 ? 'is' : 'are' }} <strong>{{ $lowStockCount }}</strong> inventory item(s) below minimum stock levels.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Expiry Alert Widget (R20) --}}
    @if(($expiryAlertCount ?? 0) > 0)
        <div class="card" style="margin-top:20px;border-left:4px solid #ef4444">
            <div class="card-header">
                <h3 style="display:flex;align-items:center;gap:8px;color:#ef4444">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Expiry Alerts
                </h3>
                <a href="{{ route('expiry-alerts.dashboard') }}" class="btn btn-outline" style="border-color:#fca5a5;color:#ef4444">View Expiry Alerts</a>
            </div>
            <div class="card-body">
                <div style="display:flex;gap:24px;align-items:center">
                    <div style="text-align:center;padding:8px 20px;background:rgba(239,68,68,0.1);border-radius:8px">
                        <div style="font-size:28px;font-weight:700;color:#ef4444">{{ $expiryAlertCount }}</div>
                        <div style="font-size:12px;color:var(--gray-500)">Expiring / Expired Items</div>
                    </div>
                    <div style="flex:1;padding-left:16px;border-left:1px solid var(--gray-200)">
                        <p style="margin:0;color:var(--gray-600);font-size:14px">
                            ⚠ There are <strong style="color:#ef4444">{{ $expiryAlertCount }}</strong> reagent batches that are expired or expiring soon. Check the expiry dashboard to rotate stock or dispose of expired items.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif

<style>
/* Modern Select Dropdown */
.filter-select {
    min-width: 180px;
    height: 42px;
    padding: 0 16px;
    border: 2px solid var(--gray-200);
    border-radius: 8px;
    background-color: #fff;
    font-size: 0.95rem;
    font-weight: 500;
    color: var(--gray-700);
    cursor: pointer;
    transition: all 0.2s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
}
.filter-select:hover, .filter-select:focus {
    border-color: #8b5cf6;
    outline: none;
    box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
}

/* Vibrant Stat Cards */
.vibrant-card {
    text-decoration: none;
    color: #fff !important;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    min-height: 140px;
}
.vibrant-card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2), 0 8px 16px -8px rgba(0, 0, 0, 0.1);
}
.vibrant-card::before {
    content: '';
    position: absolute;
    top: -25px;
    right: -25px;
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.12);
}
.vibrant-card::after {
    content: '';
    position: absolute;
    bottom: -20px;
    right: 35px;
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}

/* Card Themes — Deeper gradients with more contrast */
.card-indigo { background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%); }
.card-emerald { background: linear-gradient(135deg, #059669 0%, #0d9488 100%); }
.card-amber { background: linear-gradient(135deg, #d97706 0%, #ea580c 100%); }
.card-rose { background: linear-gradient(135deg, #e11d48 0%, #be123c 100%); }
.card-violet { background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%); }

.vc-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
    z-index: 10;
}
.vc-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    backdrop-filter: blur(4px);
    margin-top: 15px; /* Shifted icons downwards as requested */
}
.vc-bottom {
    position: relative;
    z-index: 10;
    margin-top: auto;
}
.vc-value {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.vc-label {
    font-size: 0.9rem;
    font-weight: 600;
    opacity: 0.85;
    margin-top: 8px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    display: block;
}

/* Enhanced Tables */
.dashboard-table-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 2px solid #e2e8f0;
}
.dashboard-table-header th {
    color: #475569;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.85rem;
    padding: 14px 16px;
}
.dashboard-table tbody tr:nth-child(even) {
    background-color: #f8fafc;
}
.dashboard-table tbody tr:hover {
    background-color: #eef2ff;
}
.dashboard-table td {
    padding: 14px 16px;
    font-weight: 500;
    color: #1e293b;
    border-bottom: 1px solid #f1f5f9;
}
</style>

<script>
function toggleRevenue(e) {
    e.preventDefault();
    var h = document.getElementById('revenueHidden');
    var v = document.getElementById('revenueVisible');
    if (h.style.display === 'none') {
        h.style.display = '';
        v.style.display = 'none';
    } else {
        h.style.display = 'none';
        v.style.display = '';
    }
}
function toggleDue(e) {
    e.preventDefault();
    var h = document.getElementById('dueHidden');
    var v = document.getElementById('dueVisible');
    if (h.style.display === 'none') {
        h.style.display = '';
        v.style.display = 'none';
    } else {
        h.style.display = 'none';
        v.style.display = '';
    }
}
</script>
@endsection
