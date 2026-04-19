@extends('layouts.app')

@section('title', 'Billing')
@section('breadcrumb', 'Home / Billing')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
        <div>
            <h2>Billing & Ledger</h2>
            <p>Manage invoices and patient reports for <strong>{{ $filter == 'this_month' ? 'This Month' : ucwords(str_replace('_', ' ', $filter)) }}</strong></p>
        </div>
        <form id="filterForm" method="GET" action="{{ route('billing') }}">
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

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:16px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:16px;">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">₨ {{ number_format($totalRevenue) }}</span>
                <span class="stat-label">Collected Revenue</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value" style="color:#eab308">₨ {{ number_format($dueAmount) }}</span>
                <span class="stat-label">Total Outbound Due</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ number_format($totalInvoicesCount) }}</span>
                <span class="stat-label">Invoices Created</span>
            </div>
        </div>
    </div>

    <div class="grid-3" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 24px; margin-top: 24px;">
        
        <!-- Table 1: Tests Pending -->
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #fffbeb, #fef3c7); color: #92400e; border-bottom: 1px solid #fde68a;">
                <h3 style="margin:0; color: #92400e;">⏳ Tests Pending</h3>
            </div>
            <div class="card-body" style="padding:0">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Report #</th>
                                <th>Patient</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($testsPending as $report)
                                <tr>
                                    <td><a href="{{ route('lab-reports.show', $report) }}" style="text-decoration:none;">{{ $report->report_number }}</a></td>
                                    <td>{{ $report->patient?->name }}</td>
                                    <td><span class="status pending" style="background:#fef3c7;color:#d97706;padding:4px 8px;border-radius:12px;font-size:11px;font-weight:600">Awaiting Results</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="text-align:center;color:var(--gray-400)">No pending tests.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Table 2: Payment Due (Interactive) -->
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #fef2f2, #fee2e2); color: #991b1b; border-bottom: 1px solid #fecaca;">
                <h3 style="margin:0; color: #991b1b;">💰 Payment Due</h3>
            </div>
            <div class="card-body" style="padding:0">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Report #</th>
                                <th>Due / Total</th>
                                <th style="width: 35%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paymentDue as $report)
                                <tr>
                                    <td>
                                        <a href="{{ route('lab-reports.show', $report) }}" style="text-decoration:none;">{{ $report->report_number }}</a><br>
                                        <small style="color:var(--gray-500)">{{ $report->patient?->name }}</small>
                                    </td>
                                    <td>
                                        <div style="font-size:12px; color:var(--gray-500)">Total: ₨ {{ $report->total_amount }}</div>
                                        <div style="font-weight:600; color:#eab308">Due: ₨ {{ $report->total_amount - $report->paid_amount }}</div>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('billing.update', $report) }}" style="display:flex;gap:4px;flex-direction:column">
                                            @csrf
                                            @method('PUT')
                                            <div style="display:flex; gap:4px;">
                                                <input type="number" name="total_amount" value="{{ floatval($report->total_amount) }}" placeholder="Total" required style="width:100%;font-size:12px;padding:4px;">
                                                <input type="number" name="paid_amount" value="{{ floatval($report->paid_amount) }}" placeholder="Paid" required style="width:100%;font-size:12px;padding:4px;">
                                            </div>
                                            <button type="submit" class="btn btn-primary" style="padding:4px 8px;font-size:11px;">Update Bill</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="text-align:center;color:var(--gray-400)">No pending payments matching filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Table 3: Recent Paid Invoices -->
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); color: #166534; border-bottom: 1px solid #bbf7d0;">
                <h3 style="margin:0; color: #166534;">✅ Recent Invoices (Paid)</h3>
            </div>
            <div class="card-body" style="padding:0">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Patient / Report</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPaid as $report)
                                <tr>
                                    <td>
                                        <a href="{{ route('lab-reports.show', $report) }}" style="text-decoration:none;">{{ $report->report_number }}</a><br>
                                        <small style="color:var(--gray-500)">{{ $report->patient?->name }}</small>
                                    </td>
                                    <td style="font-weight:600; color:#155724">₨ {{ number_format($report->paid_amount) }}</td>
                                    <td><span class="status completed" style="background:#dcfce7;color:#15803d;padding:4px 8px;border-radius:12px;font-size:11px;font-weight:600">Paid</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="text-align:center;color:var(--gray-400)">No paid invoices found matching filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
