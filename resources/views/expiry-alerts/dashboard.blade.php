@extends('layouts.app')

@section('title', 'Expiry Alerts')
@section('breadcrumb', 'Home / Inventory / Expiry Alerts')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Expiry Alerts</h2>
            <p>Monitor reagent batch expirations</p>
        </div>
        <div style="display:flex;gap:8px">
            <a href="{{ route('expiry-alerts.report') }}" class="btn btn-outline">View Full Report</a>
            <a href="{{ route('reagents.index') }}" class="btn btn-primary">← Back to Inventory</a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="stats-grid" style="margin-bottom:24px">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $summary['total_expiring'] + $summary['total_critical'] + $summary['total_expired'] }}</span>
                <span class="stat-label">Total Alert Items</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $summary['total_expiring'] }}</span>
                <span class="stat-label">Expiring Soon (≤30 Days)</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon " style="background:rgba(249,115,22,0.1);color:#f97316">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $summary['total_critical'] }}</span>
                <span class="stat-label">Critical Expiry (≤7 Days)</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $summary['total_expired'] }}</span>
                <span class="stat-label">Expired</span>
            </div>
        </div>
    </div>

    {{-- Highlight Boards --}}
    @if($expiredItems->count() > 0)
        <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:12px;padding:20px;margin-bottom:24px">
            <h4 style="color:#991b1b;margin-bottom:16px;display:flex;align-items:center;gap:8px">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                Expired Batches ({{ $expiredItems->count() }})
            </h4>
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));gap:16px">
                @foreach($expiredItems as $batch)
                    <div style="background:#fff;border-radius:8px;padding:16px;box-shadow:0 1px 2px rgba(0,0,0,0.05)">
                        <div style="font-weight:600;font-size:16px;margin-bottom:4px">{{ $batch->reagent->name }}</div>
                        <div style="color:#991b1b;font-size:13px;display:flex;align-items:center;gap:4px;margin-bottom:12px">
                            ⚠ Expired on {{ $batch->expiry_date->format('M d, Y') }} ({{ abs($batch->days_remaining) }} days ago)
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--gray-500)">
                            <span>Batch: {{ $batch->batch_number }}</span>
                            <span>Qty: <span style="font-weight:600;color:var(--gray-700)">{{ number_format($batch->quantity, 0) }} {{ $batch->unit }}</span></span>
                        </div>
                        <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f1f5f9;text-align:right">
                            <a href="{{ route('reagents.edit', $batch->reagent) }}" style="color:var(--primary);text-decoration:none;font-size:13px;font-weight:500">View Reagent →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($criticalItems->count() > 0)
        <div style="background:rgba(249,115,22,0.05);border:1px solid rgba(249,115,22,0.2);border-radius:12px;padding:20px;margin-bottom:24px">
            <h4 style="color:#c2410c;margin-bottom:16px;display:flex;align-items:center;gap:8px">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Critical Expiry (< 7 Days) ({{ $criticalItems->count() }})
            </h4>
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));gap:16px">
                @foreach($criticalItems as $batch)
                    <div style="background:#fff;border-radius:8px;padding:16px;box-shadow:0 1px 2px rgba(0,0,0,0.05)">
                        <div style="font-weight:600;font-size:16px;margin-bottom:4px">{{ $batch->reagent->name }}</div>
                        <div style="color:#c2410c;font-size:13px;display:flex;align-items:center;gap:4px;margin-bottom:12px">
                            ⚠ Expires in {{ $batch->days_remaining }} days ({{ $batch->expiry_date->format('M d, Y') }})
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--gray-500)">
                            <span>Batch: {{ $batch->batch_number }}</span>
                            <span>Qty: <span style="font-weight:600;color:var(--gray-700)">{{ number_format($batch->quantity, 0) }} {{ $batch->unit }}</span></span>
                        </div>
                        <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f1f5f9;text-align:right">
                            <a href="{{ route('reagents.edit', $batch->reagent) }}" style="color:var(--primary);text-decoration:none;font-size:13px;font-weight:500">View Reagent →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- All Expiry Alerts Table --}}
    <div class="card">
        <div class="card-header">
            <h3>All Expiry Alerts ({{ $allAlerts->count() }})</h3>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Reagent Name</th>
                            <th>Batch #</th>
                            <th>Remaining Qty</th>
                            <th>Expiry Date</th>
                            <th>Days Remaining</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allAlerts as $batch)
                            <tr style="{{ $batch->isExpired() ? 'background:rgba(239,68,68,0.05)' : ($batch->isCritical() ? 'background:rgba(249,115,22,0.05)' : '') }}">
                                <td><strong>{{ $batch->reagent->name }}</strong><br><small class="text-muted">{{ $batch->reagent->item_code }}</small></td>
                                <td>{{ $batch->batch_number }}</td>
                                <td><span style="font-weight:600">{{ number_format($batch->quantity, 0) }}</span> {{ $batch->unit }}</td>
                                <td>{{ $batch->expiry_date->format('M d, Y') }}</td>
                                <td style="color:{{ $batch->isExpired() ? '#ef4444' : ($batch->isCritical() ? '#f97316' : '#f59e0b') }}">
                                    @if($batch->isExpired())
                                        Expired {{ abs($batch->days_remaining) }} days ago
                                    @else
                                        {{ $batch->days_remaining }} days
                                    @endif
                                </td>
                                <td>
                                    @if($batch->isExpired())
                                        <span class="status" style="background:rgba(239,68,68,0.1);color:#ef4444">Expired</span>
                                    @elseif($batch->isCritical())
                                        <span class="status" style="background:rgba(249,115,22,0.1);color:#f97316">Critical</span>
                                    @else
                                        <span class="status pending">Expiring Soon</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('reagents.edit', $batch->reagent) }}" class="btn btn-outline" style="padding:4px 10px;font-size:12px">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" style="text-align:center;color:var(--gray-400);padding:40px">No reagents are expiring soon.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
