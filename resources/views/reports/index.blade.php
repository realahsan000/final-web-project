@extends('layouts.app')

@section('title', 'Reports')
@section('breadcrumb', 'Home / Reports')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem">
        <div>
            <h2 style="font-weight:800;color:#1e293b;margin:0">Laboratory Reports</h2>
            <p style="color:#64748b;margin:4px 0 0 0">Patient history and finalized results</p>
        </div>
        {{-- Removed New Report button as requested --}}
    </div>

    {{-- Period Filter Tabs --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1.5rem">
        <div style="display:inline-flex;background:#f1f5f9;padding:4px;border-radius:12px;gap:4px">
            <a href="{{ route('reports.index', array_merge(request()->query(), ['period' => 'today'])) }}" 
               style="padding:8px 24px;border-radius:10px;text-decoration:none;font-size:14px;font-weight:600;transition:0.2s;{{ $period === 'today' ? 'background:#fff;color:#0d9488;box-shadow:0 2px 4px rgba(0,0,0,0.05)' : 'color:#64748b' }}">Today</a>
            <a href="{{ route('reports.index', array_merge(request()->query(), ['period' => 'weekly'])) }}" 
               style="padding:8px 24px;border-radius:10px;text-decoration:none;font-size:14px;font-weight:600;transition:0.2s;{{ $period === 'weekly' ? 'background:#fff;color:#0d9488;box-shadow:0 2px 4px rgba(0,0,0,0.05)' : 'color:#64748b' }}">Weekly</a>
            <a href="{{ route('reports.index', array_merge(request()->query(), ['period' => 'monthly'])) }}" 
               style="padding:8px 24px;border-radius:10px;text-decoration:none;font-size:14px;font-weight:600;transition:0.2s;{{ $period === 'monthly' ? 'background:#fff;color:#0d9488;box-shadow:0 2px 4px rgba(0,0,0,0.05)' : 'color:#64748b' }}">Monthly</a>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" style="display:flex;gap:10px;align-items:center;flex:1;max-width:600px">
            {{-- Preserve current status and period filters --}}
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            @if(request('period'))
                <input type="hidden" name="period" value="{{ request('period') }}">
            @endif
            
            <div style="position:relative;flex:1">
                <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <input type="text" name="search" class="form-input" placeholder="Search Patient, MRN or Report #..." value="{{ request('search') }}" style="padding-left:40px;border-radius:10px;height:45px">
            </div>

            <div style="width:160px">
                <select name="status" class="form-input form-select" style="border-radius:10px;height:45px">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary" style="height:45px;border-radius:10px;padding:0 20px">Filter</button>
            @if (request('search') || request('status'))
                <a href="{{ route('reports.index', ['period' => $period]) }}" class="btn btn-outline" style="height:45px;border-radius:10px;display:flex;align-items:center">Clear</a>
            @endif
        </form>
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
                                <td colspan="9" style="text-align:center;padding:60px;color:#94a3b8">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin-bottom:15px;opacity:0.3"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                    <p style="margin:0;font-size:16px;font-weight:500">No reports found for the selected timeframe.</p>
                                    <p style="margin:5px 0 20px 0;font-size:13px">Reports are created automatically when you bill a patient.</p>
                                    <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm">Register New Patient</a>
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
