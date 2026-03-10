@extends('layouts.patient')

@section('title', 'My Reports')
@section('breadcrumb', 'Patient Portal › Reports')

@section('content')
    <div class="page-header">
        <h2>My Lab Reports</h2>
        <p>View and download your completed lab reports.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Completed Reports</h3>
            <span style="font-size:12px;color:var(--gray-400);">{{ $reports->total() }} report(s) found</span>
        </div>
        <div class="card-body" style="padding:0;">
            @if($reports->isEmpty())
                <div class="placeholder-content">
                    <div class="placeholder-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <h3>No Reports Available</h3>
                    <p>Your completed lab reports will appear here once they are ready.</p>
                </div>
            @else
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Report #</th>
                                <th>Report Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $report)
                                <tr>
                                    <td style="font-weight:600;color:var(--gray-900);">{{ $report->report_number }}</td>
                                    <td>{{ $report->report_date->format('M d, Y') }}</td>
                                    <td><span class="status completed">Completed</span></td>
                                    <td>
                                        @if($report->pdf_file_path)
                                            <a href="{{ route('patient.reports.download', $report->id) }}" class="btn btn-primary" style="font-size:12px;padding:6px 14px;">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                                Download PDF
                                            </a>
                                        @else
                                            <span style="font-size:12px;color:var(--gray-400);">PDF not available</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($reports->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--gray-100);display:flex;justify-content:center;">
                        {{ $reports->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
