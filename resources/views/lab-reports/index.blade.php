@extends('layouts.app')

@section('title', 'Lab Reports')
@section('breadcrumb', 'Home / Result Entry')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Lab Reports — Result Entry</h2>
            <p>Manage lab test reports and results</p>
        </div>
        <a href="{{ route('lab-reports.create') }}" class="btn btn-primary">+ Create Report</a>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    {{-- Search Bar --}}
    <div class="card" style="margin-bottom: 1rem">
        <div class="card-body">
            <form method="GET" action="{{ route('lab-reports.index') }}" id="searchForm" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
                {{-- Preserve current status filter --}}
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div style="flex:1;min-width:250px">
                    <label class="form-label">Search by Patient Name, Phone, MR Number or Report #</label>
                    <input type="text" name="search" class="form-control" placeholder="e.g. John Doe, 0300-1234567, LAB-2026-…" value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                @if(request('search'))
                    <a href="{{ route('lab-reports.index', ['status' => request('status')]) }}" class="btn btn-outline">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Status Tabs --}}
    @php
        $currentStatus = request('status', '');
        $currentSearch = request('search', '');
    @endphp
    <div style="display:flex;gap:8px;margin-bottom:1.5rem">
        <a href="{{ route('lab-reports.index', array_filter(['search' => $currentSearch])) }}"
           class="status-tab {{ $currentStatus === '' ? 'active' : '' }}">
            All
            <span class="tab-badge">{{ $totalCount }}</span>
        </a>
        <a href="{{ route('lab-reports.index', array_filter(['status' => 'Pending', 'search' => $currentSearch])) }}"
           class="status-tab pending {{ $currentStatus === 'Pending' ? 'active' : '' }}">
            Pending
            <span class="tab-badge">{{ $pendingCount }}</span>
        </a>
        <a href="{{ route('lab-reports.index', array_filter(['status' => 'Completed', 'search' => $currentSearch])) }}"
           class="status-tab completed {{ $currentStatus === 'Completed' ? 'active' : '' }}">
            Completed
            <span class="tab-badge">{{ $completedCount }}</span>
        </a>
    </div>

    {{-- Reports Table --}}
    <div class="card">
        <div class="card-header">
            <h3>
                @if($currentStatus === 'Pending')
                    Pending Reports
                @elseif($currentStatus === 'Completed')
                    Completed Reports
                @else
                    All Reports
                @endif
                ({{ $reports->total() }})
            </h3>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Report #</th>
                            <th>Patient</th>
                            <th>MR Number</th>
                            <th>Visit Date</th>
                            <th>Report Date</th>
                            <th>Tests</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr>
                                <td><strong>{{ $report->report_number }}</strong></td>
                                <td>
                                    <div style="font-weight:700;color:var(--text-primary)">{{ $report->patient?->name }}</div>
                                    @if($report->visit_number)
                                        <div style="font-size:10px;color:#0369a1;background:#e0f2fe;padding:1px 6px;border-radius:4px;display:inline-block;margin-top:2px;font-weight:600;border:1px solid #bae6fd">
                                            Visit #{{ $report->visit_number }}
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $report->patient?->mr_number }}</td>
                                <td>{{ $report->visit?->visit_date?->format('d M Y') }}</td>
                                <td>{{ $report->report_date?->format('d M Y') }}</td>
                                <td>{{ $report->results_count }} component(s)</td>
                                <td>
                                    <span class="status {{ $report->isCompleted() ? 'completed' : 'pending' }}">
                                        {{ $report->status }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px">
                                        <a href="{{ route('lab-reports.show', $report) }}" class="btn btn-outline btn-sm">View</a>
                                        @if ($report->isPending())
                                            <a href="{{ route('lab-reports.results.enter', $report) }}" class="btn btn-primary btn-sm">Enter Results</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align:center;padding:2rem;color:var(--text-secondary)">
                                    @if($currentStatus === 'Pending')
                                        No pending reports.
                                    @elseif($currentStatus === 'Completed')
                                        No completed reports.
                                    @else
                                        No lab reports found. <a href="{{ route('lab-reports.create') }}">Create one</a>.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($reports->hasPages())
        <div style="margin-top:1rem;display:flex;justify-content:center">
            {{ $reports->links() }}
        </div>
    @endif

    <style>
        .status-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            color: var(--text-secondary);
            background: var(--bg-card, #fff);
            border: 1px solid var(--border-color, #e5e7eb);
            transition: all 0.15s ease;
        }
        .status-tab:hover {
            border-color: var(--primary, #6366f1);
            color: var(--primary, #6366f1);
        }
        .status-tab.active {
            background: var(--primary, #6366f1);
            color: #fff;
            border-color: var(--primary, #6366f1);
        }
        .status-tab.active .tab-badge {
            background: rgba(255,255,255,0.25);
            color: #fff;
        }
        .status-tab.pending.active {
            background: #f59e0b;
            border-color: #f59e0b;
        }
        .status-tab.completed.active {
            background: #10b981;
            border-color: #10b981;
        }
        .tab-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 22px;
            padding: 0 6px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            background: var(--bg-hover, #f3f4f6);
            color: var(--text-secondary, #6b7280);
        }
    </style>
@endsection
