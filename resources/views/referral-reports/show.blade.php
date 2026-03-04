@extends('layouts.app')

@section('title', 'Referral Details — ' . $doctor->doctor_name)
@section('breadcrumb')
    <a href="{{ route('referral-report.index') }}" style="color:var(--text-light);text-decoration:none;">Reports / Referrals</a> / {{ $doctor->doctor_name }}
@endsection

@section('content')
<div class="card">
    <div class="card-header" style="justify-content: space-between; align-items: center; display: flex;">
        <h2 class="card-title">Referral Details: {{ $doctor->doctor_name }}</h2>
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('referral-report.export', array_merge(['doctor_id' => $doctor->id], request()->all())) }}" class="btn btn-secondary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:0.5rem;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Export PDF
            </a>
            <a href="{{ route('referral-report.index', request()->all()) }}" class="btn btn-secondary">
                ← Back
            </a>
        </div>
    </div>

    {{-- Detailed Summary Cards (based on applied filters) --}}
    <div class="dashboard-stats" style="margin: 1.5rem;">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(37,99,235,0.1); color: #2563eb;">
                <svg viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div class="stat-details">
                <h3 class="stat-title">Referred Patients</h3>
                <p class="stat-value">{{ $totalReferred }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(16,185,129,0.1); color: #10b981;">
                <svg viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
            </div>
            <div class="stat-details">
                <h3 class="stat-title">Total Revenue</h3>
                <p class="stat-value">Rs. {{ number_format($totalRevenue, 2) }}</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(139,92,246,0.1); color: #8b5cf6;">
                <svg viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
            </div>
            <div class="stat-details">
                <h3 class="stat-title">Total Commission</h3>
                <p class="stat-value">Rs. {{ number_format($totalComm, 2) }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div style="display: flex; flex-direction: column; gap:0.5rem; width: 100%;">
                <div style="display:flex; justify-content: space-between;">
                    <span style="color:var(--success-color); font-weight:600;">Paid:</span>
                    <span>Rs. {{ number_format($totalPaid, 2) }}</span>
                </div>
                <div style="display:flex; justify-content: space-between;">
                    <span style="color:var(--warning-color); font-weight:600;">Pending:</span>
                    <span>Rs. {{ number_format($totalPending, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Invoice No</th>
                    <th>Invoice Date</th>
                    <th>Invoice Total</th>
                    <th>Commission Total</th>
                    <th>Status</th>
                    <th>Payment Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commissions as $comm)
                    <tr>
                        <td>
                            <strong>{{ $comm->patient->name ?? 'N/A' }}</strong><br>
                            <span style="font-size: 0.85rem; color: var(--text-light);">{{ $comm->patient->mr_number ?? '' }}</span>
                        </td>
                        <td>
                            <a href="{{ route('invoices.show', $comm->invoice_id) }}" style="color: var(--primary-color);">
                                {{ $comm->invoice->invoice_number ?? 'N/A' }}
                            </a>
                        </td>
                        <td>{{ $comm->created_at->format('M d, Y') }}</td>
                        <td>Rs. {{ number_format($comm->invoice_amount, 2) }}</td>
                        <td style="font-weight: 600;">Rs. {{ number_format($comm->commission_amount, 2) }}</td>
                        <td>
                            @if($comm->isPaid())
                                <span class="badge" style="background:#dcfce7;color:#166534">Paid</span>
                            @else
                                <span class="badge" style="background:#fef9c3;color:#854d0e">Pending</span>
                            @endif
                        </td>
                        <td>
                            {{ $comm->paid_at ? $comm->paid_at->format('M d, Y') : '--' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No referral records found for this doctor matching the filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($commissions->hasPages())
    <div class="card-footer" style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-color);">
        {{ $commissions->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
