@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number)
@section('breadcrumb', 'Home / Billing / Invoice #' . $invoice->invoice_number)

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Invoice {{ $invoice->invoice_number }}</h2>
            <p>Issued on: {{ $invoice->created_at?->format('d M Y, h:i A') }}</p>
        </div>
        <div style="display:flex;gap:12px;">
            <button onclick="window.print()" class="btn btn-outline hide-on-print">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9" />
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                    <rect x="6" y="14" width="12" height="8" />
                </svg>
                Print
            </button>
            <a href="{{ route('invoices.index') }}" class="btn btn-outline hide-on-print">Back</a>
        </div>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success hide-on-print">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger hide-on-print">
            {{ session('error') }}
        </div>
    @endif

    <div class="print-container-wrapper" style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap">

        {{-- Invoices Container --}}
        <div class="print-invoices-column" style="flex:1;min-width:600px;display:flex;flex-direction:column;gap:24px;">

            @php
                $itemCount = $invoice->items->count();
                if ($itemCount >= 28) {
                    $s_pd = '1px 2px'; $s_pd_th = '2px 4px'; $s_fz_th = '7px'; $s_fz_desc = '8px'; $s_fz_sub = '7px'; $s_fz_val = '8px'; $s_fz_badge = '6px'; $s_pd_badge = '1px 2px'; $marg_badge = '1px';
                    $head_pd = '6px 12px'; $head_fz = '14px'; $pat_pd = '6px 12px'; $sec_gap = '4px'; $foot_pd = '6px 12px'; $side_pd = '12px'; $marg_bot = '4px';
                } elseif ($itemCount >= 22) {
                    $s_pd = '1px 3px'; $s_pd_th = '3px 5px'; $s_fz_th = '8px'; $s_fz_desc = '9px'; $s_fz_sub = '8px'; $s_fz_val = '9px'; $s_fz_badge = '7px'; $s_pd_badge = '1px 3px'; $marg_badge = '2px';
                    $head_pd = '8px 16px'; $head_fz = '16px'; $pat_pd = '8px 16px'; $sec_gap = '6px'; $foot_pd = '8px 16px'; $side_pd = '16px'; $marg_bot = '6px';
                } elseif ($itemCount >= 16) {
                    $s_pd = '2px 4px'; $s_pd_th = '4px 6px'; $s_fz_th = '9px'; $s_fz_desc = '10px'; $s_fz_sub = '9px'; $s_fz_val = '10px'; $s_fz_badge = '8px'; $s_pd_badge = '2px 4px'; $marg_badge = '2px';
                    $head_pd = '10px 18px'; $head_fz = '18px'; $pat_pd = '10px 18px'; $sec_gap = '8px'; $foot_pd = '10px 18px'; $side_pd = '18px'; $marg_bot = '8px';
                } elseif ($itemCount >= 11) {
                    $s_pd = '3px 6px'; $s_pd_th = '6px 8px'; $s_fz_th = '10px'; $s_fz_desc = '11px'; $s_fz_sub = '10px'; $s_fz_val = '11px'; $s_fz_badge = '8px'; $s_pd_badge = '2px 4px'; $marg_badge = '3px';
                    $head_pd = '12px 24px'; $head_fz = '20px'; $pat_pd = '12px 24px'; $sec_gap = '10px'; $foot_pd = '12px 24px'; $side_pd = '24px'; $marg_bot = '10px';
                } elseif ($itemCount >= 6) {
                    $s_pd = '6px 10px'; $s_pd_th = '8px 12px'; $s_fz_th = '11px'; $s_fz_desc = '13px'; $s_fz_sub = '11px'; $s_fz_val = '13px'; $s_fz_badge = '9px'; $s_pd_badge = '3px 5px'; $marg_badge = '4px';
                    $head_pd = '16px 28px'; $head_fz = '24px'; $pat_pd = '16px 28px'; $sec_gap = '16px'; $foot_pd = '16px 28px'; $side_pd = '28px'; $marg_bot = '16px';
                } else {
                    $s_pd = '10px 16px'; $s_pd_th = '12px 16px'; $s_fz_th = '12px'; $s_fz_desc = '15px'; $s_fz_sub = '12px'; $s_fz_val = '14px'; $s_fz_badge = '10px'; $s_pd_badge = '4px 6px'; $marg_badge = '8px';
                    $head_pd = '24px 32px'; $head_fz = '28px'; $pat_pd = '20px 32px'; $sec_gap = '20px'; $foot_pd = '20px 32px'; $side_pd = '32px'; $marg_bot = '20px';
                }
            @endphp

            {{-- 1. Main Payment Slip --}}
            <div class="card invoice-paper"
                style="padding:0;background:#fff;overflow:hidden;border:none;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,0.08)">

                {{-- Gradient Header --}}
                <div class="invoice-header"
                    style="background:linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);padding:{{ $head_pd }};color:#fff;position:relative;overflow:hidden">
                    <div
                        style="position:absolute;top:-30px;right:-30px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,0.1)">
                    </div>
                    <div
                        style="position:absolute;bottom:-20px;right:60px;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.08)">
                    </div>
                    <div
                        style="display:flex;justify-content:space-between;align-items:flex-start;position:relative;z-index:1">
                        <div>
                            <h1
                                style="margin:0;font-size:{{ $head_fz }};font-weight:800;letter-spacing:2px;text-shadow:0 2px 4px rgba(0,0,0,0.1)">
                                INVOICE</h1>
                            <p style="margin:6px 0 0 0;opacity:0.85;font-weight:500;font-size:15px">
                                {{ $invoice->invoice_number }}</p>
                            <p style="margin:4px 0 0 0;opacity:0.7;font-size:13px">Date:
                                {{ $invoice->created_at?->format('d M Y') }}</p>
                        </div>
                        <div style="text-align:right">
                            <h3 style="margin:0;font-size:22px;font-weight:800;letter-spacing:1px">Allied Lahore Lab</h3>
                            <p style="margin:6px 0 0 0;opacity:0.9;font-size:14px;font-weight:700;line-height:1.4">Railway
                                Road Mailsi<br>(03007724424)</p>
                        </div>
                    </div>
                </div>

                {{-- Billed-To & Status Section --}}
                <div
                    style="padding:{{ $pat_pd }};display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #f1f5f9">
                    <div>
                        <p
                            style="margin:0;color:#8b5cf6;font-size:12px;text-transform:uppercase;font-weight:700;letter-spacing:1.5px">
                            Patient</p>
                        <p style="margin:10px 0 0 0;font-weight:700;font-size:18px;color:#1e293b">
                            {{ $invoice->patient?->name }}</p>
                        <div style="margin-top:8px;display:flex;gap:16px;flex-wrap:wrap">
                            <span style="display:inline-flex;align-items:center;gap:4px;color:#64748b;font-size:13px">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                MR: {{ $invoice->patient?->mr_number }}
                            </span>
                            <span style="display:inline-flex;align-items:center;gap:4px;color:#64748b;font-size:13px">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72" />
                                </svg>
                                {{ $invoice->patient?->phone ?? 'N/A' }}
                            </span>
                            <span style="display:inline-flex;align-items:center;gap:4px;color:#64748b;font-size:13px">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                Dr: {{ $invoice->patient?->doctor?->doctor_name ?? ($invoice->patient?->referring_doctor ?: 'Self') }}
                            </span>
                            @if($invoice->labReport)
                            <span style="display:inline-flex;align-items:center;gap:4px;color:#64748b;font-size:13px; font-weight:700;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                Spl: {{ $invoice->labReport->specimen_id ?: $invoice->labReport->report_number }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div style="text-align:right">
                        @php
                            $expectedReport = 'Same Day';
                            if ($invoice->expected_report_date) {
                                $expectedReport = \Carbon\Carbon::parse($invoice->expected_report_date)->format('d-M-Y h:i A');
                            } else {
                                $turnarounds = $invoice->items->map(fn($i) => $i->relatedTest?->report_turnaround)->filter()->unique()->values();
                                if ($turnarounds->contains('After 10 Days')) $expectedReport = 'After 10 Days';
                                elseif ($turnarounds->contains('After 4 Days')) $expectedReport = 'After 4 Days';
                                elseif ($turnarounds->contains('Next Day')) $expectedReport = 'Next Day';
                                elseif ($turnarounds->contains('Weekly')) $expectedReport = 'Based on Schedule';
                                elseif ($turnarounds->count() > 0) $expectedReport = $turnarounds->first();
                            }
                        @endphp
                        <p style="margin:0;color:#10b981;font-size:12px;text-transform:uppercase;font-weight:800;letter-spacing:1px">
                            Expected Report</p>
                        <div style="margin-top:6px;margin-bottom:12px;">
                            <span style="display:inline-block;background:rgba(16,185,129,0.1);color:#059669;border:1px solid rgba(16,185,129,0.2);padding:6px 14px;border-radius:6px;font-size:14px;font-weight:800;letter-spacing:0.5px;text-transform:uppercase">
                                {{ $expectedReport }}
                            </span>
                        </div>
                        <p
                            style="margin:0;color:#8b5cf6;font-size:12px;text-transform:uppercase;font-weight:700;letter-spacing:1.5px">
                            Status</p>
                        <div style="margin-top:6px">
                            @if ($invoice->status === 'Paid')
                                <span
                                    style="display:inline-block;background:linear-gradient(135deg,#10b981,#059669);color:#fff;padding:6px 18px;border-radius:20px;font-size:13px;font-weight:700;letter-spacing:0.5px">✓
                                    PAID</span>
                            @elseif ($invoice->status === 'Partial')
                                <span
                                    style="display:inline-block;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;padding:6px 18px;border-radius:20px;font-size:13px;font-weight:700;letter-spacing:0.5px">◐
                                    PARTIAL</span>
                            @else
                                <span
                                    style="display:inline-block;background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;padding:6px 18px;border-radius:20px;font-size:13px;font-weight:700;letter-spacing:0.5px">✗
                                    UNPAID</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Items Table --}}
                <div style="padding:0 {{ $side_pd }};margin-top:{{ $sec_gap }}">
                    <table
                        style="width:100%;border-collapse:separate;border-spacing:0;margin-bottom:{{ $marg_bot }};border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;page-break-inside:avoid">
                        <thead>
                            <tr style="background:linear-gradient(135deg,#4f46e5,#6366f1);color:#fff;text-align:left">
                                <th
                                    style="padding:{{ $s_pd_th }};font-weight:700;font-size:{{ $s_fz_th }};letter-spacing:1px;text-transform:uppercase">
                                    TEST DESCRIPTION</th>
                                <th
                                    style="padding:{{ $s_pd_th }};text-align:center;font-weight:700;font-size:{{ $s_fz_th }};letter-spacing:1px;text-transform:uppercase">
                                    QTY</th>
                                <th
                                    style="padding:{{ $s_pd_th }};text-align:right;font-weight:700;font-size:{{ $s_fz_th }};letter-spacing:1px;text-transform:uppercase">
                                    UNIT PRICE</th>
                                <th
                                    style="padding:{{ $s_pd_th }};text-align:right;font-weight:700;font-size:{{ $s_fz_th }};letter-spacing:1px;text-transform:uppercase">
                                    TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $index => $item)
                                <tr
                                    style="background:{{ $index % 2 === 0 ? '#fff' : '#f8fafc' }};border-bottom:1px solid #f1f5f9;transition:background 0.2s">
                                    <td style="padding:{{ $s_pd }}">
                                        <span style="font-weight:800;color:#1e293b;font-size:{{ $s_fz_desc }}">{{ $item->description }}</span>
                                        <br><span
                                            style="font-size:{{ $s_fz_sub }};color:#8b5cf6;font-weight:500">{{ class_basename($item->item_type) }}</span>
                                        <div style="display:flex;gap:12px;margin-top:{{ $marg_badge }}">
                                            <div>
                                                <div style="font-weight:700;color:#94a3b8;font-size:10px;text-transform:uppercase;margin-bottom:2px;letter-spacing:0.5px">Test</div>
                                                <div style="display:inline-flex;align-items:center;padding:{{ $s_pd_badge }};background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);border-radius:4px;color:#4f46e5;font-weight:700;font-size:{{ $s_fz_badge }};text-transform:uppercase;letter-spacing:0.2px">
                                                    {{ $item->relatedTest?->test_frequency ?? 'EVERY DAY' }}
                                                </div>
                                            </div>
                                            <div>
                                                <div style="font-weight:700;color:#94a3b8;font-size:10px;text-transform:uppercase;margin-bottom:2px;letter-spacing:0.5px">Report</div>
                                                <div style="display:inline-flex;align-items:center;padding:{{ $s_pd_badge }};background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);border-radius:4px;color:#059669;font-weight:700;font-size:{{ $s_fz_badge }};text-transform:uppercase;letter-spacing:0.2px">
                                                    {{ $item->relatedTest?->report_turnaround ?? 'SAME DAY' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding:{{ $s_pd }};text-align:center;font-weight:500;color:#475569;font-size:{{ $s_fz_val }}">
                                        {{ $item->quantity }}</td>
                                    <td style="padding:{{ $s_pd }};text-align:right;font-weight:600;color:#1e293b;font-size:{{ $s_fz_val }}">
                                        {{ number_format($item->unit_price, 2) }}</td>
                                    <td style="padding:{{ $s_pd }};text-align:right;font-weight:800;color:#6366f1;font-size:{{ $s_fz_val }}">
                                        {{ number_format($item->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Financial Summary & Timing Details --}}
                <div style="padding:0 {{ $side_pd }} {{ $foot_pd }};display:flex;justify-content:space-between;align-items:flex-end;page-break-inside:avoid">
                    
                    {{-- Tracking & Timeline Details --}}
                    <div style="flex:1; max-width:400px; background:#f9fafb; border:1px solid #f1f5f9; border-radius:10px; padding:16px;">
                        <h4 style="margin:0 0 12px 0; font-size:11px; text-transform:uppercase; color:#64748b; font-weight:800; letter-spacing:1px; display:flex; align-items:center; gap:6px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            Tracking & Timeline
                        </h4>
                        
                        <div style="display:flex; flex-direction:column; gap:10px;">
                            {{-- Registration Time --}}
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:12px; color:#475569; font-weight:600;">Registration Time</span>
                                <span style="font-size:12px; color:#1e293b; font-weight:700;">{{ $invoice->created_at->format('d-M-Y h:i A') }}</span>
                            </div>
                            
                            {{-- Sample Collection --}}
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:12px; color:#475569; font-weight:600;">Sample Collection</span>
                                <span style="font-size:12px; color:#1e293b; font-weight:700;">
                                    @if($invoice->labReport && $invoice->labReport->collected_on)
                                        {{ $invoice->labReport->collected_on->format('d-M-Y h:i A') }}
                                    @else
                                        {{ $invoice->created_at->format('d-M-Y h:i A') }}
                                    @endif
                                </span>
                            </div>
                            
                            {{-- Report Delivery (Crucial) --}}
                            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:8px; border-top:1px dashed #e2e8f0;">
                                <span style="font-size:12px; color:#059669; font-weight:800;">Reported Time</span>
                                <span style="font-size:13px; color:#059669; font-weight:900; background:rgba(16,185,129,0.1); padding:2px 8px; border-radius:4px;">{{ $expectedReport }}</span>
                            </div>
                        </div>
                    </div>

                    <div style="width:340px;border-radius:10px;overflow:hidden;border:1px solid #e2e8f0">
                        <div style="display:flex;justify-content:space-between;padding:12px 16px;background:#f8fafc">
                            <span style="color:#64748b;font-weight:500">Subtotal</span>
                            <span style="font-weight:600;color:#1e293b">Rs.
                                {{ number_format($invoice->subtotal, 2) }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:12px 16px;background:{{ $invoice->discount_value > 0 ? '#fef2f2' : '#f8fafc' }}">
                            <span style="color:{{ $invoice->discount_value > 0 ? '#dc2626' : '#64748b' }};font-weight:500">
                                Less Amount
                                @if($invoice->discount_value > 0)
                                    ({{ $invoice->discount_type === 'percentage' ? $invoice->discount_value . '%' : 'Fixed' }})
                                @endif
                            </span>
                            <span style="font-weight:600;color:{{ $invoice->discount_value > 0 ? '#dc2626' : '#1e293b' }}">
                                - Rs. {{ number_format($invoice->subtotal - $invoice->total_amount, 2) }}
                            </span>
                        </div>
                        <div
                            style="display:flex;justify-content:space-between;padding:16px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff">
                            <span style="font-weight:700;font-size:16px">Total Payable</span>
                            <span style="font-weight:800;font-size:16px">Rs.
                                {{ number_format($invoice->total_amount, 2) }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:12px 16px;background:#f0fdf4">
                            <span style="color:#15803d;font-weight:500">Amount Paid</span>
                            <span style="font-weight:700;color:#15803d">Rs.
                                {{ number_format($invoice->paid_amount, 2) }}</span>
                        </div>
                        <div
                            style="display:flex;justify-content:space-between;padding:14px 16px;background:#f8fafc;border-top:2px solid #e2e8f0">
                            <span style="font-weight:700;font-size:15px;color:#1e293b">Balance Due</span>
                            <span
                                style="font-weight:800;font-size:15px;color:{{ ($invoice->total_amount - $invoice->paid_amount) > 0 ? '#dc2626' : '#15803d' }}">
                                Rs. {{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($invoice->status !== 'Paid')
                    <div style="padding:0 {{ $side_pd }} 20px {{ $side_pd }};display:flex;justify-content:flex-end" class="hide-on-print">
                        <button
                            onclick="document.querySelector('input[name=amount]').focus(); window.scrollTo({top: document.getElementById('payment-form-section').offsetTop - 100, behavior: 'smooth'});"
                            class="btn btn-primary"
                            style="background: linear-gradient(135deg, #f59e0b, #d97706); border: none; padding: 10px 20px; font-weight: 700; letter-spacing: 0.5px;">
                            💰 Add Partial Payment
                        </button>
                    </div>
                @endif

                <div
                    style="background:linear-gradient(135deg,#f8fafc,#eef2ff);padding:{{ $foot_pd }};border-top:2px solid #e2e8f0;text-align:center">
                    <p style="margin:0;color:#6366f1;font-weight:600;font-size:14px">Thank you for trusting
                        Allied Lahore Lab!</p>
                    <p style="margin:6px 0 0 0;color:#94a3b8;font-size:12px">Generated by {{ $invoice->creator?->name }} on
                        {{ $invoice->created_at?->format('d M Y, h:i A') }}</p>
                </div>
            </div>

            {{-- 2. User / Lab Slip (Tests Only) --}}
            @if(request('dual_slip') == '1')
                <div class="card invoice-paper"
                    style="padding:0;background:#fff;overflow:hidden;border:none;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,0.08);page-break-before:always;">
                    {{-- Vibrant Green Header for Lab Copy --}}
                    <div class="invoice-header"
                        style="background:linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);padding:{{ $pat_pd }};color:#fff;position:relative;overflow:hidden">
                        <div
                            style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.12)">
                        </div>
                        <div
                            style="position:absolute;bottom:-10px;right:40px;width:60px;height:60px;border-radius:50%;background:rgba(255,255,255,0.08)">
                        </div>
                        <div
                            style="display:flex;justify-content:space-between;align-items:flex-start;position:relative;z-index:1">
                            <div>
                                <h1
                                    style="margin:0;font-size:{{ $head_fz }};font-weight:900;letter-spacing:2px;text-shadow:0 2px 4px rgba(0,0,0,0.15)">
                                    LAB COPY</h1>
                                <div style="display:flex;gap:8px;align-items:center;margin-top:4px;">
                                    <p
                                        style="margin:0;opacity:0.95;font-weight:700;font-size:14px;background:rgba(0,0,0,0.1);display:inline-block;padding:2px 8px;border-radius:4px">
                                        TESTS TO PERFORM</p>
                                    @if ($invoice->status === 'Paid')
                                        <span style="font-size:12px;font-weight:800;background:#fff;color:#059669;padding:2px 8px;border-radius:4px;box-shadow:0 2px 4px rgba(0,0,0,0.1)">✓ PAID</span>
                                    @elseif ($invoice->status === 'Partial')
                                        <span style="font-size:12px;font-weight:800;background:#fff;color:#d97706;padding:2px 8px;border-radius:4px;box-shadow:0 2px 4px rgba(0,0,0,0.1)">◐ PARTIAL</span>
                                    @else
                                        <span style="font-size:12px;font-weight:800;background:#fff;color:#dc2626;padding:2px 8px;border-radius:4px;box-shadow:0 2px 4px rgba(0,0,0,0.1)">✗ UNPAID</span>
                                    @endif
                                </div>
                            </div>
                            <div style="text-align:right">
                                <h3 style="margin:0;font-size:20px;font-weight:800;letter-spacing:1px">Allied Lahore Lab</h3>
                                <p style="margin:4px 0 0 0;opacity:0.9;font-size:12px;font-weight:600">ID:
                                    {{ $invoice->invoice_number }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Detailed Metadata Grid --}}
                    <div style="padding:{{ $pat_pd }};border-bottom:2px solid #f1f5f9;background:#fafafa;page-break-inside:avoid">
                        <div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:16px;align-items:flex-start">
                            {{-- Patient & MR --}}
                            <div style="grid-column: span 1">
                                <p
                                    style="margin:0;color:#059669;font-size:11px;text-transform:uppercase;font-weight:800;letter-spacing:1px">
                                    Patient Name</p>
                                <p style="margin:4px 0 0 0;font-weight:800;font-size:16px;color:#1e293b">
                                    {{ $invoice->patient?->name }}</p>
                                <p style="margin:4px 0 0 0;font-weight:600;font-size:12px;color:#64748b">MR:
                                    {{ $invoice->patient?->mr_number }}</p>
                            </div>

                            {{-- Age/Gender --}}
                            <div style="grid-column: span 1">
                                <p
                                    style="margin:0;color:#059669;font-size:11px;text-transform:uppercase;font-weight:800;letter-spacing:1px">
                                    Age / Gender</p>
                                <p style="margin:4px 0 0 0;font-weight:700;font-size:15px;color:#1e293b">
                                    {{ $invoice->patient?->age }}Y / {{ $invoice->patient?->gender }}</p>
                                <p style="margin:4px 0 0 0;font-weight:600;font-size:12px;color:#64748b">Source:
                                    {{ $invoice->patient?->sample_source ?? 'N/A' }}</p>
                                @if($invoice->labReport)
                                <p style="margin:4px 0 0 0;font-weight:700;font-size:12px;color:#059669">Spl:
                                    {{ $invoice->labReport->specimen_id ?: $invoice->labReport->report_number }}</p>
                                @endif
                            </div>

                            {{-- Doctor Info --}}
                            <div style="grid-column: span 1">
                                <p
                                    style="margin:0;color:#059669;font-size:11px;text-transform:uppercase;font-weight:800;letter-spacing:1px">
                                    Referring Doctor</p>
                                <p style="margin:4px 0 0 0;font-weight:700;font-size:14px;color:#1e293b;line-height:1.2">
                                    {{ $invoice->patient?->doctor?->doctor_name ?? ($invoice->patient?->referring_doctor ?: 'Self') }}
                                </p>
                                @if($invoice->patient?->consultant_doctor)
                                    <p style="margin:4px 0 0 0;font-size:11px;color:#64748b;font-style:italic">Con:
                                        {{ $invoice->patient->consultant_doctor }}</p>
                                @endif
                            </div>

                            {{-- Collection Info --}}
                            <div style="grid-column: span 1;text-align:right">
                                <p
                                    style="margin:0;color:#059669;font-size:11px;text-transform:uppercase;font-weight:800;letter-spacing:1px">
                                    Collection Time</p>
                                <p style="margin:4px 0 0 0;font-weight:700;font-size:13px;color:#1e293b">
                                    {{ $invoice->created_at?->format('d M Y') }}</p>
                                <p style="margin:4px 0 0 0;font-weight:800;font-size:15px;color:#059669">
                                    {{ $invoice->created_at?->format('h:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Tests Table --}}
                    <div style="padding:0 {{ $side_pd }};margin-top:{{ $sec_gap }};margin-bottom:{{ $side_pd }}">
                        <table
                            style="width:100%;border-collapse:separate;border-spacing:0;border-radius:12px;overflow:hidden;border:2px solid #e2e8f0;box-shadow:0 4px 12px rgba(0,0,0,0.03)">
                            <thead>
                                <tr style="background:linear-gradient(135deg,#059669,#10b981);color:#fff;text-align:left">
                                    <th style="padding:{{ $s_pd_th }};font-weight:800;font-size:{{ $s_fz_th }};letter-spacing:1px;width:50px;text-align:center">#</th>
                                    <th style="padding:{{ $s_pd_th }};font-weight:800;font-size:{{ $s_fz_th }};letter-spacing:1px">TEST DESCRIPTION</th>
                                    <th style="padding:{{ $s_pd_th }};font-weight:800;font-size:{{ $s_fz_th }};letter-spacing:1px;width:80px">REMARKS</th>
                                    <th style="padding:{{ $s_pd_th }};font-weight:800;font-size:{{ $s_fz_th }};letter-spacing:1px;width:80px;text-align:center">DONE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->items as $index => $item)
                                    <tr
                                        style="background:{{ $index % 2 === 0 ? '#fff' : '#f8fafc' }};border-bottom:1px solid #f1f5f9">
                                        <td style="padding:{{ $s_pd }};text-align:center;color:#64748b;font-weight:700">{{ $index + 1 }}</td>
                                        <td style="padding:{{ $s_pd }};">
                                            <div style="font-weight:800;color:#1e293b;font-size:{{ $s_fz_desc }}">{{ $item->description }}</div>
                                            <div style="display:flex;gap:12px;margin-top:{{ $marg_badge }}">
                                                <div>
                                                    <div style="font-weight:700;color:#94a3b8;font-size:10px;text-transform:uppercase;margin-bottom:2px;letter-spacing:0.5px">Test</div>
                                                    <div style="display:inline-flex;align-items:center;padding:{{ $s_pd_badge }};background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);border-radius:4px;color:#4f46e5;font-weight:700;font-size:{{ $s_fz_badge }};text-transform:uppercase;letter-spacing:0.2px">
                                                        {{ $item->relatedTest?->test_frequency ?? 'EVERY DAY' }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <div style="font-weight:700;color:#94a3b8;font-size:10px;text-transform:uppercase;margin-bottom:2px;letter-spacing:0.5px">Report</div>
                                                    <div style="display:inline-flex;align-items:center;padding:{{ $s_pd_badge }};background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);border-radius:4px;color:#059669;font-weight:700;font-size:{{ $s_fz_badge }};text-transform:uppercase;letter-spacing:0.2px">
                                                        {{ $item->relatedTest?->report_turnaround ?? 'SAME DAY' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="padding:{{ $s_pd }};border-left:1px dashed #cbd5e1"></td>
                                        <td style="padding:{{ $s_pd }};text-align:center;border-left:1px dashed #cbd5e1">
                                            <div style="width:24px;height:24px;border:3px solid #cbd5e1;border-radius:6px;display:inline-block"></div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Technician Signature Space --}}
                        <div style="margin-top:{{ $side_pd }};display:flex;justify-content:space-between;align-items:flex-end;page-break-inside:avoid">
                            <div style="text-align:center">
                                <div style="width:180px;border-bottom:2px solid #e2e8f0;margin-bottom:6px"></div>
                                <p style="margin:0;font-size:12px;font-weight:800;color:#64748b;text-transform:uppercase">
                                    Received By</p>
                            </div>
                            <div style="text-align:center">
                                <div style="width:180px;border-bottom:2px solid #059669;margin-bottom:6px"></div>
                                <p style="margin:0;font-size:12px;font-weight:800;color:#059669;text-transform:uppercase">
                                    Technician Signature</p>
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div style="background:#f1f5f9;padding:12px {{ $side_pd }};text-align:center;border-top:2px solid #e2e8f0">
                        <p style="margin:0;color:#64748b;font-size:11px;font-weight:700;letter-spacing:0.5px">*** INTERNAL USE
                            ONLY - LAB COPY ***</p>
                    </div>
                </div>
            @endif

        </div>

        {{-- Side Panel: Payments --}}
        <div style="width:380px" class="hide-on-print">

            {{-- Payment Add Form (if unpaid/partial) --}}
            @if($invoice->status !== 'Paid')
                <div class="card" style="margin-bottom:24px" id="payment-form-section">
                    <div class="card-header">
                        <h3>Add Payment</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('invoices.payments.store', $invoice) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Payment Amount (Rs.)</label>
                                <input type="number" name="amount" class="form-input" min="1"
                                    max="{{ $invoice->total_amount - $invoice->paid_amount }}" step="0.01"
                                    value="{{ $invoice->total_amount - $invoice->paid_amount }}" required>
                                <p style="font-size:12px;color:#64748b;margin-top:4px">Max receivable: Rs.
                                    {{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}</p>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Method</label>
                                <select name="payment_method" class="form-input form-select" required>
                                    <option value="Cash">Cash</option>
                                    <option value="Card">Bank Card</option>
                                    <option value="Online">Online Transfer</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Notes (Optional)</label>
                                <textarea name="notes" class="form-input" rows="2" placeholder="e.g. Transaction ID"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width:100%">Receive Payment</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Payment History --}}
            <div class="card">
                <div class="card-header">
                    <h3>Payment History</h3>
                </div>
                <div class="card-body" style="padding:0">
                    @if($invoice->payments->count() > 0)
                        <ul style="list-style:none;padding:0;margin:0">
                            @foreach($invoice->payments as $payment)
                                <li style="padding:16px;border-bottom:1px solid #e2e8f0">
                                    <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                                        <span style="font-weight:600">Rs. {{ number_format($payment->amount, 2) }}</span>
                                        <span
                                            style="color:#64748b;font-size:13px">{{ $payment->payment_date->format('d M, h:i A') }}</span>
                                    </div>
                                    <div style="display:flex;justify-content:space-between;font-size:13px">
                                        <span style="color:#475569">Method: {{ $payment->payment_method }}</span>
                                        <span style="color:#475569">By: {{ $payment->receiver->name }}</span>
                                    </div>
                                    @if($payment->notes)
                                        <p
                                            style="margin:8px 0 0 0;font-size:13px;color:#64748b;background:#f8fafc;padding:6px;border-radius:4px">
                                            {{ $payment->notes }}
                                        </p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div style="padding:24px;text-align:center;color:#64748b">
                            No payments recorded yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            @page {
                margin: 0.3in;
            }

            /* Hide all non-invoice elements */
            .hide-on-print {
                display: none !important;
            }

            .sidebar {
                display: none !important;
                width: 0 !important;
                height: 0 !important;
                overflow: hidden !important;
            }

            .topbar {
                display: none !important;
                height: 0 !important;
                overflow: hidden !important;
            }

            .page-header {
                display: none !important;
            }

            .alert {
                display: none !important;
            }

            /* Make content full-width and remove flex on print wrappers to prevent page truncation */
            body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .main-wrapper, .print-container-wrapper, .print-invoices-column {
                margin: 0 !important;
                margin-left: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                display: block !important;
                min-width: auto !important;
                float: none !important;
            }

            .content {
                padding: 0 !important;
                margin: 0 !important;
                animation: none !important;
            }

            /* Clean up invoice paper - do NOT use page-break-inside:avoid on the whole invoice */
            .invoice-paper {
                box-shadow: none !important;
                border: none !important;
                min-width: 100% !important;
                border-radius: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            /* Ensure gradient prints */
            .invoice-header {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            /* Force color printing for styled elements */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }

        /* Hover effect for table rows (screen only) */
        @media screen {
            .invoice-paper table tbody tr:hover {
                background: #eef2ff !important;
            }
        }
    </style>

    {{-- Auto-print when redirected from registration --}}
    @if(request('auto_print') == '1')
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            // Small delay to ensure the page is fully rendered before printing
            setTimeout(function() {
                window.print();
            }, 500);
        });
    </script>
    @endif
@endsection