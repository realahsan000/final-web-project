@extends('layouts.app')

@section('title', 'Report — ' . $report->report_number)
@section('breadcrumb', 'Home / Reports / ' . $report->report_number)

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Report {{ $report->report_number }}</h2>
            <p>Created on {{ $report->created_at?->format('d M Y, h:i A') }} by {{ $report->creator?->name ?? '—' }}</p>
        </div>
        <div style="display:flex;gap:8px">
            @if ((auth()->user()->isAdmin() || auth()->user()->isTechnician()) && $report->isEditableBy(auth()->user()))
                <a href="{{ route('reports.results.enter', $report) }}" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit Results
                </a>
            @endif
            @if (auth()->user()->isReceptionist() && !auth()->user()->isAdmin())
                <a href="{{ route('reports.readonly') }}" class="btn btn-outline">← Back to Reports</a>
            @else
                <a href="{{ route('reports.index') }}" class="btn btn-outline">← Back to Reports</a>
            @endif
        </div>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Report Info Cards --}}
    <div class="stats-grid" style="grid-template-columns:repeat(4, 1fr)">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value" style="font-size:16px">{{ $report->patient?->name }}</span>
                <span class="stat-label">{{ $report->patient?->mr_number }} · {{ ucfirst($report->patient?->gender) }} · {{ $report->patient?->age }}y</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value" style="font-size:16px">{{ $report->report_date?->format('d M Y') }}</span>
                <span class="stat-label">Report Date</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 3h6v11l-3 3-3-3V3z"/><path d="M6 21h12"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value" style="font-size:16px">{{ $report->reportTests?->count() }}</span>
                <span class="stat-label">Tests Ordered</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon {{ $report->isCompleted() ? 'green' : 'orange' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value" style="font-size:16px">
                    @if ($report->isCompleted())
                        <span class="status completed">Completed</span>
                    @else
                        <span class="status pending">Pending</span>
                    @endif
                </span>
                <span class="stat-label">Report Status</span>
            </div>
        </div>
    </div>

    @if ($report->doctor)
        <div class="card" style="margin-bottom:20px">
            <div class="card-body" style="padding:14px 24px;font-size:13px">
                <strong>Referring Doctor:</strong> {{ $report->doctor?->name }}
            </div>
        </div>
    @endif

    {{-- Test Results Table --}}
    <div class="card">
        <div class="card-header">
            <h3>Test Results</h3>
            @if ($report->isPending() && (auth()->user()->isAdmin() || auth()->user()->isTechnician()) && !auth()->user()->isReceptionist())
                <form method="POST" action="{{ route('reports.complete', $report) }}" style="display:inline" onsubmit="return confirm('Mark this report as completed? It will be locked from editing (except by Admin).')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary" style="padding:6px 14px;font-size:12px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Mark as Completed
                    </button>
                </form>
            @endif
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Test Name</th>
                            <th>Category</th>
                            <th>Result</th>
                            <th>Unit</th>
                            <th>Normal Range</th>
                            <th>Flag</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($report->reportTests as $rt)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td style="font-weight:600">{{ $rt->test?->name }}</td>
                                <td>
                                    <span class="role-badge role-technician">{{ $rt->test?->category?->name ?? '—' }}</span>
                                </td>
                                <td>
                                    @if ($rt->hasResult())
                                        <span class="{{ $rt->getFlagClass() }}" style="font-weight:700;font-size:14px">
                                            {{ number_format($rt->result_value, 2) }}
                                        </span>
                                    @else
                                        <span style="color:var(--gray-400);font-style:italic">Not entered</span>
                                    @endif
                                </td>
                                <td>{{ $rt->unit_snapshot ?? $rt->test?->unit ?? '—' }}</td>
                                <td>
                                    @if ($rt->normal_min !== null && $rt->normal_max !== null)
                                        {{ number_format($rt->normal_min, 2) }} – {{ number_format($rt->normal_max, 2) }}
                                    @elseif ($rt->normal_min !== null)
                                        ≥ {{ number_format($rt->normal_min, 2) }}
                                    @elseif ($rt->normal_max !== null)
                                        ≤ {{ number_format($rt->normal_max, 2) }}
                                    @else
                                        <span style="color:var(--gray-400)">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($rt->flag)
                                        @if ($rt->isHigh())
                                            <span class="report-flag report-flag-high">HIGH ↑</span>
                                        @elseif ($rt->isLow())
                                            <span class="report-flag report-flag-low">LOW ↓</span>
                                        @else
                                            <span class="report-flag report-flag-normal">Normal</span>
                                        @endif
                                    @else
                                        <span style="color:var(--gray-400)">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- R25: QR Code Verification Section --}}
    @if ($report->isCompleted() && $report->qr_code_path)
        <div class="card" style="margin-top:20px">
            <div class="card-header">
                <h3>QR Code Verification</h3>
            </div>
            <div class="card-body" style="text-align:center;padding:24px">
                <img src="{{ asset('storage/qrcodes/' . $report->qr_code_path) }}"
                     alt="QR Code for report verification"
                     style="width:200px;height:200px;border:1px solid var(--gray-200);border-radius:8px;padding:8px">
                <p style="margin-top:12px;font-size:13px;color:var(--gray-500)">
                    Scan QR Code to verify report authenticity
                </p>
                <p style="margin-top:6px;font-size:11px;color:var(--gray-400);word-break:break-all">
                    {{ url('/verify-report/' . $report->verification_token) }}
                </p>
            </div>
        </div>
    @endif
@endsection
