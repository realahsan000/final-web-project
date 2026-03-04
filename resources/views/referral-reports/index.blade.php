@extends('layouts.app')

@section('title', 'Referral Report (Overview)')
@section('breadcrumb', 'Reports / Referrals')

@section('content')
<div class="card">
    <div class="card-header" style="justify-content: space-between; align-items: center; display: flex;">
        <h2 class="card-title">Aggregated Referral Report</h2>
        <a href="{{ route('referral-report.export', request()->all()) }}" class="btn btn-secondary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:0.5rem;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            Export PDF
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="dashboard-stats" style="margin: 1.5rem;">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(37,99,235,0.1); color: #2563eb;">
                <svg viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div class="stat-details">
                <h3 class="stat-title">Active Doctors</h3>
                <p class="stat-value">{{ $totalDoctorsActive }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(16,185,129,0.1); color: #10b981;">
                <svg viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
            </div>
            <div class="stat-details">
                <h3 class="stat-title">Total Rev (Filtered)</h3>
                <p class="stat-value">Rs. {{ number_format($totalRevenue, 2) }}</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245,158,11,0.1); color: #f59e0b;">
                <svg viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
            </div>
            <div class="stat-details">
                <h3 class="stat-title">Liabillity (Filtered)</h3>
                <p class="stat-value">Rs. {{ number_format($totalLiability, 2) }}</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(139,92,246,0.1); color: #8b5cf6;">
                <svg viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" y1="8" x2="15" y2="12"></line><line x1="15" y1="8" x2="19" y2="12"></line>
                </svg>
            </div>
            <div class="stat-details">
                <h3 class="stat-title">Referrals (This M)</h3>
                <p class="stat-value">{{ $totalReferralsThisMonth }}</p>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('referral-report.index') }}" class="filters-bar" style="border-bottom: 1px solid var(--border-color); padding-bottom: 1.5rem;">
        <div class="filter-group">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-input form-select">
                <option value="">All Doctors</option>
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>
                        {{ $doc->doctor_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label class="form-label">From Date</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
        </div>
        <div class="filter-group">
            <label class="form-label">To Date</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
        </div>
        <div class="filter-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-input form-select">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
        </div>
        <div class="filter-group">
            <label class="form-label">Search Patient</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Name or MR #">
        </div>
        <div class="filter-group" style="display: flex; align-items: flex-end; gap: 0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('referral-report.index') }}" class="btn btn-secondary">Clear</a>
        </div>
    </form>

    {{-- Data Table --}}
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Doctor Name</th>
                    <th>Total Patients</th>
                    <th>Total Revenue</th>
                    <th>Total Comm.</th>
                    <th>Paid Comm.</th>
                    <th>Pending Comm.</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($referrals as $row)
                    <tr>
                        <td style="font-weight: 500;">
                            <a href="{{ route('referral-report.show', array_merge(['doctor' => $row->doctor_id], request()->all())) }}" style="color: var(--primary-color); text-decoration: none;">
                                {{ $row->doctor->doctor_name ?? 'Unknown' }}
                            </a>
                        </td>
                        <td>{{ $row->total_patients }}</td>
                        <td>Rs. {{ number_format($row->total_revenue, 2) }}</td>
                        <td style="font-weight:600;">Rs. {{ number_format($row->total_commission, 2) }}</td>
                        <td style="color: var(--success-color);">Rs. {{ number_format($row->paid_commission, 2) }}</td>
                        <td style="color: var(--warning-color);">Rs. {{ number_format($row->pending_commission, 2) }}</td>
                        <td>
                            <a href="{{ route('referral-report.show', array_merge(['doctor' => $row->doctor_id], request()->all())) }}" class="btn-action btn-view" title="View Details">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No referral records found for the given criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($referrals->hasPages())
    <div class="card-footer" style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-color);">
        {{ $referrals->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
