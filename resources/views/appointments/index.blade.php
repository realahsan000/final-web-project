@extends('layouts.app')

@section('title', 'Appointments')
@section('breadcrumb', 'Home / Appointments')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Appointments</h2>
            <p>Manage and track patient appointments</p>
        </div>
        @if(auth()->user()->isAdmin() || auth()->user()->isReceptionist())
        <a href="{{ route('appointments.create') }}" class="btn btn-primary" style="display:flex;align-items:center;gap:6px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            New Appointment
        </a>
        @endif
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div style="background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;padding:12px 16px;border-radius:8px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $totalCount }}</span>
                <span class="stat-label">Total Appointments</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(234,179,8,0.1)">
                <svg viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $pendingCount }}</span>
                <span class="stat-label">Pending</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $confirmedCount }}</span>
                <span class="stat-label">Confirmed</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(139,92,246,0.1)">
                <svg viewBox="0 0 24 24" fill="none" stroke="#8b5cf6" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $todayCount }}</span>
                <span class="stat-label">Today</span>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:16px">
        <div class="card-body" style="padding:12px 16px">
            <form method="GET" action="{{ request()->routeIs('appointments.readonly') ? route('appointments.readonly') : route('appointments.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
                <div style="flex:1;min-width:180px">
                    <label style="font-size:12px;font-weight:600;color:var(--gray-500);display:block;margin-bottom:4px">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Patient name or phone…" class="form-input" style="width:100%;padding:8px 12px;border:1px solid var(--gray-200);border-radius:6px;font-size:13px">
                </div>
                <div style="min-width:150px">
                    <label style="font-size:12px;font-weight:600;color:var(--gray-500);display:block;margin-bottom:4px">Date</label>
                    <input type="date" name="date" value="{{ request('date') }}" class="form-input" style="width:100%;padding:8px 12px;border:1px solid var(--gray-200);border-radius:6px;font-size:13px">
                </div>
                <div style="min-width:130px">
                    <label style="font-size:12px;font-weight:600;color:var(--gray-500);display:block;margin-bottom:4px">Status</label>
                    <select name="status" class="form-input" style="width:100%;padding:8px 12px;border:1px solid var(--gray-200);border-radius:6px;font-size:13px">
                        <option value="">All</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="padding:8px 16px;font-size:13px">Filter</button>
                <a href="{{ request()->routeIs('appointments.readonly') ? route('appointments.readonly') : route('appointments.index') }}" class="btn btn-outline" style="padding:8px 16px;font-size:13px">Reset</a>
            </form>
        </div>
    </div>

    {{-- Appointments Table --}}
    <div class="card">
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $apt)
                            <tr>
                                <td>{{ $apt->id }}</td>
                                <td>
                                    <strong>{{ $apt->patient->name ?? '—' }}</strong>
                                    @if($apt->patient?->mr_number)
                                        <br><span style="font-size:11px;color:var(--gray-400)">MR# {{ $apt->patient->mr_number }}</span>
                                    @endif
                                </td>
                                <td style="font-size:13px">{{ $apt->patient->phone ?? '—' }}</td>
                                <td style="font-size:13px">{{ $apt->appointment_date->format('M d, Y') }}</td>
                                <td style="font-size:13px">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</td>
                                <td>
                                    @php
                                        $colors = [
                                            'pending'   => 'background:rgba(234,179,8,0.1);color:#b45309',
                                            'confirmed' => 'background:rgba(16,185,129,0.1);color:#065f46',
                                            'completed' => 'background:rgba(59,130,246,0.1);color:#1e40af',
                                            'cancelled' => 'background:rgba(239,68,68,0.1);color:#991b1b',
                                        ];
                                    @endphp
                                    <span class="status" style="{{ $colors[$apt->status] ?? '' }}">{{ ucfirst($apt->status) }}</span>
                                </td>
                                <td style="font-size:12px;color:var(--gray-500)">{{ $apt->creator->name ?? 'Online' }}</td>
                                <td>
                                    <div style="display:flex;gap:4px;flex-wrap:wrap">
                                        @php
                                            $showRoute = (auth()->user()->isTechnician() && !auth()->user()->isAdmin())
                                                ? route('appointments.readonly.show', $apt)
                                                : route('appointments.show', $apt);
                                        @endphp
                                        <a href="{{ $showRoute }}" class="btn btn-outline" style="padding:4px 10px;font-size:12px">View</a>
                                        @if(auth()->user()->isAdmin() || auth()->user()->isReceptionist())
                                            <a href="{{ route('appointments.edit', $apt) }}" class="btn btn-outline" style="padding:4px 10px;font-size:12px">Edit</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" style="text-align:center;color:var(--gray-400);padding:40px">No appointments found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    @if($appointments->hasPages())
        <div style="margin-top:16px;display:flex;justify-content:center">
            {{ $appointments->links() }}
        </div>
    @endif
@endsection
