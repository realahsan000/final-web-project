@extends('layouts.app')

@section('title', 'Appointment Details')
@section('breadcrumb', 'Home / Appointments / Details')

@section('content')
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

    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Appointment #{{ $appointment->id }}</h2>
            <p>Detailed view of this appointment</p>
        </div>
        <div style="display:flex;gap:8px">
            @if(auth()->user()->isAdmin() || auth()->user()->isReceptionist())
                <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-outline" style="display:flex;align-items:center;gap:6px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                </a>
            @endif
            <a href="{{ auth()->user()->isTechnician() && !auth()->user()->isAdmin() ? route('appointments.readonly') : route('appointments.index') }}" class="btn btn-outline">← Back</a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        {{-- Appointment Info --}}
        <div class="card">
            <div class="card-header"><h3>Appointment Information</h3></div>
            <div class="card-body">
                <table style="width:100%;font-size:14px">
                    <tr style="border-bottom:1px solid var(--gray-100)">
                        <td style="padding:10px 0;font-weight:600;color:var(--gray-500);width:130px">Date</td>
                        <td style="padding:10px 0">{{ $appointment->appointment_date->format('l, M d, Y') }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid var(--gray-100)">
                        <td style="padding:10px 0;font-weight:600;color:var(--gray-500)">Time</td>
                        <td style="padding:10px 0">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid var(--gray-100)">
                        <td style="padding:10px 0;font-weight:600;color:var(--gray-500)">Status</td>
                        <td style="padding:10px 0">
                            @php
                                $colors = [
                                    'pending'   => 'background:rgba(234,179,8,0.1);color:#b45309',
                                    'confirmed' => 'background:rgba(16,185,129,0.1);color:#065f46',
                                    'completed' => 'background:rgba(13,148,136,0.1);color:var(--accent-dark)',
                                    'cancelled' => 'background:rgba(239,68,68,0.1);color:#991b1b',
                                ];
                            @endphp
                            <span class="status" style="{{ $colors[$appointment->status] ?? '' }}">{{ ucfirst($appointment->status) }}</span>
                        </td>
                    </tr>
                    <tr style="border-bottom:1px solid var(--gray-100)">
                        <td style="padding:10px 0;font-weight:600;color:var(--gray-500)">Created By</td>
                        <td style="padding:10px 0">{{ $appointment->creator->name ?? 'Online Booking' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;font-weight:600;color:var(--gray-500)">Notes</td>
                        <td style="padding:10px 0">{{ $appointment->notes ?? '—' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Patient Info --}}
        <div class="card">
            <div class="card-header"><h3>Patient Information</h3></div>
            <div class="card-body">
                @if($appointment->patient)
                    <table style="width:100%;font-size:14px">
                        <tr style="border-bottom:1px solid var(--gray-100)">
                            <td style="padding:10px 0;font-weight:600;color:var(--gray-500);width:130px">Name</td>
                            <td style="padding:10px 0">{{ $appointment->patient->name }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--gray-100)">
                            <td style="padding:10px 0;font-weight:600;color:var(--gray-500)">MR Number</td>
                            <td style="padding:10px 0">{{ $appointment->patient->mr_number ?? '—' }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--gray-100)">
                            <td style="padding:10px 0;font-weight:600;color:var(--gray-500)">Phone</td>
                            <td style="padding:10px 0">{{ $appointment->patient->phone }}</td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--gray-100)">
                            <td style="padding:10px 0;font-weight:600;color:var(--gray-500)">Gender</td>
                            <td style="padding:10px 0">{{ $appointment->patient->gender ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:10px 0;font-weight:600;color:var(--gray-500)">Age</td>
                            <td style="padding:10px 0">{{ $appointment->patient->age ?? '—' }}</td>
                        </tr>
                    </table>
                @else
                    <p style="color:var(--gray-400)">Patient information not available.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    @if(auth()->user()->isAdmin() || auth()->user()->isReceptionist())
    <div class="card" style="margin-top:16px">
        <div class="card-header"><h3>Quick Actions</h3></div>
        <div class="card-body">
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                @if($appointment->canTransitionTo('confirmed'))
                    <form method="POST" action="{{ route('appointments.update', $appointment) }}" onsubmit="return confirm('Confirm this appointment? An SMS will be sent to the patient.')">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" class="btn btn-primary" style="background:#10b981;border-color:#10b981;display:flex;align-items:center;gap:6px">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            Confirm Appointment
                        </button>
                    </form>
                @endif

                @if($appointment->canTransitionTo('completed'))
                    <form method="POST" action="{{ route('appointments.update', $appointment) }}" onsubmit="return confirm('Mark this appointment as completed?')">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="btn btn-primary" style="background:var(--accent);border-color:var(--accent);display:flex;align-items:center;gap:6px">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Mark Completed
                        </button>
                    </form>
                @endif

                @if($appointment->canTransitionTo('cancelled'))
                    <form method="POST" action="{{ route('appointments.update', $appointment) }}" onsubmit="return confirm('Cancel this appointment? An SMS notification will be sent.')">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#fca5a5;display:flex;align-items:center;gap:6px">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                            Cancel Appointment
                        </button>
                    </form>
                @endif
            </div>

            @if($appointment->isCompleted() || $appointment->isCancelled())
                <p style="color:var(--gray-400);font-size:13px;margin-top:12px">No further actions available — this appointment is {{ $appointment->status }}.</p>
            @endif
        </div>
    </div>
    @endif

    {{-- Timestamps --}}
    <div style="margin-top:12px;font-size:12px;color:var(--gray-400);text-align:right">
        Created: {{ $appointment->created_at->format('M d, Y H:i') }}
        @if($appointment->updated_at->ne($appointment->created_at))
            &nbsp;|&nbsp; Updated: {{ $appointment->updated_at->format('M d, Y H:i') }}
        @endif
    </div>
@endsection
