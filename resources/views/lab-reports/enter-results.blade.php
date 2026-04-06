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
        @method('PUT')        @php
            $groupedResults = $labReport->results?->groupBy('test_id');
            $testCount = $groupedResults->count();
        @endphp

        {{-- Test Tabs --}}
        <div class="tabs-wrapper">
            @foreach ($groupedResults as $testId => $results)
                @php $testName = $results->first()->test->name; @endphp
                <button type="button" class="test-tab {{ $loop->first ? 'active' : '' }}" 
                    data-tab-target="test-group-{{ $testId }}"
                    id="tab-btn-{{ $testId }}">
                    {{ $testName }}
                </button>
            @endforeach
        </div>

        <div id="resultsContainer">
            @foreach ($groupedResults as $testId => $results)
                @php
                    $test = $results->first()->test;
                    $testIndex = $loop->index;
                    $testComponents = \App\Models\TestComponent::where('test_id', $testId)->get()->keyBy('component_name');
                @endphp
                <div class="tab-pane {{ $loop->first ? 'active' : '' }}" id="test-group-{{ $testId }}">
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
                                                $minVal = $result->normal_range_min ?? 10.00;
                                                $maxVal = $result->normal_range_max ?? 50.00;
                                            @endphp
                                            <tr class="component-row" data-row-key="{{ $testIndex }}_{{ $idx }}">
                                                <td>
                                                    <input type="hidden" name="results[{{ $testIndex }}_{{ $idx }}][test_id]" value="{{ $testId }}">
                                                    <input type="text" name="results[{{ $testIndex }}_{{ $idx }}][test_component_name]"
                                                        class="form-control" value="{{ old("results.{$testIndex}_{$idx}.test_component_name", $result->test_component_name) }}"
                                                        placeholder="e.g. Hemoglobin" required>
                                                </td>
                                                <td>
                                                    @php
                                                        $componentModel = $testComponents->get($result->test_component_name);
                                                        $options = $componentModel ? $componentModel->options : null;
                                                    @endphp
                                                    
                                                    @if(is_array($options) && count($options) > 0)
                                                        <select name="results[{{ $testIndex }}_{{ $idx }}][result_value]"
                                                            class="form-control result-input form-select"
                                                            data-min="{{ $minVal }}"
                                                            data-max="{{ $maxVal }}">
                                                            <option value="">Select...</option>
                                                            @foreach($options as $opt)
                                                                <option value="{{ $opt }}" {{ old("results.{$testIndex}_{$idx}.result_value", $result->result_value) == $opt ? 'selected' : '' }}>
                                                                    {{ $opt }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <input type="text" name="results[{{ $testIndex }}_{{ $idx }}][result_value]"
                                                            class="form-control result-input" value="{{ old("results.{$testIndex}_{$idx}.result_value", $result->result_value) }}"
                                                            placeholder="Enter value"
                                                            data-min="{{ $minVal }}"
                                                            data-max="{{ $maxVal }}">
                                                    @endif
                                                </td>
                                                <td>
                                                    <input type="text" name="results[{{ $testIndex }}_{{ $idx }}][unit]"
                                                        class="form-control unit-input" value="{{ old("results.{$testIndex}_{$idx}.unit", $result->unit) }}"
                                                        placeholder="Unit" readonly style="background:var(--bg-hover,#f9fafb)">
                                                </td>
                                                <td style="text-align:center">
                                                    <input type="text" name="results[{{ $testIndex }}_{{ $idx }}][normal_range_min]"
                                                        class="form-control range-input" value="{{ old("results.{$testIndex}_{$idx}.normal_range_min", $minVal) }}"
                                                        placeholder="—" readonly style="text-align:center;background:var(--bg-hover,#f9fafb)">
                                                    <input type="hidden" name="results[{{ $testIndex }}_{{ $idx }}][normal_range]"
                                                        value="{{ $result->normal_range ?? "10.00 - 50.00" }}">
                                                </td>
                                                <td style="text-align:center">
                                                    <input type="text" name="results[{{ $testIndex }}_{{ $idx }}][normal_range_max]"
                                                        class="form-control range-input" value="{{ old("results.{$testIndex}_{$idx}.normal_range_max", $maxVal) }}"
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

                        {{-- Card-level navigation --}}
                        <div class="nav-actions">
                            @if (!$loop->first)
                                <button type="button" class="btn-nav btn-prev" onclick="switchPrev()">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                    Previous
                                </button>
                            @endif

                            @if (!$loop->last)
                                <button type="button" class="btn-nav btn-next" onclick="switchNext()">
                                    Next
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                </button>
                            @else
                                <button type="button" class="btn-nav btn-next finish" onclick="document.getElementById('resultsForm').submit()">
                                    Finish & Save
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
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

        /* ── Tab Navigation ────────────────────────────────── */
        .tabs-wrapper {
            display: flex;
            gap: 12px;
            margin-bottom: 2rem;
            overflow-x: auto;
            padding-bottom: 8px;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .tabs-wrapper::-webkit-scrollbar {
            display: none;
        }
        .test-tab {
            padding: 12px 24px;
            background: #fff;
            border: 2px solid var(--gray-200);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--gray-600);
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            border: none;
        }
        .test-tab:hover {
            background: var(--gray-50);
            color: var(--primary-600);
        }
        .test-tab.active {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            color: #fff;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }
        .test-tab.completed::after {
            content: '✓';
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            font-size: 10px;
        }

        /* ── Tab Pane ───────────────────────────────────────── */
        .tab-pane {
            display: none;
        }
        .tab-pane.active {
            display: block;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Navigation Buttons ─────────────────────────────── */
        .nav-actions {
            display: flex;
            justify-content: flex-end;
            padding: 1.5rem 2rem;
            background: var(--gray-50);
            border-top: 2px solid var(--gray-100);
            gap: 12px;
        }
        .btn-nav {
            height: 44px;
            padding: 0 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }
        .btn-prev {
            background: #fff;
            color: var(--gray-600);
            border: 2px solid var(--gray-200);
        }
        .btn-prev:hover {
            border-color: var(--gray-300);
            background: var(--gray-50);
        }
        .btn-next {
            background: var(--primary-600);
            color: #fff;
        }
        .btn-next:hover {
            background: var(--primary-700);
            transform: translateX(2px);
        }
        .btn-next.finish {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
            updateTabCompletionStatus(e.target.closest('.tab-pane'));
        }
    });

    // Initialize all statuses on page load
    document.querySelectorAll('.result-input').forEach(function (input) {
        calcStatus(input);
    });

    // ── Tab Management ────────────────────────────────────
    const tabs = document.querySelectorAll('.test-tab');
    const panes = document.querySelectorAll('.tab-pane');

    function switchTab(targetId) {
        // Update tabs UI
        tabs.forEach(t => {
            if (t.dataset.tabTarget === targetId) {
                t.classList.add('active');
            } else {
                t.classList.remove('active');
            }
        });

        // Update panes visibility
        panes.forEach(p => {
            if (p.id === targetId) {
                p.classList.add('active');
                // Focus first input in active pane
                const firstInput = p.querySelector('.result-input');
                if (firstInput) firstInput.focus();
            } else {
                p.classList.remove('active');
            }
        });

        // Scroll tab into view if needed
        const activeTab = document.querySelector('.test-tab.active');
        if (activeTab) {
            activeTab.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            switchTab(this.dataset.tabTarget);
        });
    });

    window.switchNext = function() {
        const activeTab = document.querySelector('.test-tab.active');
        const nextTab = activeTab.nextElementSibling;
        if (nextTab && nextTab.classList.contains('test-tab')) {
            switchTab(nextTab.dataset.tabTarget);
        }
    };

    window.switchPrev = function() {
        const activeTab = document.querySelector('.test-tab.active');
        const prevTab = activeTab.previousElementSibling;
        if (prevTab && prevTab.classList.contains('test-tab')) {
            switchTab(prevTab.dataset.tabTarget);
        }
    };

    function updateTabCompletionStatus(pane) {
        if (!pane) return;
        const testId = pane.id.replace('test-group-', '');
        const tabBtn = document.getElementById('tab-btn-' + testId);
        
        const inputs = pane.querySelectorAll('.result-input');
        let allFilled = true;
        inputs.forEach(input => {
            if (input.value.trim() === '') allFilled = false;
        });

        if (allFilled && inputs.length > 0) {
            tabBtn.classList.add('completed');
        } else {
            tabBtn.classList.remove('completed');
        }
    }

    // Initial completion status
    panes.forEach(p => updateTabCompletionStatus(p));

    // ── Remove Component Row ──────────────────────────────
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.remove-row-btn');
        if (!btn) return;

        var row  = btn.closest('.component-row');
        var card = btn.closest('.test-card');
        var pane = btn.closest('.tab-pane');
        row.remove();

        if (card && card.querySelectorAll('.component-row').length === 0) {
            // If card empty, remove tab too
            const testId = pane.id.replace('test-group-', '');
            const tabBtn = document.getElementById('tab-btn-' + testId);
            tabBtn.remove();
            pane.remove();
            
            // Switch to first available tab
            const firstTab = document.querySelector('.test-tab');
            if (firstTab) switchTab(firstTab.dataset.tabTarget);
        } else if (card) {
            updateSummary(card);
            updateTabCompletionStatus(pane);
        }
    });


    // ── Enter Key Navigation ──────────────────────────────
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.target.classList.contains('result-input')) {
            e.preventDefault(); // Prevent form submission
            
            const pane = e.target.closest('.tab-pane');
            const inputs = Array.from(pane.querySelectorAll('.result-input'));
            const currentIndex = inputs.indexOf(e.target);
            
            if (currentIndex > -1 && currentIndex < inputs.length - 1) {
                inputs[currentIndex + 1].focus();
            } else if (currentIndex === inputs.length - 1) {
                // Last input in this tab, move to next tab
                window.switchNext();
            }
        }
    });

});
</script>
@endsection
