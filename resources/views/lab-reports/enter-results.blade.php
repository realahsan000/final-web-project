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
                    {{ $labReport->patient->name }} ({{ $labReport->patient->mr_number }})
                    · Visit: {{ $labReport->visit->visit_date->format('d M Y') }}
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
        @if($labReport->patient->age < 18)
            Child (&lt; 18 yrs)
        @else
            Adult {{ ucfirst($labReport->patient->gender) }} ({{ $labReport->patient->age }} yrs)
        @endif
    </div>

    {{-- Result Entry Form --}}
    <form method="POST" action="{{ route('lab-reports.results.save', $labReport) }}" id="resultsForm">
        @csrf
        @method('PUT')

        <div id="resultsContainer">
            @php
                $groupedResults = $labReport->results->groupBy('test_id');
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
                            <span class="test-category">{{ $test->category->name ?? '' }}</span>
                        </div>
                        <button type="button" class="btn btn-outline btn-sm add-component-btn" data-test-id="{{ $testId }}" data-test-name="{{ $test->name }}">
                            + Add Component
                        </button>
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
                                                    data-min="{{ $result->normal_range_min }}"
                                                    data-max="{{ $result->normal_range_max }}">
                                            </td>
                                            <td>
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][unit]"
                                                    class="form-control unit-input" value="{{ old("results.{$loop->parent->index}_{$idx}.unit", $result->unit) }}"
                                                    placeholder="Unit" readonly style="background:var(--bg-hover,#f9fafb)">
                                            </td>
                                            <td style="text-align:center">
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][normal_range_min]"
                                                    class="form-control range-input" value="{{ old("results.{$loop->parent->index}_{$idx}.normal_range_min", $result->normal_range_min) }}"
                                                    placeholder="—" readonly style="text-align:center;background:var(--bg-hover,#f9fafb)">
                                                <input type="hidden" name="results[{{ $loop->parent->index }}_{{ $idx }}][normal_range]"
                                                    value="{{ $result->normal_range }}">
                                            </td>
                                            <td style="text-align:center">
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][normal_range_max]"
                                                    class="form-control range-input" value="{{ old("results.{$loop->parent->index}_{$idx}.normal_range_max", $result->normal_range_max) }}"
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

        {{-- Add New Test Section --}}
        <div class="card" style="margin-bottom:1.5rem;border-style:dashed">
            <div class="card-body" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                <label class="form-label" style="margin:0;white-space:nowrap">Add another test:</label>
                <select id="addTestSelect" class="form-control" style="max-width:300px">
                    <option value="">— Select Test —</option>
                    @foreach ($availableTests as $t)
                        <option value="{{ $t->id }}" data-name="{{ $t->name }}" data-short="{{ $t->short_name }}" data-category="{{ $t->category->name ?? '' }}" data-unit="{{ $t->unit }}">
                            {{ $t->name }} ({{ $t->category->name ?? '' }})
                        </option>
                    @endforeach
                </select>
                <button type="button" id="addTestBtn" class="btn btn-outline">+ Add Test</button>
            </div>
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
        <div style="display:flex;gap:12px">
            <button type="submit" class="btn btn-primary">💾 Save Results</button>
            <a href="{{ route('lab-reports.show', $labReport) }}" class="btn btn-outline">Cancel</a>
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
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
            color: #fff;
            padding: 14px 20px;
        }
        .test-header h3 {
            color: #fff;
        }
        .test-short {
            color: rgba(255,255,255,0.7);
            font-weight: normal;
        }
        .test-category {
            color: rgba(255,255,255,0.6);
            font-size: 0.8rem;
            display: block;
            margin-top: 2px;
        }
        .test-header .btn-outline {
            color: #fff;
            border-color: rgba(255,255,255,0.4);
        }
        .test-header .btn-outline:hover {
            background: rgba(255,255,255,0.15);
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
            gap: 4px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .status-badge[data-status="normal"] {
            background: rgba(34, 197, 94, 0.12);
            color: #16a34a;
        }
        .status-badge[data-status="low"] {
            background: rgba(59, 130, 246, 0.12);
            color: #2563eb;
        }
        .status-badge[data-status="high"] {
            background: rgba(239, 68, 68, 0.12);
            color: #ef4444;
        }
        .status-badge[data-status=""] {
            background: rgba(0,0,0,0.04);
            color: #9ca3af;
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

    // ── Add Component Row to Existing Test ────────────────
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.add-component-btn');
        if (!btn) return;

        var testId   = btn.dataset.testId;
        var tbody    = btn.closest('.test-card').querySelector('.component-rows');
        var idx      = 'new_' + (rowCounter++);

        var tr = document.createElement('tr');
        tr.classList.add('component-row');
        tr.innerHTML =
            '<td>' +
                '<input type="hidden" name="results[' + idx + '][test_id]" value="' + testId + '">' +
                '<input type="text" name="results[' + idx + '][test_component_name]" class="form-control" placeholder="Component name" required>' +
            '</td>' +
            '<td>' +
                '<input type="text" name="results[' + idx + '][result_value]" class="form-control result-input" placeholder="Enter value" data-min="" data-max="">' +
            '</td>' +
            '<td>' +
                '<input type="text" name="results[' + idx + '][unit]" class="form-control" placeholder="Unit">' +
            '</td>' +
            '<td style="text-align:center">' +
                '<input type="text" name="results[' + idx + '][normal_range_min]" class="form-control range-input" placeholder="Min" style="text-align:center">' +
                '<input type="hidden" name="results[' + idx + '][normal_range]" value="">' +
            '</td>' +
            '<td style="text-align:center">' +
                '<input type="text" name="results[' + idx + '][normal_range_max]" class="form-control range-input" placeholder="Max" style="text-align:center">' +
            '</td>' +
            '<td style="text-align:center">' +
                '<span class="status-badge" data-status="">—</span>' +
            '</td>' +
            '<td>' +
                '<button type="button" class="btn btn-outline btn-sm remove-row-btn" style="color:var(--danger,#ef4444)" title="Remove">✕</button>' +
            '</td>';
        tbody.appendChild(tr);
        tr.querySelector('input[type="text"]').focus();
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

    // ── Add Entire New Test Card ──────────────────────────
    document.getElementById('addTestBtn').addEventListener('click', function () {
        var select = document.getElementById('addTestSelect');
        var option = select.options[select.selectedIndex];

        if (!select.value) {
            alert('Please select a test first.');
            return;
        }

        var testId    = select.value;
        var testName  = option.dataset.name;
        var shortName = option.dataset.short;
        var category  = option.dataset.category;
        var unit      = option.dataset.unit || '';
        var idx       = 'new_' + (rowCounter++);

        var container = document.getElementById('resultsContainer');

        var cardHtml =
            '<div class="card test-card" style="margin-bottom:1.5rem" data-test-id="' + testId + '">' +
                '<div class="card-header test-header">' +
                    '<div>' +
                        '<h3 style="margin:0;font-size:1.1rem">' +
                            testName +
                            (shortName ? ' <span class="test-short">(' + shortName + ')</span>' : '') +
                        '</h3>' +
                        '<span class="test-category">' + category + '</span>' +
                    '</div>' +
                    '<button type="button" class="btn btn-outline btn-sm add-component-btn" data-test-id="' + testId + '" data-test-name="' + testName + '">+ Add Component</button>' +
                '</div>' +
                '<div class="card-body" style="padding:0">' +
                    '<div class="table-wrapper">' +
                        '<table class="data-table component-table">' +
                            '<thead><tr>' +
                                '<th style="width:22%">Component</th>' +
                                '<th style="width:18%">Result Value</th>' +
                                '<th style="width:10%">Unit</th>' +
                                '<th style="width:13%;text-align:center" class="range-col">Low (Min)</th>' +
                                '<th style="width:13%;text-align:center" class="range-col">High (Max)</th>' +
                                '<th style="width:14%;text-align:center">Status</th>' +
                                '<th style="width:10%">Action</th>' +
                            '</tr></thead>' +
                            '<tbody class="component-rows">' +
                                '<tr class="component-row">' +
                                    '<td>' +
                                        '<input type="hidden" name="results[' + idx + '][test_id]" value="' + testId + '">' +
                                        '<input type="text" name="results[' + idx + '][test_component_name]" class="form-control" value="' + testName + '" placeholder="Component" required>' +
                                    '</td>' +
                                    '<td><input type="text" name="results[' + idx + '][result_value]" class="form-control result-input" placeholder="Enter value" data-min="" data-max=""></td>' +
                                    '<td><input type="text" name="results[' + idx + '][unit]" class="form-control" value="' + unit + '" placeholder="Unit"></td>' +
                                    '<td style="text-align:center"><input type="text" name="results[' + idx + '][normal_range_min]" class="form-control range-input" placeholder="Min" style="text-align:center"><input type="hidden" name="results[' + idx + '][normal_range]" value=""></td>' +
                                    '<td style="text-align:center"><input type="text" name="results[' + idx + '][normal_range_max]" class="form-control range-input" placeholder="Max" style="text-align:center"></td>' +
                                    '<td style="text-align:center"><span class="status-badge" data-status="">—</span></td>' +
                                    '<td><button type="button" class="btn btn-outline btn-sm remove-row-btn" style="color:var(--danger,#ef4444)" title="Remove">✕</button></td>' +
                                '</tr>' +
                            '</tbody>' +
                            '<tfoot><tr class="summary-row"><td colspan="7" style="padding:12px 16px"><div class="test-summary">' +
                                '<span class="summary-label">Summary:</span> ' +
                                '<span class="summary-normal">0 Normal</span> <span class="summary-separator">·</span> ' +
                                '<span class="summary-low">0 Low</span> <span class="summary-separator">·</span> ' +
                                '<span class="summary-high">0 High</span> <span class="summary-separator">·</span> ' +
                                '<span class="summary-pending">1 Pending</span>' +
                            '</div></td></tr></tfoot>' +
                        '</table>' +
                    '</div>' +
                '</div>' +
            '</div>';

        container.insertAdjacentHTML('beforeend', cardHtml);
        select.value = '';

        var newCard = container.lastElementChild;
        newCard.querySelector('input[type="text"]').focus();
    });
});
</script>
@endsection
