@extends('layouts.patient')

@section('title', 'Dashboard')
@section('breadcrumb', 'Patient Portal › Dashboard')

@section('content')
    {{-- Welcome Banner --}}
    <div style="background:linear-gradient(135deg, var(--primary-600), var(--primary-800));border-radius:var(--radius-lg);padding:28px 32px;margin-bottom:28px;color:#fff;position:relative;overflow:hidden;">
        <div style="position:absolute;top:-30%;right:-5%;width:200px;height:200px;background:rgba(255,255,255,.08);border-radius:50%;"></div>
        <div style="position:absolute;bottom:-40%;right:10%;width:150px;height:150px;background:rgba(255,255,255,.05);border-radius:50%;"></div>
        <div style="position:relative;z-index:1;">
            <h2 style="font-size:22px;font-weight:700;margin-bottom:4px;">Welcome back, {{ $patient->name }}!</h2>
            <p style="font-size:14px;opacity:.85;margin:0;">MR# {{ $patient->mr_number }} &nbsp;•&nbsp; Here's your health overview</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $totalReports }}</span>
                <span class="stat-label">Completed Reports</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $totalAppointments }}</span>
                <span class="stat-label">Total Appointments</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $pendingAppts }}</span>
                <span class="stat-label">Pending Appointments</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $unreadCount }}</span>
                <span class="stat-label">Unread Notifications</span>
            </div>
        </div>
    </div>

    <div class="grid-2">
        {{-- Recent Reports --}}
        <div class="card">
            <div class="card-header">
                <h3>Recent Reports</h3>
                <a href="{{ route('patient.reports') }}" class="btn btn-outline" style="font-size:12px;padding:5px 12px;">View All</a>
            </div>
            <div class="card-body" style="padding:0;">
                @if($recentReports->isEmpty())
                    <div style="padding:40px 24px;text-align:center;color:var(--gray-400);">
                        <p>No completed reports yet.</p>
                    </div>
                @else
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Report #</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentReports as $report)
                                <tr>
                                    <td style="font-weight:600;">{{ $report->report_number }}</td>
                                    <td>{{ $report->report_date->format('M d, Y') }}</td>
                                    <td><span class="status completed">Completed</span></td>
                                    <td>
                                        @if($report->pdf_file_path)
                                            <a href="{{ route('patient.reports.download', $report->id) }}" class="btn btn-outline" style="font-size:11px;padding:4px 10px;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                                PDF
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        {{-- Upcoming Appointments --}}
        <div class="card">
            <div class="card-header">
                <h3>Upcoming Appointments</h3>
                <a href="{{ route('patient.appointments') }}" class="btn btn-outline" style="font-size:12px;padding:5px 12px;">View All</a>
            </div>
            <div class="card-body" style="padding:0;">
                @if($upcomingAppointments->isEmpty())
                    <div style="padding:40px 24px;text-align:center;color:var(--gray-400);">
                        <p>No upcoming appointments.</p>
                        <a href="{{ route('appointments.book') }}" class="btn btn-primary" style="margin-top:12px;font-size:12px;">Book Appointment</a>
                    </div>
                @else
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingAppointments as $appt)
                                <tr>
                                    <td style="font-weight:600;">{{ $appt->appointment_date->format('M d, Y') }}</td>
                                    <td>{{ $appt->appointment_time }}</td>
                                    <td>
                                        <span class="status {{ $appt->status }}">
                                            {{ ucfirst($appt->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    {{-- Notifications --}}
    <div class="card" style="margin-top:0;">
        <div class="card-header">
            <h3>Recent Notifications</h3>
            @if($unreadCount > 0)
                <span style="background:var(--danger);color:#fff;font-size:11px;padding:2px 8px;border-radius:10px;">{{ $unreadCount }} unread</span>
            @endif
        </div>
        <div class="card-body" style="padding:0;">
            @if($recentNotifications->isEmpty())
                <div style="padding:40px 24px;text-align:center;color:var(--gray-400);">
                    <p>No recent notifications.</p>
                </div>
            @else
                <div style="max-height:400px;overflow-y:auto;">
                    @foreach($recentNotifications as $notif)
                        <div style="display:flex;align-items:flex-start;gap:14px;padding:14px 24px;border-bottom:1px solid var(--gray-100);{{ $notif->isRead() ? 'opacity:.7;' : 'background:var(--primary-50);' }}">
                            <div style="width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;
                                {{ $notif->typeColor() === 'green' ? 'background:#d1fae5;color:#065f46;' : ($notif->typeColor() === 'blue' ? 'background:var(--primary-100);color:var(--primary-700);' : 'background:#fee2e2;color:#991b1b;') }}">
                                @if($notif->type === 'report_completed')
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                @elseif($notif->type === 'appointment_confirmed')
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                @else
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                @endif
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:600;font-size:13px;color:var(--gray-800);">{{ $notif->title }}</div>
                                <div style="font-size:12.5px;color:var(--gray-500);margin-top:2px;">{{ $notif->message }}</div>
                                <div style="font-size:11px;color:var(--gray-400);margin-top:4px;">{{ $notif->created_at->diffForHumans() }}</div>
                            </div>
                            @if(!$notif->isRead())
                                <form method="POST" action="{{ route('patient.notifications.read', $notif->id) }}" style="flex-shrink:0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline" style="font-size:11px;padding:3px 8px;" title="Mark as read">✓</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
