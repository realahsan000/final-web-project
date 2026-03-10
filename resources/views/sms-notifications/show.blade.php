@extends('layouts.app')

@section('title', 'SMS Details')
@section('breadcrumb', 'Home / Admin / SMS Notifications / Details')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>SMS Notification Details</h2>
            <p>View complete details of this SMS message</p>
        </div>
        <div style="display:flex;gap:8px">
            <a href="{{ route('admin.sms-notifications.index') }}" class="btn btn-outline" style="display:flex;align-items:center;gap:6px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to List
            </a>
            @if($smsNotification->isFailed() || $smsNotification->isPending())
                <form method="POST" action="{{ route('admin.sms-notifications.resend', $smsNotification) }}" onsubmit="return confirm('Resend this SMS?')">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="display:flex;align-items:center;gap:6px">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                        Resend SMS
                    </button>
                </form>
            @endif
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

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        {{-- SMS Information --}}
        <div class="card">
            <div class="card-header">
                <h3>Message Information</h3>
            </div>
            <div class="card-body" style="padding:0">
                <table class="data-table" style="table-layout:fixed">
                    <tbody>
                        <tr>
                            <td style="width:140px;font-weight:600;color:var(--gray-600)">Status</td>
                            <td>
                                @if($smsNotification->isSent())
                                    <span class="status completed">Sent</span>
                                @elseif($smsNotification->isFailed())
                                    <span class="status" style="background:rgba(239,68,68,0.1);color:#ef4444">Failed</span>
                                @else
                                    <span class="status" style="background:rgba(245,158,11,0.1);color:#f59e0b">Pending</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;color:var(--gray-600)">Phone Number</td>
                            <td>{{ $smsNotification->phone_number }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;color:var(--gray-600)">Sent At</td>
                            <td>{{ $smsNotification->sent_at ? $smsNotification->sent_at->format('M d, Y H:i:s') : '—' }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;color:var(--gray-600)">Created At</td>
                            <td>{{ $smsNotification->created_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;color:var(--gray-600)">Updated At</td>
                            <td>{{ $smsNotification->updated_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Patient Information --}}
        <div class="card">
            <div class="card-header">
                <h3>Patient Information</h3>
            </div>
            <div class="card-body" style="padding:0">
                <table class="data-table" style="table-layout:fixed">
                    <tbody>
                        @if($smsNotification->patient)
                            <tr>
                                <td style="width:140px;font-weight:600;color:var(--gray-600)">Patient Name</td>
                                <td><strong>{{ $smsNotification->patient->name }}</strong></td>
                            </tr>
                            <tr>
                                <td style="font-weight:600;color:var(--gray-600)">MR Number</td>
                                <td>{{ $smsNotification->patient->mr_number }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:600;color:var(--gray-600)">Phone</td>
                                <td>{{ $smsNotification->patient->phone ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:600;color:var(--gray-600)">Gender</td>
                                <td>{{ ucfirst($smsNotification->patient->gender ?? '—') }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:600;color:var(--gray-600)">Age</td>
                                <td>{{ $smsNotification->patient->age ?? '—' }}</td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="2" style="text-align:center;color:var(--gray-400);padding:20px">Patient record not found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Message Content --}}
    <div class="card" style="margin-top:16px">
        <div class="card-header">
            <h3>Message Content</h3>
        </div>
        <div class="card-body">
            <div style="background:var(--gray-50);border:1px solid var(--gray-200);border-radius:8px;padding:16px;font-size:14px;line-height:1.6;white-space:pre-wrap">{{ $smsNotification->message }}</div>
        </div>
    </div>

    {{-- Provider Response --}}
    @if($smsNotification->provider_response)
        <div class="card" style="margin-top:16px">
            <div class="card-header">
                <h3>Provider Response</h3>
            </div>
            <div class="card-body">
                <div style="background:{{ $smsNotification->isFailed() ? 'rgba(239,68,68,0.05)' : 'var(--gray-50)' }};border:1px solid {{ $smsNotification->isFailed() ? '#fca5a5' : 'var(--gray-200)' }};border-radius:8px;padding:16px;font-size:13px;font-family:monospace;line-height:1.6;white-space:pre-wrap;color:{{ $smsNotification->isFailed() ? '#991b1b' : 'var(--gray-600)' }}">{{ $smsNotification->provider_response }}</div>
            </div>
        </div>
    @endif

    {{-- Delete --}}
    <div style="margin-top:16px;display:flex;justify-content:flex-end">
        <form method="POST" action="{{ route('admin.sms-notifications.destroy', $smsNotification) }}" onsubmit="return confirm('Delete this SMS log? This cannot be undone.')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#fca5a5;display:flex;align-items:center;gap:6px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                Delete This Log
            </button>
        </form>
    </div>
@endsection
