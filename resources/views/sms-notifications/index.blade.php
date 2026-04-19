@extends('layouts.app')

@section('title', 'SMS Notifications')
@section('breadcrumb', 'Home / Admin / SMS Notifications')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>SMS Notifications</h2>
            <p>Monitor and manage SMS messages sent to patients</p>
        </div>
    </div>

    {{-- Success / Error Messages --}}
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
    @if(session('info'))
        <div style="background:#dbeafe;border:1px solid #93c5fd;color:#1e40af;padding:12px 16px;border-radius:8px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            {{ session('info') }}
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $totalCount }}</span>
                <span class="stat-label">Total SMS</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $sentCount }}</span>
                <span class="stat-label">Sent</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(239,68,68,0.1)">
                <svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $failedCount }}</span>
                <span class="stat-label">Failed</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">{{ $pendingCount }}</span>
                <span class="stat-label">Pending</span>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card" style="margin-bottom:16px">
        <div class="card-body" style="padding:12px 16px">
            <form method="GET" action="{{ route('admin.sms-notifications.index') }}" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
                <div style="flex:1;min-width:200px">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by patient name or phone…" class="form-control" style="width:100%;padding:8px 12px;border:1px solid var(--gray-200);border-radius:6px;font-size:14px">
                </div>
                <select name="status" class="form-control" style="padding:8px 12px;border:1px solid var(--gray-200);border-radius:6px;font-size:14px;min-width:140px">
                    <option value="">All Statuses</option>
                    <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
                <button type="submit" class="btn btn-primary" style="padding:8px 16px;font-size:14px">Filter</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.sms-notifications.index') }}" class="btn btn-outline" style="padding:8px 16px;font-size:14px">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Today's Reports SMS Tracker --}}
    <div class="card" style="margin-bottom:16px;">
        <div class="card-header">
            <h3>Today's Reports SMS Status</h3>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Report #</th>
                            <th>Patient Name</th>
                            <th>MR Number</th>
                            <th>Phone</th>
                            <th>SMS Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($todaysReports as $report)
                            @php
                                // Check if this patient got an SMS today
                                $smsLog = \App\Models\SmsNotification::where('patient_id', $report->patient_id)
                                    ->whereDate('created_at', now()->toDateString())
                                    ->latest()
                                    ->first();
                            @endphp
                            <tr>
                                <td><strong>{{ $report->report_number }}</strong></td>
                                <td>{{ $report->patient?->name ?? '—' }}</td>
                                <td>{{ $report->patient?->mr_number ?? '—' }}</td>
                                <td>{{ $report->patient?->phone ?? '—' }}</td>
                                <td>
                                    @if($smsLog && $smsLog->isSent())
                                        <span class="status completed">Sent</span>
                                    @elseif($smsLog && $smsLog->isFailed())
                                        <span class="status" style="background:rgba(239,68,68,0.1);color:#ef4444">Failed</span>
                                    @else
                                        <span class="status" style="background:rgba(245,158,11,0.1);color:#f59e0b">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$smsLog || !$smsLog->isSent())
                                        <a href="{{ route('lab-reports.show', $report) }}" class="btn btn-outline" style="padding:4px 10px;font-size:12px;color:var(--accent);border-color:var(--accent);display:flex;align-items:center;gap:4px; max-width:120px;justify-content:center;">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                            Send SMS
                                        </a>
                                    @else
                                        <span style="font-size:12px;color:var(--gray-500)">Message Details Sent</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;color:var(--gray-400);padding:24px">No lab reports found for today.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SMS Table --}}
    <div class="card">
        <div class="card-header">
            <h3>SMS Log</h3>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Sent At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notifications as $sms)
                            <tr style="{{ $sms->isFailed() ? 'background:rgba(239,68,68,0.05)' : '' }}">
                                <td>
                                    <strong>{{ $sms->patient->name ?? '—' }}</strong>
                                </td>
                                <td style="font-size:13px">{{ $sms->phone_number }}</td>
                                <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:13px;color:var(--gray-500)" title="{{ $sms->message }}">
                                    {{ Str::limit($sms->message, 60) }}
                                </td>
                                <td>
                                    @if($sms->isSent())
                                        <span class="status completed">Sent</span>
                                    @elseif($sms->isFailed())
                                        <span class="status" style="background:rgba(239,68,68,0.1);color:#ef4444">Failed</span>
                                    @else
                                        <span class="status" style="background:rgba(245,158,11,0.1);color:#f59e0b">Pending</span>
                                    @endif
                                </td>
                                <td style="font-size:12px;color:var(--gray-500)">
                                    {{ $sms->sent_at ? $sms->sent_at->format('M d, Y H:i') : '—' }}
                                </td>
                                <td>
                                    <div style="display:flex;gap:4px;flex-wrap:wrap">
                                        <a href="{{ route('admin.sms-notifications.show', $sms) }}" class="btn btn-outline" style="padding:4px 10px;font-size:12px;display:flex;align-items:center;gap:4px">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            View
                                        </a>
                                        @if($sms->isFailed() || $sms->isPending())
                                            <form method="POST" action="{{ route('admin.sms-notifications.resend', $sms) }}" onsubmit="return confirm('Resend this SMS?')" style="display:inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline" style="padding:4px 10px;font-size:12px;color:var(--accent);border-color:var(--accent);display:flex;align-items:center;gap:4px">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                                                    Resend
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.sms-notifications.destroy', $sms) }}" onsubmit="return confirm('Delete this SMS log?')" style="display:inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline" style="padding:4px 10px;font-size:12px;color:#ef4444;border-color:#fca5a5;display:flex;align-items:center;gap:4px">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;color:var(--gray-400);padding:40px">No SMS notifications found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    @if($notifications->hasPages())
        <div style="margin-top:16px;display:flex;justify-content:center">
            {{ $notifications->links() }}
        </div>
    @endif

    {{-- Info Card --}}
    <div class="card" style="margin-top:16px">
        <div class="card-body" style="padding:16px">
            <div style="display:flex;align-items:flex-start;gap:12px">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" style="flex-shrink:0;margin-top:2px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <div style="font-size:13px;color:var(--gray-600);line-height:1.6">
                    <strong style="color:var(--gray-700)">SMS Notification System</strong><br>
                    • SMS is automatically sent when a lab report is marked as <strong>Completed</strong><br>
                    • Failed messages can be retried using the <strong>Resend</strong> button<br>
                    • SMS provider is configured via <code>.env</code> variables (<code>SMS_PROVIDER</code>, <code>SMS_API_KEY</code>, etc.)<br>
                    • Messages are processed via Laravel queue for non-blocking operation
                </div>
            </div>
        </div>
    </div>
@endsection
