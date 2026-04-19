@extends('layouts.app')

@section('title', 'Enter Results — ' . $report->report_number)
@section('breadcrumb', 'Home / Reports / ' . $report->report_number . ' / Enter Results')

@section('content')

    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Enter Results — {{ $report->report_number }}</h2>
            <p>Patient: <strong>{{ $report->patient?->name }}</strong> ({{ $report->patient?->mr_number }}) · {{ ucfirst($report->patient?->gender) }} · {{ $report->patient?->age }} years</p>
        </div>
        <a href="{{ route('reports.show', $report) }}" class="btn btn-outline">← Back to Report</a>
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

    @if ($errors->any())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            Please fix the errors below and try again.
        </div>
    @endif

    <form method="POST" action="{{ route('reports.results.save', $report) }}" id="resultsForm">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3>Test Result Entry</h3>
                <span style="font-size:13px;color:var(--gray-500)">
                    Enter numeric values for each test. Flags are calculated automatically based on the patient's gender-specific normal ranges.
                </span>
            </div>
            <div class="card-body" style="padding:0">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Test Name</th>
                                <th>Category</th>
                                <th>Unit</th>
                                <th style="width:140px">Normal Min</th>
                                <th style="width:140px">Normal Max</th>
                                <th style="width:180px">Result Value</th>
                                <th style="width:80px">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($report->reportTests as $rt)
                                <tr class="result-entry-row" data-min="{{ $rt->normal_min }}" data-max="{{ $rt->normal_max }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td style="font-weight:600">{{ $rt->test?->name }}</td>
                                    <td>
                                        <span class="role-badge role-technician">{{ $rt->test?->category?->name ?? '—' }}</span>
                                    </td>
                                    <td>{{ $rt->test?->unit ?? '—' }}</td>
                                    <td>
                                        @if ($rt->normal_min !== null)
                                            <span style="color:var(--accent-dark);font-weight:500">{{ number_format($rt->normal_min, 2) }}</span>
                                        @else
                                            <span style="color:var(--gray-400)">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($rt->normal_max !== null)
                                            <span style="color:var(--accent-dark);font-weight:500">{{ number_format($rt->normal_max, 2) }}</span>
                                        @else
                                            <span style="color:var(--gray-400)">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <input type="number"
                                               name="results[{{ $rt->id }}][result_value]"
                                               class="form-input result-input @error("results.{$rt->id}.result_value") is-invalid @enderror"
                                               value="{{ old("results.{$rt->id}.result_value", $rt->result_value) }}"
                                               step="0.0001"
                                               min="0"
                                               placeholder="Enter value"
                                               style="width:100%;padding:8px 12px;font-size:14px;font-weight:600">
                                        @error("results.{$rt->id}.result_value")
                                            <span class="form-error" style="font-size:11px">{{ $message }}</span>
                                        @enderror
                                    </td>
                                    <td>
                                        <span class="live-flag" style="font-weight:600;font-size:12px">—</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="form-actions" style="margin-top:20px;display:flex;gap:8px">
            <button type="submit" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save Results
            </button>
            <a href="{{ route('reports.show', $report) }}" class="btn btn-outline">Cancel</a>
        </div>

        {{-- Flag Legend --}}
        <div class="card" style="margin-top:20px">
            <div class="card-body" style="padding:14px 24px">
                <strong style="font-size:12px;color:var(--gray-600);text-transform:uppercase;letter-spacing:.5px">Flag Legend:</strong>
                <div style="display:flex;gap:20px;margin-top:8px;font-size:13px">
                    <span><span class="report-flag report-flag-high">HIGH ↑</span> — Result above normal maximum</span>
                    <span><span class="report-flag report-flag-low">LOW ↓</span> — Result below normal minimum</span>
                    <span><span class="report-flag report-flag-normal">Normal</span> — Result within normal range</span>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
<script>
    // Live flag preview as technician types
    document.querySelectorAll('.result-input').forEach(input => {
        input.addEventListener('input', function() {
            const row = this.closest('.result-entry-row');
            const min = parseFloat(row.dataset.min);
            const max = parseFloat(row.dataset.max);
            const val = parseFloat(this.value);
            const flagEl = row.querySelector('.live-flag');

            if (isNaN(val) || this.value === '') {
                flagEl.textContent = '—';
                flagEl.className = 'live-flag';
                flagEl.style.color = 'var(--gray-400)';
                return;
            }

            if (!isNaN(min) && val < min) {
                flagEl.textContent = 'LOW ↓';
                flagEl.className = 'live-flag flag-low';
                flagEl.style.color = '';
            } else if (!isNaN(max) && val > max) {
                flagEl.textContent = 'HIGH ↑';
                flagEl.className = 'live-flag flag-high';
                flagEl.style.color = '';
            } else if (!isNaN(min) || !isNaN(max)) {
                flagEl.textContent = 'Normal';
                flagEl.className = 'live-flag flag-normal';
                flagEl.style.color = '';
            } else {
                flagEl.textContent = '—';
                flagEl.className = 'live-flag';
                flagEl.style.color = 'var(--gray-400)';
            }
        });

        // Trigger on load
        input.dispatchEvent(new Event('input'));
    });
</script>
@endsection
