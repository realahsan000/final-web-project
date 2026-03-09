@extends('layouts.app')

@section('title', 'Inventory – Reagents')
@section('breadcrumb', 'Home / Inventory / Reagents')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Inventory</h2>
            <p>Manage reagents, equipment and supplies</p>
        </div>
        <div style="display:flex;gap:8px">
            <a href="{{ route('low-stock.dashboard') }}" class="btn btn-outline" style="display:flex;align-items:center;gap:6px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Low Stock Alerts
                @if($lowStockItems + $criticalItems > 0)
                    <span class="badge" style="background:var(--danger);color:#fff;padding:2px 8px;border-radius:10px;font-size:11px">{{ $lowStockItems + $criticalItems }}</span>
                @endif
            </a>
            <a href="{{ route('expiry-alerts.dashboard') }}" class="btn btn-outline" style="display:flex;align-items:center;gap:6px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Expiry Alerts
            </a>
            <a href="{{ route('reagents.create') }}" class="btn btn-primary">+ Add Reagent</a>
        </div>
    </div>

    {{-- Success / Warning Messages --}}
    @if(session('success'))
        <div style="background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;padding:12px 16px;border-radius:8px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('warning'))
        <div style="background:#fef3c7;border:1px solid #fcd34d;color:#92400e;padding:12px 16px;border-radius:8px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            {{ session('warning') }}
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $totalItems }}</span>
                <span class="stat-label">Total Items</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $normalItems }}</span>
                <span class="stat-label">In Stock</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $lowStockItems }}</span>
                <span class="stat-label">Low Stock</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $criticalItems }}</span>
                <span class="stat-label">Critical</span>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:16px">
        <div class="card-body" style="padding:12px 16px">
            <form method="GET" action="{{ route('reagents.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, code, supplier…" class="form-control" style="max-width:280px;height:38px;padding:0 12px">
                <select name="category" class="form-control" style="max-width:180px;height:38px;padding:0 12px">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-control" style="max-width:150px;height:38px;padding:0 12px">
                    <option value="">All Statuses</option>
                    <option value="Normal" {{ request('status') == 'Normal' ? 'selected' : '' }}>Normal</option>
                    <option value="Low" {{ request('status') == 'Low' ? 'selected' : '' }}>Low</option>
                    <option value="Critical" {{ request('status') == 'Critical' ? 'selected' : '' }}>Critical</option>
                </select>
                <button type="submit" class="btn btn-primary" style="height:38px;padding:0 16px">Filter</button>
                @if(request('search') || request('category') || request('status'))
                    <a href="{{ route('reagents.index') }}" class="btn btn-outline" style="height:38px;padding:0 16px;display:flex;align-items:center">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Reagent Table --}}
    <div class="card">
        <div class="card-header">
            <h3>Inventory Items</h3>
            <div style="display:flex;gap:8px">
                <a href="{{ route('low-stock.report') }}" class="btn btn-outline">Low Stock Report</a>
            </div>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Item Code</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Min Level</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reagents as $reagent)
                            <tr style="{{ $reagent->isCritical() ? 'background:rgba(239,68,68,0.05)' : ($reagent->isLowStock() ? 'background:rgba(245,158,11,0.05)' : '') }}">
                                <td><strong>{{ $reagent->item_code }}</strong></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:6px">
                                        @if($reagent->isCritical())
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                        @elseif($reagent->isLowStock())
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                        @endif
                                        {{ $reagent->name }}
                                    </div>
                                </td>
                                <td>{{ $reagent->category ?? '—' }}</td>
                                <td>
                                    <span style="font-weight:600;{{ $reagent->isCritical() ? 'color:#ef4444' : ($reagent->isLowStock() ? 'color:#f59e0b' : 'color:var(--gray-700)') }}">
                                        {{ number_format($reagent->quantity, 0) }}
                                    </span>
                                </td>
                                <td>{{ $reagent->unit }}</td>
                                <td>{{ number_format($reagent->minimum_level, 0) }}</td>
                                <td>
                                    @if($reagent->stock_status === 'Critical')
                                        <span class="status" style="background:rgba(239,68,68,0.1);color:#ef4444">Critical</span>
                                    @elseif($reagent->stock_status === 'Low')
                                        <span class="status pending">Low Stock</span>
                                    @else
                                        <span class="status completed">Normal</span>
                                    @endif
                                </td>
                                <td style="font-size:12px;color:var(--gray-500)">{{ $reagent->last_updated ? $reagent->last_updated->format('M d, Y') : '—' }}</td>
                                <td>
                                    <div style="display:flex;gap:4px">
                                        <a href="{{ route('reagents.edit', $reagent) }}" class="btn btn-outline" style="padding:4px 10px;font-size:12px">Edit</a>
                                        <form method="POST" action="{{ route('reagents.destroy', $reagent) }}" onsubmit="return confirm('Delete this reagent?')" style="display:inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline" style="padding:4px 10px;font-size:12px;color:#ef4444;border-color:#fca5a5">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" style="text-align:center;color:var(--gray-400);padding:40px">No reagents found. <a href="{{ route('reagents.create') }}">Add your first reagent</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    @if($reagents->hasPages())
        <div style="margin-top:16px;display:flex;justify-content:center">
            {{ $reagents->links() }}
        </div>
    @endif
@endsection
