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
    <div class="card" style="margin-bottom:1.5rem">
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

    {{-- Dynamic Result Entry Form --}}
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
                    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
                        <h3 style="margin:0">
                            {{ $test->name }}
                            @if ($test->short_name)
                                <small style="color:var(--text-secondary)">({{ $test->short_name }})</small>
                            @endif
                            <small style="color:var(--text-secondary);font-weight:normal;display:block;font-size:0.8rem">
                                {{ $test->category->name ?? '' }}
                            </small>
                        </h3>
                        <button type="button" class="btn btn-outline btn-sm add-component-btn" data-test-id="{{ $testId }}" data-test-name="{{ $test->name }}">
                            + Add Component
                        </button>
                    </div>
                    <div class="card-body" style="padding:0">
                        <div class="table-wrapper">
                            <table class="data-table component-table">
                                <thead>
                                    <tr>
                                        <th style="width:25%">Component Name</th>
                                        <th style="width:20%">Result Value</th>
                                        <th style="width:15%">Unit</th>
                                        <th style="width:25%">Normal Range</th>
                                        <th style="width:15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="component-rows">
                                    @foreach ($results as $idx => $result)
                                        <tr class="component-row">
                                            <td>
                                                <input type="hidden" name="results[{{ $loop->parent->index }}_{{ $idx }}][test_id]" value="{{ $testId }}">
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][test_component_name]"
                                                    class="form-control" value="{{ old("results.{$loop->parent->index}_{$idx}.test_component_name", $result->test_component_name) }}"
                                                    placeholder="e.g. Hemoglobin" required>
                                            </td>
                                            <td>
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][result_value]"
                                                    class="form-control" value="{{ old("results.{$loop->parent->index}_{$idx}.result_value", $result->result_value) }}"
                                                    placeholder="e.g. 14.5 or Positive">
                                            </td>
                                            <td>
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][unit]"
                                                    class="form-control" value="{{ old("results.{$loop->parent->index}_{$idx}.unit", $result->unit) }}"
                                                    placeholder="e.g. g/dL">
                                            </td>
                                            <td>
                                                <input type="text" name="results[{{ $loop->parent->index }}_{{ $idx }}][normal_range]"
                                                    class="form-control" value="{{ old("results.{$loop->parent->index}_{$idx}.normal_range", $result->normal_range) }}"
                                                    placeholder="e.g. 13.5 - 17.5">
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-outline btn-sm remove-row-btn" style="color:var(--danger,#ef4444)" title="Remove">
                                                    ✕
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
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
        }
        .test-card:hover {
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
    </style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowCounter = 1000; // Start high to avoid conflicts with existing server-rendered indexes

    // ── Add Component Row to Existing Test ────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.add-component-btn');
        if (!btn) return;

        const testId   = btn.dataset.testId;
        const testName = btn.dataset.testName;
        const tbody    = btn.closest('.test-card').querySelector('.component-rows');
        const idx      = `new_${rowCounter++}`;

        const tr = document.createElement('tr');
        tr.classList.add('component-row');
        tr.innerHTML = `
            <td>
                <input type="hidden" name="results[${idx}][test_id]" value="${testId}">
                <input type="text" name="results[${idx}][test_component_name]" class="form-control" placeholder="e.g. Hemoglobin" required>
            </td>
            <td>
                <input type="text" name="results[${idx}][result_value]" class="form-control" placeholder="e.g. 14.5">
            </td>
            <td>
                <input type="text" name="results[${idx}][unit]" class="form-control" placeholder="e.g. g/dL">
            </td>
            <td>
                <input type="text" name="results[${idx}][normal_range]" class="form-control" placeholder="e.g. 13.5 - 17.5">
            </td>
            <td>
                <button type="button" class="btn btn-outline btn-sm remove-row-btn" style="color:var(--danger,#ef4444)" title="Remove">✕</button>
            </td>
        `;
        tbody.appendChild(tr);
        tr.querySelector('input[type="text"]').focus();
    });

    // ── Remove Component Row ──────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-row-btn');
        if (!btn) return;

        const row  = btn.closest('.component-row');
        const card = btn.closest('.test-card');
        row.remove();

        // If no rows left in this test card, remove the entire card
        if (card && card.querySelectorAll('.component-row').length === 0) {
            card.remove();
        }
    });

    // ── Add Entire New Test Card ──────────────────────────
    document.getElementById('addTestBtn').addEventListener('click', function () {
        const select = document.getElementById('addTestSelect');
        const option = select.options[select.selectedIndex];

        if (!select.value) {
            alert('Please select a test first.');
            return;
        }

        const testId   = select.value;
        const testName = option.dataset.name;
        const shortName = option.dataset.short;
        const category = option.dataset.category;
        const unit     = option.dataset.unit || '';
        const idx      = `new_${rowCounter++}`;

        const container = document.getElementById('resultsContainer');

        const cardHtml = `
            <div class="card test-card" style="margin-bottom:1.5rem" data-test-id="${testId}">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
                    <h3 style="margin:0">
                        ${testName}
                        ${shortName ? `<small style="color:var(--text-secondary)">(${shortName})</small>` : ''}
                        <small style="color:var(--text-secondary);font-weight:normal;display:block;font-size:0.8rem">${category}</small>
                    </h3>
                    <button type="button" class="btn btn-outline btn-sm add-component-btn" data-test-id="${testId}" data-test-name="${testName}">
                        + Add Component
                    </button>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-wrapper">
                        <table class="data-table component-table">
                            <thead>
                                <tr>
                                    <th style="width:25%">Component Name</th>
                                    <th style="width:20%">Result Value</th>
                                    <th style="width:15%">Unit</th>
                                    <th style="width:25%">Normal Range</th>
                                    <th style="width:15%">Action</th>
                                </tr>
                            </thead>
                            <tbody class="component-rows">
                                <tr class="component-row">
                                    <td>
                                        <input type="hidden" name="results[${idx}][test_id]" value="${testId}">
                                        <input type="text" name="results[${idx}][test_component_name]" class="form-control" value="${testName}" placeholder="e.g. Hemoglobin" required>
                                    </td>
                                    <td>
                                        <input type="text" name="results[${idx}][result_value]" class="form-control" placeholder="e.g. 14.5">
                                    </td>
                                    <td>
                                        <input type="text" name="results[${idx}][unit]" class="form-control" value="${unit}" placeholder="e.g. g/dL">
                                    </td>
                                    <td>
                                        <input type="text" name="results[${idx}][normal_range]" class="form-control" placeholder="e.g. 13.5 - 17.5">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline btn-sm remove-row-btn" style="color:var(--danger,#ef4444)" title="Remove">✕</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', cardHtml);
        select.value = '';

        // Focus the first input in the new card
        const newCard = container.lastElementChild;
        newCard.querySelector('input[type="text"]').focus();
    });
});
</script>
@endsection
