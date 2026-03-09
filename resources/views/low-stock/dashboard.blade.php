@extends('layouts.app')

@section('title', 'Low Stock Alerts')
@section('breadcrumb', 'Home / Inventory / Low Stock Alerts')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Low Stock Alerts</h2>
            <p>Monitor reagent inventory levels and critical shortages</p>
        </div>
        <div style="display:flex;gap:8px">
            <a href="{{ route('low-stock.report') }}" class="btn btn-outline">View Full Report</a>
            <a href="{{ route('reagents.index') }}" class="btn btn-primary">← Back to Inventory</a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $summary['total_items'] }}</span>
                <span class="stat-label">Total Items</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $summary['low_stock_count'] }}</span>
                <span class="stat-label">Low Stock Items</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $summary['critical_count'] }}</span>
                <span class="stat-label">Critical Items</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $summary['normal_count'] }}</span>
                <span class="stat-label">Normal Stock</span>
            </div>
        </div>
    </div>

    {{-- Critical Items Alert --}}
    @if($criticalItems->count() > 0)
        <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:10px;padding:16px 20px;margin-bottom:20px">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <strong style="color:#991b1b;font-size:16px">Critical Stock Alerts ({{ $criticalItems->count() }})</strong>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:12px">
                @foreach($criticalItems as $item)
                    <div style="background:white;border-radius:8px;padding:12px 16px;border-left:4px solid #ef4444">
                        <div style="font-weight:600;color:var(--gray-800);margin-bottom:4px">{{ $item->name }}</div>
                        <div style="font-size:13px;color:var(--gray-600)">
                            ⚠ Only <strong style="color:#ef4444">{{ number_format($item->quantity, 0) }} {{ $item->unit }}</strong> left
                            (Min: {{ number_format($item->minimum_level, 0) }})
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
                            <span style="font-size:12px;color:var(--gray-400)">{{ $item->item_code }}</span>
                            <a href="{{ route('reagents.edit', $item) }}" style="font-size:12px;color:var(--primary);text-decoration:none">Update Stock →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Low Stock Items Table --}}
    <div class="card">
        <div class="card-header">
            <h3>All Low Stock Items ({{ $lowStockItems->count() }})</h3>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Item Code</th>
                            <th>Reagent Name</th>
                            <th>Category</th>
                            <th>Remaining</th>
                            <th>Min Required</th>
                            <th>Deficit</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockItems as $item)
                            <tr style="{{ $item->isCritical() ? 'background:rgba(239,68,68,0.05)' : 'background:rgba(245,158,11,0.05)' }}">
                                <td><strong>{{ $item->item_code }}</strong></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:6px">
                                        @if($item->isCritical())
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                        @else
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                        @endif
                                        {{ $item->name }}
                                    </div>
                                </td>
                                <td>{{ $item->category ?? '—' }}</td>
                                <td style="font-weight:600;color:{{ $item->isCritical() ? '#ef4444' : '#f59e0b' }}">{{ number_format($item->quantity, 0) }} {{ $item->unit }}</td>
                                <td>{{ number_format($item->minimum_level, 0) }} {{ $item->unit }}</td>
                                <td style="font-weight:600;color:#ef4444">{{ number_format($item->stock_deficit, 0) }} {{ $item->unit }}</td>
                                <td>
                                    @if($item->isCritical())
                                        <span class="status" style="background:rgba(239,68,68,0.1);color:#ef4444">Critical</span>
                                    @else
                                        <span class="status pending">Low</span>
                                    @endif
                                </td>
                                <td style="font-size:12px;color:var(--gray-500)">{{ $item->last_updated ? $item->last_updated->format('M d, Y') : '—' }}</td>
                                <td>
                                    <a href="{{ route('reagents.edit', $item) }}" class="btn btn-outline" style="padding:4px 10px;font-size:12px">Update</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" style="text-align:center;color:var(--gray-400);padding:40px">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--gray-300);margin-bottom:8px"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <br>All stock levels are normal. No alerts at this time.
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recently Updated --}}
    @if($summary['recently_updated']->count() > 0)
        <div class="card" style="margin-top:20px">
            <div class="card-header"><h3>Recently Updated Items</h3></div>
            <div class="card-body" style="padding:0">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($summary['recently_updated'] as $item)
                                <tr>
                                    <td><a href="{{ route('reagents.edit', $item) }}" style="text-decoration:none;color:var(--primary)">{{ $item->name }}</a></td>
                                    <td>{{ number_format($item->quantity, 0) }} {{ $item->unit }}</td>
                                    <td>
                                        @if($item->stock_status === 'Critical')
                                            <span class="status" style="background:rgba(239,68,68,0.1);color:#ef4444">Critical</span>
                                        @elseif($item->stock_status === 'Low')
                                            <span class="status pending">Low</span>
                                        @else
                                            <span class="status completed">Normal</span>
                                        @endif
                                    </td>
                                    <td style="font-size:12px;color:var(--gray-500)">{{ $item->last_updated->format('M d, Y h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
