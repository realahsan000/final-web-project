@extends('layouts.app')

@section('title', 'Low Stock Report')
@section('breadcrumb', 'Home / Inventory / Low Stock Report')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Low Stock Report</h2>
            <p>Detailed report of all low inventory items</p>
        </div>
        <div style="display:flex;gap:8px">
            <button onclick="window.print()" class="btn btn-outline" style="display:flex;align-items:center;gap:6px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print Report
            </button>
            <a href="{{ route('low-stock.dashboard') }}" class="btn btn-outline">← Alerts Dashboard</a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:16px">
        <div class="card-body" style="padding:12px 16px">
            <form method="GET" action="{{ route('low-stock.report') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                <select name="category" class="form-control" style="max-width:180px;height:38px;padding:0 12px">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ ($filters['category'] ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <select name="supplier" class="form-control" style="max-width:180px;height:38px;padding:0 12px">
                    <option value="">All Suppliers</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup }}" {{ ($filters['supplier'] ?? '') == $sup ? 'selected' : '' }}>{{ $sup }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control" style="max-width:160px;height:38px;padding:0 12px" placeholder="From Date">
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control" style="max-width:160px;height:38px;padding:0 12px" placeholder="To Date">
                <button type="submit" class="btn btn-primary" style="height:38px;padding:0 16px">Filter</button>
                @if(!empty(array_filter($filters)))
                    <a href="{{ route('low-stock.report') }}" class="btn btn-outline" style="height:38px;padding:0 16px;display:flex;align-items:center">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Report Summary --}}
    <div style="display:flex;gap:16px;margin-bottom:16px">
        <div style="background:var(--gray-50);border:1px solid var(--gray-200);border-radius:8px;padding:12px 20px;flex:1;text-align:center">
            <div style="font-size:24px;font-weight:700;color:var(--gray-800)">{{ $items->count() }}</div>
            <div style="font-size:13px;color:var(--gray-500)">Total Low Stock Items</div>
        </div>
        <div style="background:rgba(239,68,68,0.05);border:1px solid rgba(239,68,68,0.2);border-radius:8px;padding:12px 20px;flex:1;text-align:center">
            <div style="font-size:24px;font-weight:700;color:#ef4444">{{ $items->where('stock_status', 'Critical')->count() }}</div>
            <div style="font-size:13px;color:var(--gray-500)">Critical Items</div>
        </div>
        <div style="background:rgba(245,158,11,0.05);border:1px solid rgba(245,158,11,0.2);border-radius:8px;padding:12px 20px;flex:1;text-align:center">
            <div style="font-size:24px;font-weight:700;color:#f59e0b">{{ $items->where('stock_status', 'Low')->count() }}</div>
            <div style="font-size:13px;color:var(--gray-500)">Low Stock Items</div>
        </div>
    </div>

    {{-- Report Table --}}
    <div class="card">
        <div class="card-header">
            <h3>Low Stock Items Report</h3>
            <span style="font-size:13px;color:var(--gray-500)">Generated: {{ now()->format('M d, Y h:i A') }}</span>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item Code</th>
                            <th>Reagent Name</th>
                            <th>Category</th>
                            <th>Supplier</th>
                            <th>Current Qty</th>
                            <th>Min Level</th>
                            <th>Deficit</th>
                            <th>Status</th>
                            <th>Last Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                            <tr style="{{ $item->isCritical() ? 'background:rgba(239,68,68,0.05)' : '' }}">
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $item->item_code }}</strong></td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->category ?? '—' }}</td>
                                <td>{{ $item->supplier ?? '—' }}</td>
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
                            </tr>
                        @empty
                            <tr><td colspan="10" style="text-align:center;color:var(--gray-400);padding:40px">No low stock items found matching your filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<style>
    @@media print {
        .sidebar, .topbar, .page-header, .card:first-of-type { display: none !important; }
        .main-wrapper { margin-left: 0 !important; }
        .content { padding: 0 !important; }
    }
</style>
@endsection
