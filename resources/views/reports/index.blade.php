@extends('layouts.app')

@section('title', 'Reports')
@section('breadcrumb', 'Home / Reports')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Laboratory Reports</h2>
            <p>Manage patient reports and test results</p>
        </div>
        @if (auth()->user()->isAdmin() || auth()->user()->isTechnician())
            <a href="{{ route('reports.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                New Report
            </a>
        @endif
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

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px">
        <div class="card-body" style="padding:16px 24px">
            <form method="GET" action="{{ url()->current() }}" style="display:flex;gap:12px;align-items:flex-end">
                <div class="form-group" style="flex:1;margin:0">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-input" placeholder="Search by report #, patient name, or MR#..." value="{{ request('search') }}">
                </div>
                <div class="form-group" style="width:180px;margin:0">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="height:42px">Filter</button>
                @if (request('search') || request('status'))
                    <a href="{{ url()->current() }}" class="btn btn-outline" style="height:42px">Clear</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>All Reports</h3>
            <span style="font-size:13px;color:var(--gray-500)">{{ $reports->total() }} total</span>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Report #</th>
                            <th>Patient</th>
                            <th>MR Number</th>
                            <th>Date</th>
                            <th>Tests</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr>
                                <td>{{ $loop->iteration + ($reports->currentPage() - 1) * $reports->perPage() }}</td>
                                <td style="font-weight:600">{{ $report->report_number }}</td>
                                <td>{{ $report->patient?->name }}</td>
                                <td>
                                    <span class="role-badge role-technician">{{ $report->patient?->mr_number }}</span>
                                </td>
                                <td>{{ $report->report_date?->format('d M Y') }}</td>
                                <td>{{ $report->report_tests_count }}</td>
                                <td>
                                    @if ($report->isCompleted())
                                        <span class="status completed">Completed</span>
                                    @else
                                        <span class="status pending">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $report->creator?->name ?? '—' }}</td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('reports.show', $report) }}" class="action-btn edit" title="View Report">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>
                                        @if ((auth()->user()->isAdmin() || auth()->user()->isTechnician()) && $report->isEditableBy(auth()->user()))
                                            <a href="{{ route('reports.results.enter', $report) }}" class="action-btn edit" title="Enter Results">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align:center;padding:40px;color:var(--gray-400)">
                                    No reports found. Create your first report to get started.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($reports->hasPages())
        <div class="pagination-wrapper">
            {{ $reports->links() }}
        </div>
    @endif
@endsection
