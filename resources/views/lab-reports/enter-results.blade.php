@extends('layouts.app')

@section('title', 'Enter Results — ' . $labReport->report_number)
@section('breadcrumb', 'Home / Result Entry / ' . $labReport->report_number . ' / Enter Results')

@section('content')
    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Report Info Header --}}
    <div class="card report-header-card" style="margin-bottom:1.5rem">
        <div class="card-body" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem">
            <div>
                <h2 style="margin:0">{{ $labReport->report_number }}</h2>
                <span style="color:var(--text-secondary)">
                    {{ $labReport->patient?->name }} ({{ $labReport->patient?->mr_number }})
                    · Visit: {{ $labReport->visit?->visit_date?->format('d M Y') }}
                </span>
            </div>
            <span class="status {{ $labReport->isCompleted() ? 'completed' : 'pending' }}">
                {{ $labReport->status }}
            </span>
        </div>
    </div>

    {{-- Demographic Reference Indicator --}}
    <div class="alert alert-info" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <strong>Reference Bounds Configured For:</strong> 
        @if($labReport->patient?->age < 18)
            Child (&lt; 18 yrs)
        @else
            Adult {{ ucfirst($labReport->patient?->gender) }} ({{ $labReport->patient?->age }} yrs)
        @endif
    </div>

    {{-- Result Entry Form --}}
    <form method="POST" action="{{ route('lab-reports.results.save', $labReport) }}" id="resultsForm">
        @csrf
        @method('PUT')

        <div id="resultsContainer">
            @php
                $groupedResults = $labReport->results?->groupBy('test_id');
                $testIndex = 0;
            @endphp

            @foreach ($groupedResults as $testId => $results)
                @php
                    $test = $results->first()->test;
                    $testIndex++;
                @endphp
                <div class="card test-card" style="margin-bottom:1.5rem" data-test-id="{{ $testId }}">
                    {{-- Department / Test Header --}}
                    <div class="card-header test-header">
                        <div>
                            <h3 style="margin:0;font-size:1.1rem">
                                {{ $test->name }}
                                @if ($test->short_name)
                                    <span class="test-short">({{ $test->short_name }})</span>
                                @endif
                            </h3>
                            <span class="test-category">{{ $test->category?->name ?? '' }}</span>
                        </div>
                    </div>

                    <div class="card-body" style="padding:0">
                        <div class="table-wrapper">
                            <table class="data-table component-table">
                                <thead>
                                    <tr>
                                        <th style="width:22%">Component</th>
                                        <th style="width:18%">Result Value</th>
                                        <th style="width:10%">Unit</th>
                                        <th style="width:13%;text-align:center" class="range-col">Low (Min)</th>
                                        <th style="width:13%;text-align:center" class="range-col">High (Max)</th>
                                        <th style="width:14%;text-align:center">Status</th>
                                        <th style="width:10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="component-rows">
                                    @foreach ($results as $idx => $result)
                                        @php
                                            // Fallback dummy values (10 and 50) if the DB holds NULL
                                            $minVal = $result->normal_range_min ?? 10.00;
                                            $maxVal = $result->normal_range_max ?? 50.00;
                                        @endphp
                                        <tr class="component-row" data-row-key="{{ $loop->parent->index }}_{{ $idx }}">
                                            <td>
                                                <input type="hidden" name="results[{{ $loop->parent->index }}_{{ $idx }}][test_id]" value="{{ $testId }}">
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][test_component_name]"
                                                    class="form-control" value="{{ old("results.{$loop->parent->index}_{$idx}.test_component_name", $result->test_component_name) }}"
                                                    placeholder="e.g. Hemoglobin" required>
                                            </td>
                                            <td>
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][result_value]"
                                                    class="form-control result-input" value="{{ old("results.{$loop->parent->index}_{$idx}.result_value", $result->result_value) }}"
                                                    placeholder="Enter value"
                                                    data-min="{{ $minVal }}"
                                                    data-max="{{ $maxVal }}">
                                            </td>
                                            <td>
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][unit]"
                                                    class="form-control unit-input" value="{{ old("results.{$loop->parent->index}_{$idx}.unit", $result->unit) }}"
                                                    placeholder="Unit" readonly style="background:var(--bg-hover,#f9fafb)">
                                            </td>
                                            <td style="text-align:center">
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][normal_range_min]"
                                                    class="form-control range-input" value="{{ old("results.{$loop->parent->index}_{$idx}.normal_range_min", $minVal) }}"
                                                    placeholder="—" readonly style="text-align:center;background:var(--bg-hover,#f9fafb)">
                                                <input type="hidden" name="results[{{ $loop->parent->index }}_{{ $idx }}][normal_range]"
                                                    value="{{ $result->normal_range ?? "10.00 - 50.00" }}">
                                            </td>
                                            <td style="text-align:center">
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][normal_range_max]"
                                                    class="form-control range-input" value="{{ old("results.{$loop->parent->index}_{$idx}.normal_range_max", $maxVal) }}"
                                                    placeholder="—" readonly style="text-align:center;background:var(--bg-hover,#f9fafb)">
                                            </td>
                                            <td style="text-align:center">
                                                <span class="status-badge" data-status="">—</span>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-outline btn-sm remove-row-btn" style="color:var(--danger,#ef4444)" title="Remove">
                                                    ✕
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="summary-row">
                                        <td colspan="7" style="padding:12px 16px">
                                            <div class="test-summary">
                                                <span class="summary-label">Summary:</span>
                                                <span class="summary-normal">0 Normal</span>
                                                <span class="summary-separator">·</span>
                                                <span class="summary-low">0 Low</span>
                                                <span class="summary-separator">·</span>
                                                <span class="summary-high">0 High</span>
                                                <span class="summary-separator">·</span>
                                                <span class="summary-pending">0 Pending</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>


        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom:1.5rem">
                <strong>Please fix the following errors:</strong>
                <ul style="margin:8px 0 0 0;padding-left:20px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Submit --}}
        <div style="display:flex;gap:16px;margin-top:24px;margin-bottom:48px;">
            <button type="submit" class="btn btn-primary" style="height:56px;padding:0 40px;font-size:1.1rem;background:linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);box-shadow:0 10px 25px -5px rgba(139,92,246,0.4);border:none;border-radius:12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                Save Results
            </button>
            <a href="{{ route('lab-reports.show', $labReport) }}" class="btn btn-outline" style="height:56px;padding:0 32px;font-size:1.1rem;border-radius:12px;display:inline-flex;align-items:center;">
                Cancel
            </a>
        </div>
    </form>

    <style>
        .component-table .form-control {
            padding: 6px 10px;
            font-size: 0.9rem;
        }
        .test-card {
            transition: box-shadow 0.2s;
            overflow: hidden;
        }
        .test-card:hover {
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        /* Test Header */
        .test-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #4f46e5 0%, #9333ea 100%); /* Vibrant purple/indigo gradient */
            color: #fff;
            padding: 16px 24px;
            border-bottom: none;
        }
        .test-header h3 {
            color: #fff;
            font-size: 1.25rem;
            font-weight: 700;
        }
        .test-short {
            color: rgba(255,255,255,0.8);
            font-weight: normal;
        }
        .test-category {
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
            display: block;
            margin-top: 4px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Input Fields */
        .component-table .form-control {
            padding: 10px 14px;
            font-size: 0.95rem;
            border: 2px solid var(--gray-200);
            border-radius: 8px;
            transition: all 0.2s;
            height: 48px;
        }
        .component-table .form-control:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        }
        .component-table .form-control[readonly] {
            background-color: var(--gray-50);
            border-color: var(--gray-200);
            color: var(--gray-600);
        }

        /* Alternating Rows */
        .component-row:nth-child(even) {
            background-color: rgba(249, 250, 251, 0.5);
        }
        .component-row:hover {
            background-color: var(--gray-50);
        }

        /* Range columns */
        .range-col {
            color: var(--text-secondary);
            font-size: 0.85rem;
        }
        .range-input {
            font-weight: 600;
            color: var(--text-secondary) !important;
        }

        /* Status badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            white-space: nowrap;
            letter-spacing: 0.3px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .status-badge[data-status="normal"] {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            text-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .status-badge[data-status="low"] {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            text-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .status-badge[data-status="high"] {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            text-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        .status-badge[data-status=""] {
            background: var(--gray-100);
            color: var(--gray-500);
            box-shadow: none;
        }

        /* Summary row */
        .summary-row {
            background: var(--bg-hover, #f9fafb);
        }
        .test-summary {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }
        .summary-label {
            font-weight: 700;
            color: var(--text-primary);
        }
        .summary-normal {
            color: #16a34a;
            font-weight: 600;
        }
        .summary-low {
            color: #2563eb;
            font-weight: 600;
        }
        .summary-high {
            color: #ef4444;
            font-weight: 600;
        }
        .summary-pending {
            color: #9ca3af;
            font-weight: 600;
        }
        .summary-separator {
            color: #d1d5db;
        }

        /* Result input highlight */
        .result-input.is-low {
            border-color: #2563eb;
            background: rgba(59, 130, 246, 0.04);
        }
        .result-input.is-high {
            border-color: #ef4444;
            background: rgba(239, 68, 68, 0.04);
        }
        .result-input.is-normal {
            border-color: #16a34a;
            background: rgba(34, 197, 94, 0.04);
        }
    </style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowCounter = 1000;

    // ── Auto-Status Calculation ──────────────────────────
    function calcStatus(input) {
        var val = parseFloat(input.value);
        var min = parseFloat(input.dataset.min);
        var max = parseFloat(input.dataset.max);
        var row = input.closest('.component-row');
        var badge = row.querySelector('.status-badge');

        // Remove highlight classes
        input.classList.remove('is-low', 'is-high', 'is-normal');

        if (isNaN(val) || input.value.trim() === '') {
            badge.setAttribute('data-status', '');
            badge.textContent = '—';
            return;
        }

        if (isNaN(min) || isNaN(max)) {
            // No range defined — just show the value entered
            badge.setAttribute('data-status', '');
            badge.textContent = '—';
            return;
        }

        if (val < min) {
            badge.setAttribute('data-status', 'low');
            badge.textContent = '⬇ Low';
            input.classList.add('is-low');
        } else if (val > max) {
            badge.setAttribute('data-status', 'high');
            badge.textContent = '⬆ High';
            input.classList.add('is-high');
        } else {
            badge.setAttribute('data-status', 'normal');
            badge.textContent = '✅ Normal';
            input.classList.add('is-normal');
        }

        updateSummary(input.closest('.test-card'));
    }

    // ── Summary Calculation per Test Card ────────────────
    function updateSummary(card) {
        var badges = card.querySelectorAll('.status-badge');
        var normal = 0, low = 0, high = 0, pending = 0;

        badges.forEach(function (b) {
            switch (b.getAttribute('data-status')) {
                case 'normal': normal++; break;
                case 'low':    low++;    break;
                case 'high':   high++;   break;
                default:       pending++; break;
            }
        });

        var foot = card.querySelector('.summary-row');
        if (foot) {
            foot.querySelector('.summary-normal').textContent = normal + ' Normal';
            foot.querySelector('.summary-low').textContent = low + ' Low';
            foot.querySelector('.summary-high').textContent = high + ' High';
            foot.querySelector('.summary-pending').textContent = pending + ' Pending';
        }
    }

    // Bind events on all result inputs
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('result-input')) {
            calcStatus(e.target);
        }
    });

    // Initialize all statuses on page load
    document.querySelectorAll('.result-input').forEach(function (input) {
        calcStatus(input);
    });


    // ── Remove Component Row ──────────────────────────────
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.remove-row-btn');
        if (!btn) return;

        var row  = btn.closest('.component-row');
        var card = btn.closest('.test-card');
        row.remove();

        if (card && card.querySelectorAll('.component-row').length === 0) {
            card.remove();
        } else if (card) {
            updateSummary(card);
        }
    });


    // ── Enter Key Navigation ──────────────────────────────
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.target.classList.contains('result-input')) {
            e.preventDefault(); // Prevent form submission
            
            const inputs = Array.from(document.querySelectorAll('.result-input'));
            const currentIndex = inputs.indexOf(e.target);
            
            if (currentIndex > -1 && currentIndex < inputs.length - 1) {
                inputs[currentIndex + 1].focus();
            }
        }
    });

});
</script>
@endsection
