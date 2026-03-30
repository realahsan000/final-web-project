@extends('layouts.app')

@section('title', 'Salesman Ledger')
@section('breadcrumb', 'Admin / Salesmen / Ledger')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <div>
        <h2 style="display:flex;align-items:center;gap:8px;margin:0">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Salesman Ledger
        </h2>
        <p style="margin:4px 0 0 0;color:var(--gray-500)">Complete payment history and due tracking for all suppliers.</p>
    </div>
    <a href="{{ route('admin.salesmen.index') }}" style="display:flex;align-items:center;gap:8px;padding:10px 20px;background:#6366f1;color:#fff;border-radius:8px;font-weight:600;text-decoration:none">
        ← Back to Salesmen
    </a>
</div>

{{-- Summary Cards --}}
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:24px; margin-bottom: 32px;">
    <div class="vibrant-card card-amber">
        <div class="vc-top"><div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/></svg></div></div>
        <div class="vc-bottom"><h3 class="vc-value">₨ {{ number_format($totalPurchases) }}</h3><span class="vc-label">Total Purchases</span></div>
    </div>
    <div class="vibrant-card card-emerald">
        <div class="vc-top"><div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div></div>
        <div class="vc-bottom"><h3 class="vc-value">₨ {{ number_format($totalPaid) }}</h3><span class="vc-label">Total Paid</span></div>
    </div>
    <div class="vibrant-card card-rose">
        <div class="vc-top"><div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div></div>
        <div class="vc-bottom"><h3 class="vc-value">₨ {{ number_format($totalDue) }}</h3><span class="vc-label">Remaining Due</span></div>
    </div>
</div>

{{-- Ledger per Salesman --}}
@foreach($salesmen as $sm)
<div class="card" style="margin-bottom:24px;border-left:4px solid {{ $sm->total_due > 0 ? '#ef4444' : '#10b981' }}">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <div style="display:flex;align-items:center;gap:12px">
            <div style="background:linear-gradient(135deg,#8b5cf6,#6d28d9);color:#fff;border-radius:50%;width:40px;height:40px;display:flex;align-items:center;justify-content:center;font-weight:bold">{{ strtoupper(substr($sm->name, 0, 1)) }}</div>
            <div>
                <h3 style="margin:0">{{ $sm->name }}</h3>
                <span style="font-size:13px;color:var(--gray-500)">{{ $sm->company_name }} · {{ $sm->phone }}</span>
            </div>
        </div>
        <div style="text-align:right">
            <div style="font-size:22px;font-weight:800;color:{{ $sm->total_due > 0 ? '#dc2626' : '#059669' }}">₨ {{ number_format($sm->total_due) }}</div>
            <span style="font-size:12px;color:var(--gray-500);text-transform:uppercase;font-weight:600">Current Due</span>
        </div>
    </div>
    <div class="card-body" style="padding:0">
        <div style="display:flex;border-top:1px solid #e2e8f0">
            {{-- Purchases Column --}}
            <div style="flex:1;border-right:1px solid #e2e8f0;padding:16px 20px">
                <h4 style="margin:0 0 12px;color:#1e40af;font-size:14px;text-transform:uppercase;letter-spacing:0.5px;display:flex;align-items:center;gap:6px">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/></svg>
                    Purchases ({{ $sm->purchases->count() }})
                </h4>
                @forelse($sm->purchases as $p)
                <div style="padding:8px 0;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
                    <div>
                        <div style="font-weight:600;color:#1e293b;font-size:14px">{{ $p->reagent ? $p->reagent->name : $p->item_description }}</div>
                        <div style="font-size:12px;color:var(--gray-500)">{{ $p->purchase_date->format('d M, Y') }} · Qty: {{ $p->quantity }}{{ $p->reagent ? ' · '.$p->item_description : '' }}</div>
                    </div>
                    <span style="font-weight:700;color:#dc2626">₨ {{ number_format($p->total_price) }}</span>
                </div>
                @empty
                <p style="color:var(--gray-400);font-size:13px;margin:0">No purchases recorded.</p>
                @endforelse
                <div style="margin-top:12px;padding-top:8px;border-top:2px solid #e2e8f0;font-weight:700;color:#1e40af;display:flex;justify-content:space-between">
                    <span>Total Purchases</span><span>₨ {{ number_format($sm->purchases->sum('total_price')) }}</span>
                </div>
            </div>
            {{-- Payments Column --}}
            <div style="flex:1;padding:16px 20px">
                <h4 style="margin:0 0 12px;color:#059669;font-size:14px;text-transform:uppercase;letter-spacing:0.5px;display:flex;align-items:center;gap:6px">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    Payments ({{ $sm->payments->count() }})
                </h4>
                @forelse($sm->payments as $pay)
                <div style="padding:8px 0;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
                    <div>
                        <div style="font-weight:600;color:#1e293b;font-size:14px">{{ $pay->payment_method }}{{ $pay->reference_number ? ' #'.$pay->reference_number : '' }}</div>
                        <div style="font-size:12px;color:var(--gray-500)">{{ $pay->payment_date->format('d M, Y') }}{{ $pay->notes ? ' · '.$pay->notes : '' }}</div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px">
                        <span style="font-weight:700;color:#059669">₨ {{ number_format($pay->amount) }}</span>
                        <a href="{{ route('admin.salesmen.receipt', $pay->id) }}" target="_blank" style="background:#f1f5f9;color:#475569;padding:4px 8px;border-radius:4px;font-size:11px;text-decoration:none;font-weight:600" title="Print Receipt">🖨</a>
                    </div>
                </div>
                @empty
                <p style="color:var(--gray-400);font-size:13px;margin:0">No payments recorded.</p>
                @endforelse
                <div style="margin-top:12px;padding-top:8px;border-top:2px solid #e2e8f0;font-weight:700;color:#059669;display:flex;justify-content:space-between">
                    <span>Total Paid</span><span>₨ {{ number_format($sm->payments->sum('amount')) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

@if($salesmen->isEmpty())
<div class="card" style="padding:48px;text-align:center;color:var(--gray-500)">
    <h4>No salesmen found</h4>
    <p>Add salesmen from the <a href="{{ route('admin.salesmen.index') }}" style="color:#6366f1">Salesmen page</a> first.</p>
</div>
@endif

<style>
.vibrant-card{text-decoration:none;color:#fff!important;display:flex;flex-direction:column;justify-content:space-between;padding:24px;border-radius:16px;box-shadow:0 10px 25px -5px rgba(0,0,0,.1);transition:transform .25s;position:relative;overflow:hidden;min-height:140px}
.vibrant-card:hover{transform:translateY(-5px) scale(1.02)}
.vibrant-card::before{content:'';position:absolute;top:-20px;right:-20px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.1)}
.vibrant-card::after{content:'';position:absolute;bottom:-15px;right:40px;width:60px;height:60px;border-radius:50%;background:rgba(255,255,255,.08)}
.card-amber{background:linear-gradient(135deg,#f59e0b,#d97706)}.card-emerald{background:linear-gradient(135deg,#10b981,#059669)}.card-rose{background:linear-gradient(135deg,#f43f5e,#e11d48)}
.vc-top{display:flex;justify-content:space-between;position:relative;z-index:10}
.vc-icon{width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;color:#fff}
.vc-bottom{position:relative;z-index:10;margin-top:auto}.vc-value{font-size:2rem;font-weight:800;margin:0}.vc-label{font-size:.95rem;font-weight:600;opacity:.9;margin-top:8px;text-transform:uppercase;letter-spacing:.5px;display:block}
</style>
@endsection
