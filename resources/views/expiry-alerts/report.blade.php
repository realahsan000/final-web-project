@extends('layouts.app')

@section('title', 'Expiry Report')
@section('breadcrumb', 'Home / Inventory / Expiry Report')

@section('content')
    <style>
        @media print {
            .navbar, .sidebar, .page-header, .filter-card, .btn, .no-print { display: none !important; }
            .content-inner { margin: 0 !important; padding: 0 !important; }
            body { background: white !important; }
            .card { border: none !important; box-shadow: none !important; }
            table { width: 100% !important; border-collapse: collapse !important; }
            th, td { border: 1px solid #ddd !important; padding: 8px !important; }
        }
    </style>

    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Expiry Report</h2>
            <p>Detailed report of all batch expirations</p>
        </div>
        <div style="display:flex;gap:8px">
            <button onclick="window.print()" class="btn btn-outline" style="display:flex;align-items:center;gap:6px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Print Report
            </button>
            <a href="{{ route('expiry-alerts.dashboard') }}" class="btn btn-outline">← Alerts Dashboard</a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card filter-card" style="margin-bottom:16px">
        <div class="card-body" style="padding:12px 16px">
            <form method="GET" action="{{ route('expiry-alerts.report') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                <select name="status" class="form-control" style="max-width:200px;height:38px;padding:0 12px">
                    <option value="">All Alerts (Expiring + Expired)</option>
                    <option value="Expiring Soon" {{ request('status') == 'Expiring Soon' ? 'selected' : '' }}>Expiring Soon (≤30 Days)</option>
                    <option value="Critical" {{ request('status') == 'Critical' ? 'selected' : '' }}>Critical (≤7 Days)</option>
                    <option value="Expired" {{ request('status') == 'Expired' ? 'selected' : '' }}>Expired</option>
                    <option value="Valid" {{ request('status') == 'Valid' ? 'selected' : '' }}>Valid (>30 Days)</option>
                </select>

                <select name="reagent_id" class="form-control" style="max-width:200px;height:38px;padding:0 12px">
                    <option value="">All Reagents</option>
                    @foreach($reagents as $r)
                        <option value="{{ $r->id }}" {{ request('reagent_id') == $r->id ? 'selected' : '' }}>{{ $r->name }} ({{ $r->item_code }})</option>
                    @endforeach
                </select>

                <select name="supplier" class="form-control" style="max-width:200px;height:38px;padding:0 12px">
                    <option value="">All Suppliers</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier }}" {{ request('supplier') == $supplier ? 'selected' : '' }}>{{ $supplier }}</option>
                    @endforeach
                </select>

                <div style="display:flex;align-items:center;gap:6px">
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control" style="max-width:140px;height:38px;padding:0 12px">
                    <span style="color:var(--gray-500)">-</span>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control" style="max-width:140px;height:38px;padding:0 12px">
                </div>

                <button type="submit" class="btn btn-primary" style="height:38px;padding:0 16px">Filter</button>
                @if(request()->anyFilled(['status','supplier','reagent_id','from_date','to_date']))
                    <a href="{{ route('expiry-alerts.report') }}" class="btn btn-outline" style="height:38px;padding:0 16px;display:flex;align-items:center">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Report Summary Stats --}}
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:24px">
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:20px;text-align:center">
            <div style="font-size:24px;font-weight:700;color:var(--gray-800)">{{ $totalResults }}</div>
            <div style="font-size:13px;color:var(--gray-500)">Total Items Found</div>
        </div>
        <div style="background:rgba(239,68,68,0.05);border:1px solid rgba(239,68,68,0.2);border-radius:8px;padding:20px;text-align:center">
            <div style="font-size:24px;font-weight:700;color:#ef4444">{{ $summary['total_expired'] ?? 0 }}</div>
            <div style="font-size:13px;color:#ef4444">Expired Items</div>
        </div>
        <div style="background:#fffbf1;border:1px solid #fef3c7;border-radius:8px;padding:20px;text-align:center">
            <div style="font-size:24px;font-weight:700;color:#f59e0b">{{ $summary['total_expiring'] + $summary['total_critical'] }}</div>
            <div style="font-size:13px;color:#f59e0b">Expiring / Critical</div>
        </div>
    </div>

    {{-- Report Table --}}
    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3>Batch Expiry Report</h3>
            <span style="font-size:12px;color:var(--gray-500)">Generated: {{ now()->format('M d, Y h:i A') }}</span>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item Code</th>
                            <th>Reagent Name</th>
                            <th>Batch #</th>
                            <th>Supplier</th>
                            <th>Quantity</th>
                            <th>Expiry Date</th>
                            <th>Days Remaining</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $batch)
                            <tr style="{{ $batch->isExpired() ? 'background:rgba(239,68,68,0.05)' : ($batch->isCritical() ? 'background:rgba(249,115,22,0.05)' : '') }}">
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $batch->reagent->item_code }}</strong></td>
                                <td>{{ $batch->reagent->name }}</td>
                                <td>{{ $batch->batch_number }}</td>
                                <td>{{ $batch->supplier ?? $batch->reagent->supplier ?? '—' }}</td>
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
                                    @elseif($batch->isExpiringSoon())
                                        <span class="status pending">Expiring Soon</span>
                                    @else
                                        <span class="status completed">Valid</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" style="text-align:center;color:var(--gray-400);padding:40px">No matching records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
