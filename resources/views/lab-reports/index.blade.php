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

    {{-- Search & Filter --}}
    <div class="card" style="margin-bottom: 1.5rem">
        <div class="card-body">
            <form method="GET" action="{{ route('lab-reports.index') }}" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
                <div style="flex:1;min-width:200px">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Report number, patient name, MR#…" value="{{ request('search') }}">
                </div>
                <div style="min-width:150px">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">All</option>
                        <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="{{ route('lab-reports.index') }}" class="btn btn-outline">Clear</a>
            </form>
        </div>
    </div>

    {{-- Reports Table --}}
    <div class="card">
        <div class="card-header">
            <h3>Reports ({{ $reports->total() }})</h3>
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
                            <th>Results</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr>
                                <td><strong>{{ $report->report_number }}</strong></td>
                                <td>{{ $report->patient->name }}</td>
                                <td>{{ $report->patient->mr_number }}</td>
                                <td>{{ $report->visit->visit_date->format('d M Y') }}</td>
                                <td>{{ $report->report_date->format('d M Y') }}</td>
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
                                    No lab reports found. <a href="{{ route('lab-reports.create') }}">Create one</a>.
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
@endsection
