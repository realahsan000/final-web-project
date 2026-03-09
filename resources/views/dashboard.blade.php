@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Home / Dashboard')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
        <div>
            <h2>Dashboard</h2>
            <p>Overview of lab operations for <strong>{{ $filter === 'today' ? 'Today' : ucwords(str_replace('_', ' ', $filter)) }}</strong></p>
        </div>
        <form id="filterForm" method="GET" action="{{ route('dashboard') }}">
            <select name="filter" class="form-control" onchange="document.getElementById('filterForm').submit();" style="min-width: 180px; height: 42px; padding: 0 12px;">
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

    {{-- Stat Cards --}}
    <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
        <a href="{{ route('patients.index') }}" class="stat-card" style="text-decoration:none; color:inherit; display:flex">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ number_format($totalPatients) }}</span>
                <span class="stat-label">Total Patients</span>
            </div>
        </a>
        <a href="{{ route('lab-reports.index') }}" class="stat-card" style="text-decoration:none; color:inherit; display:flex">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 3h6v11l-3 3-3-3V3z"/><path d="M6 21h12"/><path d="M6 21l3-6"/><path d="M18 21l-3-6"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ number_format($testsInPeriod) }}</span>
                <span class="stat-label">Tests {{ ucwords(str_replace('_', ' ', $filter)) }}</span>
            </div>
        </a>
        <a href="{{ route('lab-reports.index', ['status' => 'Pending']) }}" class="stat-card" style="text-decoration:none; color:inherit; display:flex">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ number_format($pendingReports) }}</span>
                <span class="stat-label">Pending Reports</span>
            </div>
        </a>
        <a href="{{ route('invoices.index') }}" class="stat-card" style="text-decoration:none; color:inherit; display:flex">
            <div class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">₨ {{ number_format($revenueInPeriod) }}</span>
                <span class="stat-label">Revenue {{ ucwords(str_replace('_', ' ', $filter)) }}</span>
            </div>
        </a>
        <a href="{{ route('invoices.index') }}" class="stat-card" style="text-decoration:none; color:inherit; display:flex">
            <div class="stat-icon" style="color:#eab308; background:rgba(234, 179, 8, 0.1);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value" style="color:#eab308">₨ {{ number_format($dueAmount) }}</span>
                <span class="stat-label">Due Amount</span>
            </div>
        </a>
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
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Test</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentReports as $report)
                                <tr>
                                    <td>{{ $report->patient?->name ?? 'Unknown' }}</td>
                                    <td>
                                        @php
                                            $uniqueTests = $report->uniqueTestIds();
                                            $testNames = \App\Models\Test::whereIn('id', $uniqueTests)->pluck('short_name')->take(2)->implode(', ');
                                            if (count($uniqueTests) > 2) $testNames .= '...';
                                        @endphp
                                        <a href="{{ route('lab-reports.show', $report) }}" style="text-decoration:none; color:var(--primary)">{{ $testNames ?: 'Tests' }}</a>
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
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Time</th>
                                <th>Test</th>
                            </tr>
                        </thead>
                        <tbody>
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
@endsection
