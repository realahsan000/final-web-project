@extends('layouts.patient')

@section('title', 'My Appointments')
@section('breadcrumb', 'Patient Portal › Appointments')

@section('content')
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start;">
        <div>
            <h2>My Appointments</h2>
            <p>View your appointment history and upcoming visits.</p>
        </div>
        <a href="{{ route('appointments.book') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Book Appointment
        </a>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body" style="padding:14px 24px;">
            <form method="GET" action="{{ route('patient.appointments') }}" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <label style="font-size:13px;font-weight:500;color:var(--gray-600);white-space:nowrap;">Status:</label>
                    <select name="status" style="padding:6px 12px;border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:13px;background:#fff;color:var(--gray-700);outline:none;">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <label style="font-size:13px;font-weight:500;color:var(--gray-600);white-space:nowrap;">Period:</label>
                    <select name="period" style="padding:6px 12px;border:1px solid var(--gray-200);border-radius:var(--radius-sm);font-size:13px;background:#fff;color:var(--gray-700);outline:none;">
                        <option value="">All Time</option>
                        <option value="upcoming" {{ request('period') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="past" {{ request('period') === 'past' ? 'selected' : '' }}>Past</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="font-size:12px;padding:6px 16px;">Filter</button>
                @if(request()->hasAny(['status', 'period']))
                    <a href="{{ route('patient.appointments') }}" style="font-size:12px;color:var(--gray-500);">Clear filters</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Appointments</h3>
            <span style="font-size:12px;color:var(--gray-400);">{{ $appointments->total() }} appointment(s)</span>
        </div>
        <div class="card-body" style="padding:0;">
            @if($appointments->isEmpty())
                <div class="placeholder-content">
                    <div class="placeholder-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <h3>No Appointments Found</h3>
                    <p>You don't have any appointments matching the current filters.</p>
                    <a href="{{ route('appointments.book') }}" class="btn btn-primary" style="margin-top:16px;">Book Your First Appointment</a>
                </div>
            @else
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $appt)
                                <tr>
                                    <td style="font-weight:600;color:var(--gray-900);">{{ $appt->appointment_date->format('M d, Y') }}</td>
                                    <td>{{ $appt->appointment_time }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($appt->status) {
                                                'pending' => 'pending',
                                                'confirmed' => 'processing',
                                                'completed' => 'completed',
                                                'cancelled' => 'pending',
                                                default => 'pending',
                                            };
                                        @endphp
                                        <span class="status {{ $statusClass }}" style="{{ $appt->status === 'cancelled' ? 'background:#fee2e2;color:#991b1b;' : '' }}">
                                            @if($appt->status === 'cancelled')
                                                <span style="width:6px;height:6px;border-radius:50%;background:#ef4444;display:inline-block;"></span>
                                            @endif
                                            {{ ucfirst($appt->status) }}
                                        </span>
                                    </td>
                                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;">{{ $appt->notes ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($appointments->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--gray-100);display:flex;justify-content:center;">
                        {{ $appointments->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
