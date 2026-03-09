@extends('layouts.app')

@section('title', 'Stock Movement History')
@section('breadcrumb', 'Home / Inventory / Stock Movements')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <div>
            <h2 style="margin:0;font-size:24px;font-weight:600;color:var(--gray-900)">Stock Movement History</h2>
            <p style="margin:4px 0 0;color:var(--gray-500)">View detailed logs of reagent usage, additions, and adjustments.</p>
        </div>
        <div style="display:flex;gap:8px">
            <a href="{{ route('reagents.index') }}" class="btn btn-outline" style="border:1px solid var(--gray-300);background:#fff;color:var(--gray-700);padding:8px 16px;border-radius:6px;text-decoration:none;font-weight:500;">
                Return to Inventory
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card" style="background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.1);margin-bottom:24px;">
        <div class="card-body" style="padding:16px;">
            <form method="GET" action="{{ route('stock-movements.index') }}" style="display:flex;gap:16px;align-items:flex-end;flex-wrap:wrap">
                <div style="flex:1;min-width:200px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Reagent</label>
                    <select name="reagent_id" class="form-control" style="width:100%;height:40px;border:1px solid var(--gray-300);border-radius:6px;padding:0 12px;background:#fff;">
                        <option value="">All Reagents</option>
                        @foreach($reagents as $r)
                            <option value="{{ $r->id }}" {{ request('reagent_id') == $r->id ? 'selected' : '' }}>{{ $r->name }} ({{ $r->item_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1;min-width:150px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Movement Type</label>
                    <select name="movement_type" class="form-control" style="width:100%;height:40px;border:1px solid var(--gray-300);border-radius:6px;padding:0 12px;background:#fff;">
                        <option value="">All Types</option>
                        <option value="Stock In" {{ request('movement_type') == 'Stock In' ? 'selected' : '' }}>Stock In</option>
                        <option value="Usage" {{ request('movement_type') == 'Usage' ? 'selected' : '' }}>Usage</option>
                        <option value="Adjustment" {{ request('movement_type') == 'Adjustment' ? 'selected' : '' }}>Adjustment</option>
                    </select>
                </div>
                <div style="flex:1;min-width:150px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Start Date</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control" style="width:100%;height:40px;border:1px solid var(--gray-300);border-radius:6px;padding:0 12px;">
                </div>
                <div style="flex:1;min-width:150px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">End Date</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control" style="width:100%;height:40px;border:1px solid var(--gray-300);border-radius:6px;padding:0 12px;">
                </div>
                <div>
                    <button type="submit" class="btn" style="background:var(--primary);color:#fff;border:none;padding:0 20px;height:40px;border-radius:6px;font-weight:500;">Filter</button>
                    @if(request()->anyFilled(['reagent_id', 'movement_type', 'start_date', 'end_date']))
                        <a href="{{ route('stock-movements.index') }}" class="btn" style="background:#f3f4f6;color:var(--gray-700);border:1px solid var(--gray-300);padding:8px 16px;height:40px;border-radius:6px;font-weight:500;text-decoration:none;display:inline-flex;align-items:center;margin-left:8px;">Clear</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- History Table --}}
    <div class="card" style="background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.1);overflow:hidden;">
        <div class="card-body" style="padding:0">
            <div class="table-responsive">
                <table class="table" style="width:100%;border-collapse:collapse;margin:0;">
                    <thead style="background:#f9fafb;border-bottom:1px solid var(--gray-200);">
                        <tr>
                            <th style="padding:16px;text-align:left;font-weight:600;font-size:13px;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.5px;">Date & Time</th>
                            <th style="padding:16px;text-align:left;font-weight:600;font-size:13px;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.5px;">Reagent</th>
                            <th style="padding:16px;text-align:left;font-weight:600;font-size:13px;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.5px;">Batch</th>
                            <th style="padding:16px;text-align:left;font-weight:600;font-size:13px;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.5px;">Type</th>
                            <th style="padding:16px;text-align:right;font-weight:600;font-size:13px;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.5px;">Quantity</th>
                            <th style="padding:16px;text-align:left;font-weight:600;font-size:13px;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.5px;">User</th>
                            <th style="padding:16px;text-align:left;font-weight:600;font-size:13px;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.5px;">Reference / Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $movement)
                            <tr style="border-bottom:1px solid var(--gray-100);">
                                <td style="padding:16px;color:var(--gray-700);">
                                    <div style="font-weight:500;">{{ $movement->created_at->format('M d, Y') }}</div>
                                    <div style="font-size:12px;color:var(--gray-500);">{{ $movement->created_at->format('h:i A') }}</div>
                                </td>
                                <td style="padding:16px;">
                                    <a href="{{ route('reagents.edit', $movement->reagent_id) }}" style="font-weight:500;color:var(--primary);text-decoration:none;">{{ $movement->reagent->name }}</a>
                                    <div style="font-size:12px;color:var(--gray-500);">{{ $movement->reagent->item_code }}</div>
                                </td>
                                <td style="padding:16px;color:var(--gray-700);">
                                    {{ $movement->batch ? $movement->batch->batch_number : '—' }}
                                </td>
                                <td style="padding:16px;">
                                    @if($movement->movement_type === 'Stock In')
                                        <span style="display:inline-flex;align-items:center;padding:2px 8px;border-radius:9999px;font-size:12px;font-weight:500;background:#d1fae5;color:#065f46;">Stock In</span>
                                    @elseif($movement->movement_type === 'Usage')
                                        <span style="display:inline-flex;align-items:center;padding:2px 8px;border-radius:9999px;font-size:12px;font-weight:500;background:#dbeafe;color:#1e40af;">Usage</span>
                                    @else
                                        <span style="display:inline-flex;align-items:center;padding:2px 8px;border-radius:9999px;font-size:12px;font-weight:500;background:#fef3c7;color:#92400e;">Adjustment</span>
                                    @endif
                                </td>
                                <td style="padding:16px;font-weight:600;text-align:right;color:{{ $movement->quantity > 0 ? '#10b981' : '#ef4444' }};">
                                    {{ $movement->quantity > 0 ? '+' : '' }}{{ number_format($movement->quantity, 2) }} <span style="font-size:12px;font-weight:normal;color:var(--gray-500);">{{ $movement->reagent->unit }}</span>
                                </td>
                                <td style="padding:16px;color:var(--gray-700);">
                                    {{ $movement->user->name ?? 'System' }}
                                </td>
                                <td style="padding:16px;color:var(--gray-600);font-size:14px;max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $movement->reference_note }}">
                                    {{ $movement->reference_note ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:40px;text-align:center;color:var(--gray-400);">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom:12px;opacity:0.5;display:block;margin:0 auto 12px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                    No stock movements found matching the current filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            @if($movements->hasPages())
                <div style="padding:16px;border-top:1px solid var(--gray-200);display:flex;justify-content:center;">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
