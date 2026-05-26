@extends('layouts.app')

@section('title', 'Finance Hub')
@section('breadcrumb', 'Home / Finance Hub')

@section('content')
    <style>
        /* ── Finance Hub Custom Styles ─────────────────── */
        .fh-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }
        .fh-page-header h2 {
            font-size: 1.8rem;
            font-weight: 900;
            background: linear-gradient(135deg, #0ea5e9, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
            margin: 0;
        }
        .fh-page-header p {
            color: #64748b;
            font-size: 0.9rem;
            margin: 4px 0 0 0;
            font-weight: 500;
        }
        .fh-filter-select {
            min-width: 200px;
            height: 44px;
            padding: 0 16px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            background: #fff;
            font-weight: 600;
            font-size: 0.9rem;
            color: #1e293b;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .fh-filter-select:focus {
            border-color: #6366f1;
            outline: none;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }

        /* ── Stat Cards Row ─────────────────────── */
        .fh-stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }
        .fh-stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            transition: transform 0.25s cubic-bezier(0.4,0,0.2,1), box-shadow 0.25s;
        }
        .fh-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.08);
        }
        .fh-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }
        .fh-stat-card.revenue::before { background: linear-gradient(90deg, #10b981, #34d399); }
        .fh-stat-card.due::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
        .fh-stat-card.invoices::before { background: linear-gradient(90deg, #6366f1, #818cf8); }

        .fh-stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .fh-stat-icon svg { width: 26px; height: 26px; }
        .fh-stat-icon.revenue { background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #16a34a; }
        .fh-stat-icon.due { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706; }
        .fh-stat-icon.invoices { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4f46e5; }

        .fh-stat-value {
            font-size: 1.8rem;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.5px;
            line-height: 1.1;
            margin-bottom: 4px;
        }
        .fh-stat-label {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #94a3b8;
        }

        /* ── Revenue vs Due Progress Bar ─────────── */
        .fh-progress-section {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        }
        .fh-progress-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .fh-progress-title h3 {
            font-size: 1rem;
            font-weight: 800;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .fh-progress-bar-wrap {
            height: 14px;
            background: #f1f5f9;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }
        .fh-progress-bar-fill {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, #10b981, #34d399);
            transition: width 0.8s cubic-bezier(0.4,0,0.2,1);
            position: relative;
        }
        .fh-progress-bar-fill::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 40px;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3));
        }
        .fh-progress-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .fh-progress-collected { color: #16a34a; }
        .fh-progress-due { color: #dc2626; }

        /* ── Data Tables Section ─────────────────── */
        .fh-tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
            gap: 24px;
        }
        .fh-table-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            transition: box-shadow 0.25s;
        }
        .fh-table-card:hover {
            box-shadow: 0 8px 28px rgba(0,0,0,0.07);
        }
        .fh-table-header {
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: 0.3px;
        }
        .fh-table-header .fh-th-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }
        .fh-table-header.pending { background: linear-gradient(135deg, #fefce8, #fef9c3); color: #854d0e; }
        .fh-table-header.pending .fh-th-icon { background: rgba(234,179,8,0.15); }
        .fh-table-header.payment { background: linear-gradient(135deg, #fef2f2, #fee2e2); color: #991b1b; }
        .fh-table-header.payment .fh-th-icon { background: rgba(239,68,68,0.12); }
        .fh-table-header.paid { background: linear-gradient(135deg, #f0fdf4, #dcfce7); color: #166534; }
        .fh-table-header.paid .fh-th-icon { background: rgba(34,197,94,0.15); }

        .fh-table-body { padding: 0; }
        .fh-table-body table { width: 100%; border-collapse: collapse; }
        .fh-table-body thead th {
            padding: 12px 18px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            text-align: left;
        }
        .fh-table-body tbody tr {
            transition: background-color 0.15s;
            border-bottom: 1px solid #f1f5f9;
        }
        .fh-table-body tbody tr:hover {
            background-color: #f8fafc;
        }
        .fh-table-body tbody td {
            padding: 14px 18px;
            font-size: 0.88rem;
            color: #334155;
            font-weight: 500;
        }
        .fh-table-body tbody tr:last-child {
            border-bottom: none;
        }

        /* ── Badges / Pills ─────────────────────── */
        .fh-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .fh-badge.pending { background: #fef3c7; color: #92400e; }
        .fh-badge.paid { background: #dcfce7; color: #166534; }
        .fh-badge.due { background: #fee2e2; color: #991b1b; }

        .fh-report-link {
            text-decoration: none;
            font-weight: 700;
            color: #3b82f6;
            transition: color 0.15s;
        }
        .fh-report-link:hover { color: #1d4ed8; }

        .fh-patient-name {
            font-size: 0.78rem;
            color: #94a3b8;
            font-weight: 500;
            margin-top: 2px;
        }

        /* ── Action Form (Payment Due) ──────────── */
        .fh-action-form {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .fh-action-row {
            display: flex;
            gap: 6px;
        }
        .fh-action-input {
            width: 100%;
            font-size: 0.82rem;
            padding: 6px 10px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-weight: 600;
            transition: border-color 0.2s;
            background: #fafafa;
        }
        .fh-action-input:focus {
            border-color: #6366f1;
            outline: none;
            box-shadow: 0 0 0 2px rgba(99,102,241,0.1);
            background: #fff;
        }
        .fh-action-btn {
            padding: 6px 14px;
            font-size: 0.78rem;
            font-weight: 700;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #fff;
            box-shadow: 0 2px 6px rgba(79,70,229,0.2);
        }
        .fh-action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }

        .fh-empty-state {
            text-align: center;
            padding: 32px 16px;
            color: #94a3b8;
            font-size: 0.9rem;
        }
        .fh-empty-state .fh-empty-icon {
            font-size: 2rem;
            margin-bottom: 8px;
            display: block;
        }

        .fh-amount-total { font-size: 0.78rem; color: #64748b; }
        .fh-amount-due { font-weight: 700; color: #dc2626; }
        .fh-amount-paid { font-weight: 700; color: #16a34a; font-size: 1rem; }
    </style>

    <div class="fh-page-header">
        <div>
            <h2>💰 Finance Hub</h2>
            <p>Manage invoices and patient billing for <strong>{{ $filter == 'this_month' ? 'This Month' : ucwords(str_replace('_', ' ', $filter)) }}</strong></p>
        </div>
        <form id="filterForm" method="GET" action="{{ route('billing') }}">
            <select name="filter" class="fh-filter-select" onchange="document.getElementById('filterForm').submit();">
                <option value="today" {{ $filter == 'today' ? 'selected' : '' }}>📅 Today</option>
                <option value="yesterday" {{ $filter == 'yesterday' ? 'selected' : '' }}>📅 Yesterday</option>
                <option value="this_week" {{ $filter == 'this_week' ? 'selected' : '' }}>📆 This Week</option>
                <option value="last_week" {{ $filter == 'last_week' ? 'selected' : '' }}>📆 Last Week</option>
                <option value="this_month" {{ $filter == 'this_month' ? 'selected' : '' }}>🗓️ This Month</option>
                <option value="last_month" {{ $filter == 'last_month' ? 'selected' : '' }}>🗓️ Last Month</option>
                <option value="this_year" {{ $filter == 'this_year' ? 'selected' : '' }}>📊 Annual (This Year)</option>
            </select>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:16px; border-radius:12px; border: 1px solid #86efac; background: #f0fdf4; color: #166534; padding: 14px 18px; font-weight: 600;">✅ {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:16px; border-radius:12px;">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ═══════ Stat Cards ═══════ --}}
    <div class="fh-stats-row">
        <div class="fh-stat-card revenue">
            <div class="fh-stat-icon revenue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
            </div>
            <div class="fh-stat-value">₨ {{ number_format($totalRevenue) }}</div>
            <div class="fh-stat-label">Collected Revenue</div>
        </div>

        <div class="fh-stat-card due">
            <div class="fh-stat-icon due">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="fh-stat-value" style="color:#d97706;">₨ {{ number_format($dueAmount) }}</div>
            <div class="fh-stat-label">Total Outstanding Due</div>
        </div>

        <div class="fh-stat-card invoices">
            <div class="fh-stat-icon invoices">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            </div>
            <div class="fh-stat-value">{{ number_format($totalInvoicesCount) }}</div>
            <div class="fh-stat-label">Invoices Created</div>
        </div>
    </div>

    {{-- ═══════ Revenue vs Due Progress ═══════ --}}
    @php
        $grandTotal = $totalRevenue + $dueAmount;
        $collectedPct = $grandTotal > 0 ? round(($totalRevenue / $grandTotal) * 100, 1) : 100;
    @endphp
    <div class="fh-progress-section">
        <div class="fh-progress-title">
            <h3>📊 Collection Ratio</h3>
            <span style="font-size:0.85rem; font-weight:800; color: {{ $collectedPct >= 80 ? '#16a34a' : ($collectedPct >= 50 ? '#d97706' : '#dc2626') }};">{{ $collectedPct }}% Collected</span>
        </div>
        <div class="fh-progress-bar-wrap">
            <div class="fh-progress-bar-fill" style="width: {{ $collectedPct }}%;"></div>
        </div>
        <div class="fh-progress-labels">
            <span class="fh-progress-collected">✅ Collected: ₨ {{ number_format($totalRevenue) }}</span>
            <span class="fh-progress-due">⏳ Outstanding: ₨ {{ number_format($dueAmount) }}</span>
        </div>
    </div>

    {{-- ═══════ Data Tables ═══════ --}}
    <div class="fh-tables-grid">

        {{-- Table 1: Tests Pending --}}
        <div class="fh-table-card">
            <div class="fh-table-header pending">
                <span class="fh-th-icon">⏳</span>
                Tests Pending
            </div>
            <div class="fh-table-body">
                <table>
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
                                <td><a href="{{ route('lab-reports.show', $report) }}" class="fh-report-link">{{ $report->report_number }}</a></td>
                                <td>{{ $report->patient?->name }}</td>
                                <td><span class="fh-badge pending">⏳ Awaiting</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="fh-empty-state"><span class="fh-empty-icon">🎉</span>No pending tests!</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Table 2: Payment Due --}}
        <div class="fh-table-card">
            <div class="fh-table-header payment">
                <span class="fh-th-icon">💸</span>
                Payment Due
            </div>
            <div class="fh-table-body">
                <table>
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
                                    <a href="{{ route('lab-reports.show', $report) }}" class="fh-report-link">{{ $report->report_number }}</a>
                                    <div class="fh-patient-name">{{ $report->patient?->name }}</div>
                                </td>
                                <td>
                                    <div class="fh-amount-total">Total: ₨ {{ $report->total_amount }}</div>
                                    <div class="fh-amount-due">Due: ₨ {{ $report->total_amount - $report->paid_amount }}</div>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('billing.update', $report) }}" class="fh-action-form">
                                        @csrf
                                        @method('PUT')
                                        <div class="fh-action-row">
                                            <input type="number" name="total_amount" value="{{ floatval($report->total_amount) }}" placeholder="Total" required class="fh-action-input">
                                            <input type="number" name="paid_amount" value="{{ floatval($report->paid_amount) }}" placeholder="Paid" required class="fh-action-input">
                                        </div>
                                        <button type="submit" class="fh-action-btn">💳 Update Bill</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="fh-empty-state"><span class="fh-empty-icon">✨</span>No pending payments!</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Table 3: Recent Paid --}}
        <div class="fh-table-card">
            <div class="fh-table-header paid">
                <span class="fh-th-icon">✅</span>
                Recent Invoices (Paid)
            </div>
            <div class="fh-table-body">
                <table>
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
                                    <a href="{{ route('lab-reports.show', $report) }}" class="fh-report-link">{{ $report->report_number }}</a>
                                    <div class="fh-patient-name">{{ $report->patient?->name }}</div>
                                </td>
                                <td><span class="fh-amount-paid">₨ {{ number_format($report->paid_amount) }}</span></td>
                                <td><span class="fh-badge paid">✅ Paid</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="fh-empty-state"><span class="fh-empty-icon">📭</span>No paid invoices found.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
