@extends('layouts.app')

@section('title', 'Enter Results — ' . $labReport->report_number)
@section('breadcrumb', 'Home / Result Entry / ' . $labReport->report_number . ' / Enter Results')

@section('content')
    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success" style="background-color: #DCFCE7; color: #166534; border: 1px solid #bbf7d0;">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Hidden form for PDF generation --}}
    @if (auth()->user()->role->name !== 'Technician')
        <form id="generatePdfSidebar" method="POST" action="{{ route('lab-reports.generate-pdf', $labReport) }}" style="display:none;">
            @csrf
        </form>
    @endif

    {{-- Result Entry Form --}}
    <form method="POST" action="{{ route('lab-reports.results.save', $labReport) }}" id="resultsForm">
        @csrf
        @method('PUT')

        @php
            $groupedResults = $labReport->results?->sortBy('sort_order')->groupBy('test_id');
            $testCount = $groupedResults->count();
            $patient = $labReport->patient;
        @endphp

        <div class="result-main-layout">
            {{-- ── LEFT SIDEBAR ── --}}
            <aside class="result-local-sidebar">
                
                {{-- Patient Info & Actions Card --}}
                <div class="result-sidebar-card">
                    <div class="result-sidebar-card-header">
                        Patient & Actions
                    </div>
                    <div style="padding: 12px; font-size: 0.9rem; color: #1E293B;">
                        <div style="margin-bottom: 12px; line-height: 1.4;">
                            <strong style="background: linear-gradient(90deg, #4f46e5, #0284c7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 1.25rem; font-weight: 900; letter-spacing: 0.5px; text-transform: capitalize; display: inline-block; margin-bottom: 4px;">{{ $patient->name }}</strong><br>
                            <span style="color: #64748B; font-size: 0.85rem;">MR: <strong>{{ $patient->mr_number }}</strong></span><br>
                            <span style="color: #64748B; font-size: 0.85rem;">Sample No: <strong>{{ $labReport->report_number }}</strong></span><br>
                            {{ ucfirst($patient->gender) }}, {{ $patient->age }} yrs<br>
                            @if($labReport->visit_number)
                                <span style="background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; border: 1px solid #bae6fd; display: inline-flex; align-items: center; gap: 4px; margin-top: 4px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 11v6m-3-3h6"/></svg>
                                    Visit #{{ $labReport->visit_number }}
                                </span><br>
                            @endif
                            @php
                                $refDoctor = $patient->doctor?->doctor_name ?? ($patient->referring_doctor ?: 'Self');
                                $conDoctor = $patient->consultant_doctor;
                            @endphp
                            <span style="color: #64748B; font-size: 0.85rem; margin-top: 4px; display: inline-block; line-height: 1.5;">
                                @if ($conDoctor && $refDoctor !== 'Self')
                                    Ref Doc: <strong style="color: #1E293B;">{{ $refDoctor }}</strong> <br> 
                                    Consultant: <strong style="color: #1E293B;">{{ $conDoctor }}</strong>
                                @elseif ($conDoctor && $refDoctor === 'Self')
                                    Consultant: <strong style="color: #1E293B;">{{ $conDoctor }}</strong>
                                @else
                                    Ref Doc: <strong style="color: #1E293B;">{{ $refDoctor }}</strong>
                                @endif
                            </span>
                        </div>
                        
                        {{-- Payment Status Badge --}}
                        @if($paymentStatus === 'no_invoice')
                            <div style="background: linear-gradient(135deg, #fee2e2, #fecaca); color: #991b1b; padding: 10px 12px; border-radius: 10px; margin-bottom: 15px; border: 1.5px solid #fca5a5; box-shadow: 0 2px 6px rgba(239,68,68,0.12);">
                                <div style="font-size: 0.9rem; font-weight: 800; text-align: center; letter-spacing: 0.3px;">⚠️ Payment Due</div>
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 4px; margin-top: 6px; font-size: 0.78rem; font-weight: 700; background: rgba(255,255,255,0.5); padding: 6px 10px; border-radius: 6px;">
                                    @php
                                        $testIds = $labReport->results->pluck('test_id')->unique();
                                        $reportTotalAmount = \App\Models\Test::whereIn('id', $testIds)->sum('price');
                                        $actualDue = $reportTotalAmount + $totalDue;
                                    @endphp
                                    <div style="display: flex; flex-direction: column; align-items: center; width: 100%;">
                                        <span style="color: #1E293B;">Total: ₨ {{ number_format($reportTotalAmount, 0) }}</span>
                                        <span style="color: #991b1b; padding-top: 2px; border-top: 1px solid rgba(239, 68, 68, 0.2); width: 100%; text-align: center; margin-top: 2px;">Due: ₨ {{ number_format($actualDue, 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        @elseif($paymentStatus === 'unpaid')
                            <div style="background: linear-gradient(135deg, #fee2e2, #fecaca); color: #991b1b; padding: 10px 12px; border-radius: 10px; margin-bottom: 15px; border: 1.5px solid #fca5a5; box-shadow: 0 2px 6px rgba(239,68,68,0.12);">
                                <div style="font-size: 0.9rem; font-weight: 800; text-align: center; letter-spacing: 0.3px;">⚠️ Payment Not Received</div>
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 4px; margin-top: 6px; font-size: 0.78rem; font-weight: 700; background: rgba(255,255,255,0.5); padding: 6px 10px; border-radius: 6px;">
                                    <div style="display: flex; flex-direction: column; align-items: center; width: 100%;">
                                        <span style="color: #1E293B;">Total: ₨ {{ number_format($invoice->total_amount, 0) }}</span>
                                        <span style="color: #991b1b; padding-top: 2px; border-top: 1px solid rgba(239, 68, 68, 0.2); width: 100%; text-align: center; margin-top: 2px;">Due: ₨ {{ number_format($invoice->total_amount, 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        @elseif($paymentStatus === 'partial')
                            <div style="background: linear-gradient(135deg, #fef9c3, #fde68a); color: #92400e; padding: 10px 12px; border-radius: 10px; margin-bottom: 15px; border: 1.5px solid #fcd34d; box-shadow: 0 2px 6px rgba(245,158,11,0.12);">
                                <div style="font-size: 0.9rem; font-weight: 800; text-align: center; letter-spacing: 0.3px;">◐ Partial Payment</div>
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 4px; margin-top: 6px; font-size: 0.78rem; font-weight: 700; background: rgba(255,255,255,0.5); padding: 6px 10px; border-radius: 6px;">
                                    <span style="color: #1E293B;">Total: ₨ {{ number_format($invoice->total_amount, 0) }}</span>
                                    <div style="display: flex; gap: 8px; padding-top: 2px; border-top: 1px solid rgba(245, 158, 11, 0.2); width: 100%; justify-content: center; margin-top: 2px;">
                                        <span style="color: #15803d;">Paid: ₨ {{ number_format($invoice->paid_amount, 0) }}</span>
                                        <span style="color: #b45309;">·</span>
                                        <span style="color: #991b1b;">Due: ₨ {{ number_format($invoice->total_amount - $invoice->paid_amount, 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #166534; padding: 10px 12px; border-radius: 10px; margin-bottom: 15px; border: 1.5px solid #86efac; box-shadow: 0 2px 6px rgba(34,197,94,0.12);">
                                <div style="font-size: 0.9rem; font-weight: 800; text-align: center; letter-spacing: 0.3px;">✅ Payment Cleared</div>
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 4px; margin-top: 6px; font-size: 0.78rem; font-weight: 700; background: rgba(255,255,255,0.5); padding: 4px 10px; border-radius: 6px;">
                                    <span style="color: #15803d;">Paid: ₨ {{ number_format($invoice ? $invoice->total_amount : 0, 0) }}</span>
                                </div>
                            </div>
                        @endif

                        {{-- Comments & Remarks Buttons --}}
                        <div style="display: flex; gap: 8px; margin-bottom: 12px;">
                            <button type="button" id="openCommentsBtn" class="btn btn-outline comments-remarks-btn" style="flex: 1; background: #FFFFFF; border: 1px solid #E2E8F0; color: #1E293B; padding: 6px; font-size: 0.8rem; height: auto; border-radius: 6px; display:flex; align-items:center; justify-content:center; gap:4px; position:relative;">
                                💬 Comments
                                <span id="commentsBadge" class="cr-badge" style="display:none;">●</span>
                            </button>
                            <button type="button" id="openRemarksBtn" class="btn btn-outline comments-remarks-btn" style="flex: 1; background: #FFFFFF; border: 1px solid #E2E8F0; color: #1E293B; padding: 6px; font-size: 0.8rem; height: auto; border-radius: 6px; display:flex; align-items:center; justify-content:center; gap:4px; position:relative;">
                                📝 Remarks
                                <span id="remarksBadge" class="cr-badge" style="display:none;">●</span>
                            </button>
                        </div>

                        {{-- Hidden inputs to carry comments/remarks in the main form --}}
                        <input type="hidden" name="comments" id="commentsHidden" value="{{ old('comments', $labReport->comments) }}">
                        <input type="hidden" name="remarks" id="remarksHidden" value="{{ old('remarks', $labReport->remarks) }}">

                    </div>
                </div>

                {{-- ══ Report Actions — 2×3 Grid ══ --}}
                <div class="result-sidebar-card">
                    <div class="result-sidebar-card-header">
                        Report Actions
                        <span style="background:linear-gradient(135deg,#7C5CFC,#6366f1); color:#fff; padding:2px 8px; border-radius:6px; font-size:0.7rem; font-weight:700;">6 Options</span>
                    </div>
                    <div class="report-actions-grid">
                            <button type="button" class="ra-btn ra-preview auto-save-action" data-href="{{ route('lab-reports.preview', $labReport) }}">
                                <span class="ra-icon">👁️</span><span class="ra-label">Preview</span>
                            </button>
                        @if($paymentStatus === 'paid')
                            <button type="button" class="ra-btn ra-print" disabled style="opacity:0.5; cursor:not-allowed;" title="Payment fully received.">
                                <span class="ra-icon">🧾</span><span class="ra-label">Print Slip</span>
                            </button>
                        @elseif($invoice)
                            <button type="button" class="ra-btn ra-print auto-save-action" data-href="{{ route('invoices.show', ['invoice' => $invoice->id, 'auto_print' => 1]) }}">
                                <span class="ra-icon">🧾</span><span class="ra-label">Print Slip</span>
                            </button>
                        @else
                            <button type="button" class="ra-btn ra-print" onclick="window.open('{{ route('invoices.generate-slip', $labReport->id) }}', '_blank')">
                                <span class="ra-icon">🧾</span><span class="ra-label">Print Slip</span>
                            </button>
                        @endif
                            <button type="button" class="ra-btn ra-genpdf auto-save-action" data-href="submit-pdf">
                                <span class="ra-icon">📄</span><span class="ra-label">Generate PDF</span>
                            </button>
                            <button type="button" class="ra-btn ra-heading auto-save-action" data-href="{{ route('lab-reports.print', $labReport) }}">
                                <span class="ra-icon">📋</span><span class="ra-label">Report w/ Heading</span>
                            </button>
                            <button type="button" class="ra-btn ra-noheading auto-save-action" data-href="{{ route('lab-reports.print', $labReport) }}?without_heading=1">
                                <span class="ra-icon">📃</span><span class="ra-label">Report w/o Heading</span>
                            </button>
                            <button type="button" class="ra-btn ra-justprint auto-save-action-print" data-href="{{ route('lab-reports.print', $labReport) }}">
                                <span class="ra-icon">⚡</span><span class="ra-label">Just Print</span>
                            </button>
                    </div>
                    @if($labReport->pdf_file_path && $paymentStatus === 'paid' && $totalDue == 0)
                        <div style="padding: 8px 12px; border-top: 1px solid #E2E8F0;">
                            <a href="{{ route('lab-reports.download', $labReport) }}" class="ra-download-link">
                                ⬇️ Download Latest PDF
                            </a>
                        </div>
                    @endif
                </div>


                {{-- Test Navigation Card --}}
                <div class="result-sidebar-card" style="flex:1; display:flex; flex-direction:column;">
                    <div class="result-sidebar-card-header">
                        Test Navigation
                        <span style="background:var(--gray-200); padding:2px 6px; border-radius:4px; font-size:0.7rem;">{{ $testCount }} Tests</span>
                    </div>
                    <div class="test-nav-list">
                        @foreach ($groupedResults as $testId => $results)
                            @php $testName = $results->first()->test->name; @endphp
                            <button type="button" class="test-nav-item {{ $loop->first ? 'active' : '' }}" 
                                data-tab-target="test-group-{{ $testId }}"
                                id="tab-btn-{{ $testId }}">
                                <span>{{ $testName }}</span>
                                <span class="badge-check">✅</span>
                            </button>
                        @endforeach
                    </div>
                </div>

            </aside>

            {{-- ── MAIN CONTENT AREA ── --}}
            <main class="content-area">
                <div id="resultsContainer" style="flex:1; display:flex; flex-direction:column; overflow:hidden;">
                    @foreach ($groupedResults as $testId => $results)
                        @php
                            $test = $results->first()->test;
                            $testIndex = $loop->index;
                            $testComponents = \App\Models\TestComponent::where('test_id', $testId)->get()->keyBy('component_name');
                        @endphp
                        <div class="tab-pane {{ $loop->first ? 'active' : '' }}" id="test-group-{{ $testId }}">
                            <div class="table-container">
                                <table class="component-table">
                                    <thead>
                                        <tr>
                                            <th style="width:25%">Component Name</th>
                                            <th style="width:20%">Result Value</th>
                                            <th style="width:10%">Unit</th>
                                            <th style="width:15%; text-align:center;">Ref Min</th>
                                            <th style="width:15%; text-align:center;">Ref Max</th>
                                            <th style="width:15%; text-align:center;">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="component-rows">
                                        @foreach ($results as $idx => $result)
                                            @php
                                                $minVal = $result->normal_range_min ?? 0;
                                                $maxVal = $result->normal_range_max ?? 0;

                                                // ESR (376): Gender-specific reference range
                                                if ((int)$testId === 376) {
                                                    $ptGender = strtolower($patient->gender ?? 'male');
                                                    $minVal = 0;
                                                    $maxVal = ($ptGender === 'female') ? 20 : 15;
                                                } elseif ((int)$testId === 323) {
                                                    // CRP (323): Normal < 5
                                                    $minVal = 0;
                                                    $maxVal = 5;
                                                }
                                            @endphp
                                            <tr class="component-row" data-row-key="{{ $testIndex }}_{{ $idx }}" style="background-color: #bae6fd; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#7dd3fc'" onmouseout="this.style.backgroundColor='#bae6fd'">
                                                <td>
                                                    <input type="hidden" name="results[{{ $testIndex }}_{{ $idx }}][test_id]" value="{{ $testId }}">
                                                    <div style="font-weight:600; color:#1E293B; padding: 8px 0;">{{ $result->test_component_name }}</div>
                                                    <input type="hidden" name="results[{{ $testIndex }}_{{ $idx }}][test_component_name]" value="{{ $result->test_component_name }}">
                                                </td>
                                                <td>
                                                    @php
                                                        $componentModel = $testComponents->get($result->test_component_name);
                                                        $options = $componentModel ? $componentModel->options : null;
                                                        
                                                        // Fallback dynamic options for common tests
                                                        $compNameUpper = strtoupper($result->test_component_name);
                                                        $isIctMalaria = ((int)$testId === 473);
                                                        if ($isIctMalaria) {
                                                            // ICT Malaria uses Detected / Not Detected
                                                            $options = ['Not Detected', 'Detected'];
                                                        } elseif (!is_array($options) || count($options) === 0) {
                                                            if (in_array($compNameUpper, ['HBSAG', 'ANTI HCV', 'HIV', 'VDRL', 'HCV', 'SYPHILIS', 'MP ICT', 'MALARIA', 'TYPHIDOT'])) {
                                                                $options = ['Non-Reactive', 'Reactive', 'Negative', 'Positive'];
                                                            } elseif (in_array($compNameUpper, ['RH FACTOR', 'RH FACTOR (2)', 'RA FACTOR', 'RHEUMATOID FACTOR'])) {
                                                                $options = ['Negative', 'Positive'];
                                                            } elseif ($compNameUpper === 'CROSS MATCHING') {
                                                                $options = ['Compatible', 'Incompatible', 'A Positive', 'A Negative', 'B Positive', 'B Negative', 'AB Positive', 'AB Negative', 'O Positive', 'O Negative'];
                                                            } elseif (in_array($compNameUpper, ['BLOOD GROUP', 'BLOOD GROUP (2)', 'PATIENT BLOOD GROUP', 'DONOR BLOOD GROUP'])) {
                                                                $options = ['A Positive', 'A Negative', 'B Positive', 'B Negative', 'AB Positive', 'AB Negative', 'O Positive', 'O Negative'];
                                                            }
                                                        }

                                                        $screeningTestIds = [447, 167, 764, 465, 473];
                                                        $isScreeningTest = in_array((int)$testId, $screeningTestIds);
                                                        $currentVal = old("results.{$testIndex}_{$idx}.result_value", $result->result_value);
                                                        
                                                        // Default values for tests with no saved value
                                                        if (empty($currentVal)) {
                                                            if ($isScreeningTest) {
                                                                $currentVal = $isIctMalaria ? 'Not Detected' : 'Non-Reactive';
                                                            } elseif (in_array($compNameUpper, ['RA FACTOR', 'RHEUMATOID FACTOR'])) {
                                                                $currentVal = 'Negative';
                                                            }
                                                        }
                                                    @endphp
                                                    
                                                    @if(is_array($options) && count($options) > 0)
                                                        <select name="results[{{ $testIndex }}_{{ $idx }}][result_value]"
                                                            class="form-control-compact result-input form-select"
                                                            data-min="{{ $minVal }}"
                                                            data-max="{{ $maxVal }}">
                                                            <option value="">Select...</option>
                                                            @foreach($options as $opt)
                                                                @if($opt === 'Negative' && in_array('Non-Reactive', $options))
                                                                    <option disabled style="font-size:0.7rem; color:#94a3b8;">──────────────────</option>
                                                                @endif
                                                                <option value="{{ $opt }}" {{ $currentVal == $opt ? 'selected' : '' }}>
                                                                    {{ $opt }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <input type="text" name="results[{{ $testIndex }}_{{ $idx }}][result_value]"
                                                            class="form-control-compact result-input" value="{{ $currentVal }}"
                                                            placeholder="Value"
                                                            autocomplete="off"
                                                            data-min="{{ $minVal }}"
                                                            data-max="{{ $maxVal }}">
                                                    @endif
                                                </td>
                                                <td>
                                                    <input type="text" name="results[{{ $testIndex }}_{{ $idx }}][unit]"
                                                        class="form-control-compact" value="{{ $result->unit }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="results[{{ $testIndex }}_{{ $idx }}][normal_range_min]"
                                                        class="form-control-compact" value="{{ $minVal }}" readonly style="text-align:center;">
                                                </td>
                                                <td>
                                                    <input type="text" name="results[{{ $testIndex }}_{{ $idx }}][normal_range_max]"
                                                        class="form-control-compact" value="{{ $maxVal }}" readonly style="text-align:center;">
                                                </td>
                                                <td style="text-align:center">
                                                    <span class="status-badge" data-status="">—</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Footer Controls --}}
                <div class="footer-controls">
                    <div class="summary-mini">
                        <div class="summary-item"><span class="dot" style="background:#22c55e"></span> <span class="summary-normal">0 Normal</span></div>
                        <div class="summary-item"><span class="dot" style="background:#3b82f6"></span> <span class="summary-low">0 Low</span></div>
                        <div class="summary-item"><span class="dot" style="background:#ef4444"></span> <span class="summary-high">0 High</span></div>
                        <div class="summary-item"><span class="dot" style="background:#e5e7eb"></span> <span class="summary-pending">0 Pending</span></div>
                    </div>

                    <div style="display:flex; gap:12px;">
                        <a href="{{ route('lab-reports.show', $labReport) }}" class="btn btn-outline" style="background: #FFFFFF; border: 1px solid #E2E8F0; color: #1E293B; height:44px; padding:0 24px; border-radius:10px; display: flex; align-items: center; text-decoration: none;">Cancel</a>
                        <button type="submit" class="btn btn-primary" style="height:44px; padding:0 32px; border-radius:10px; background:#7C5CFC; color: #FFFFFF; border:none; box-shadow:0 4px 6px -1px rgba(124, 92, 252, 0.25);">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:8px"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                            Save All Results
                        </button>
                    </div>
                </div>
            </main>
        </div>
    </form>

    {{-- ═══════ COMMENTS MODAL ═══════ --}}
    <div class="cr-modal-overlay" id="commentsModal">
        <div class="cr-modal">
            <div class="cr-modal-header" style="background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);">
                <span>💬 Comments</span>
                <button type="button" class="cr-modal-close" onclick="closeModal('commentsModal')">&times;</button>
            </div>
            <div class="cr-modal-body">
                <label style="font-weight:600; font-size:0.85rem; color:var(--gray-600); margin-bottom:6px; display:block;">Enter comments for this report:</label>
                <textarea id="commentsTextarea" class="cr-textarea" rows="6" maxlength="2000" placeholder="Type your comments here..."></textarea>
                <div class="cr-char-count"><span id="commentsCharCount">0</span> / 2000</div>
            </div>
            <div class="cr-modal-footer">
                <button type="button" class="btn btn-outline" style="border-radius:8px; padding:8px 20px;" onclick="closeModal('commentsModal')">Cancel</button>
                <button type="button" class="btn btn-primary" style="border-radius:8px; padding:8px 20px; background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); border:none;" onclick="saveModalField('comments')">Save Comments</button>
            </div>
        </div>
    </div>

    {{-- ═══════ REMARKS MODAL ═══════ --}}
    <div class="cr-modal-overlay" id="remarksModal">
        <div class="cr-modal">
            <div class="cr-modal-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <span>📝 Remarks</span>
                <button type="button" class="cr-modal-close" onclick="closeModal('remarksModal')">&times;</button>
            </div>
            <div class="cr-modal-body">
                <label style="font-weight:600; font-size:0.85rem; color:var(--gray-600); margin-bottom:6px; display:block;">Enter remarks for this report:</label>
                <textarea id="remarksTextarea" class="cr-textarea" rows="6" maxlength="2000" placeholder="Type your remarks here..."></textarea>
                <div class="cr-char-count"><span id="remarksCharCount">0</span> / 2000</div>
            </div>
            <div class="cr-modal-footer">
                <button type="button" class="btn btn-outline" style="border-radius:8px; padding:8px 20px;" onclick="closeModal('remarksModal')">Cancel</button>
                <button type="button" class="btn btn-primary" style="border-radius:8px; padding:8px 20px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border:none;" onclick="saveModalField('remarks')">Save Remarks</button>
            </div>
        </div>
    </div>

    {{-- ═══════ FLOATING WHATSAPP BUTTON ═══════ --}}
    @if(auth()->user()->role->name !== 'Technician' && !empty($patient->phone))
    <button type="button" id="whatsappFloatingBtn" title="Share report via WhatsApp to {{ $patient->phone }}" style="position:fixed; bottom:30px; right:30px; z-index:9998; width:60px; height:60px; border-radius:50%; border:none; background:linear-gradient(135deg, #25D366, #128C7E); color:#fff; cursor:pointer; box-shadow:0 6px 20px rgba(37,211,102,0.4); display:flex; align-items:center; justify-content:center; transition:all 0.3s ease; animation: whatsappPulse 2s infinite;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="white">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </button>
    @elseif(auth()->user()->role->name !== 'Technician' && empty($patient->phone))
    <button type="button" id="whatsappFloatingBtnNoPhone" title="No phone number available" style="position:fixed; bottom:30px; right:30px; z-index:9998; width:60px; height:60px; border-radius:50%; border:none; background:linear-gradient(135deg, #94a3b8, #64748b); color:#fff; cursor:pointer; box-shadow:0 6px 20px rgba(100,116,139,0.3); display:flex; align-items:center; justify-content:center; transition:all 0.3s ease; opacity:0.7;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="white">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </button>
    @endif

    <style>
        body {
            background-color: #F8FAFC !important;
        }

        /* ── Page Layout ────────────────────────────────── */
        .result-main-layout {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 24px;
            height: calc(100vh - 180px);
            /* Zero-scroll height */
            min-height: 600px;
        }

        /* ── Sidebar ────────────────────────────────────── */
        .result-local-sidebar {
            display: flex;
            flex-direction: column;
            gap: 16px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .result-local-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .result-local-sidebar::-webkit-scrollbar-thumb {
            background: var(--gray-200);
            border-radius: 10px;
        }

        .result-sidebar-card {
            background: #bae6fd;
            border-radius: 12px;
            border: 1px solid #7dd3fc;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .result-sidebar-card-header {
            padding: 12px 16px;
            background: #7dd3fc;
            border-bottom: 1px solid #7dd3fc;
            font-weight: 700;
            font-size: 0.85rem;
            color: #0c4a6e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* ── Test List (Vertical Navigation) ───────────── */
        .test-nav-list {
            display: flex;
            flex-direction: column;
            padding: 8px;
            max-height: 280px;
            overflow-y: auto;
        }

        .test-nav-list::-webkit-scrollbar {
            width: 4px;
        }

        .test-nav-list::-webkit-scrollbar-track {
            background: #F1F5F9;
            border-radius: 10px;
        }

        .test-nav-list::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #CBD5E1, #94A3B8);
            border-radius: 10px;
        }

        .test-nav-list::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #94A3B8, #64748B);
        }

        .test-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            color: var(--gray-600);
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            margin-bottom: 2px;
        }

        .test-nav-item:hover {
            background: var(--gray-50);
            color: var(--primary-600);
        }

        .test-nav-item.active {
            background: #7C5CFC;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(124, 92, 252, 0.2);
        }

        .test-nav-item .badge-check {
            display: none;
            font-size: 0.8rem;
        }

        .test-nav-item.completed .badge-check {
            display: block;
        }

        /* ── Main Content Area ────────────────────────── */
        .content-area {
            display: flex;
            flex-direction: column;
            gap: 16px;
            height: 100%;
            overflow: hidden;
        }

        .tab-pane {
            display: none;
            height: 100%;
            flex-direction: column;
        }

        .tab-pane.active {
            display: flex;
            animation: fadeIn 0.3s ease-out;
        }

        /* ── High-Density Component Table ────────────── */
        .table-container {
            flex: 1;
            background: #FFFFFF;
            border-radius: 14px;
            border: 1.5px solid #bae6fd;
            box-shadow: 0 10px 25px -5px rgba(13, 148, 136, 0.05), 0 8px 10px -6px rgba(13, 148, 136, 0.05);
            overflow-y: auto;
            overflow-x: auto;
            position: relative;
        }

        .component-table {
            width: 100%;
            min-width: 600px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .component-table th {
            position: sticky;
            top: 0;
            background: linear-gradient(180deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 14px 16px;
            font-size: 0.8rem;
            font-weight: 800;
            color: #0369a1;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 2px solid #7dd3fc;
            z-index: 10;
            text-shadow: 0 1px 0 rgba(255,255,255,0.6);
        }
        
        .component-table th:nth-child(4),
        .component-table th:nth-child(5) {
            color: #64748B;
        }

        .component-row td {
            padding: 6px 8px;
            vertical-align: middle;
            border-bottom: 1px solid #E2E8F0;
            color: #1E293B;
        }
        
        .component-row:nth-child(even) {
            background-color: #F8FAFC;
        }

        .component-row:hover {
            background: #F1F5F9;
        }

        /* Compact Inputs */
        .form-control-compact {
            width: 100%;
            height: 38px;
            padding: 8px 12px;
            font-size: 0.95rem;
            background: #FFFFFF;
            color: #1E293B;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .form-control-compact:focus {
            border-color: #0EA5E9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
            outline: none;
        }

        .form-control-compact[readonly] {
            background: #F8FAFC;
            color: #64748B;
            border-color: #E2E8F0;
            cursor: default;
        }

        /* ── Status Badges ── */
        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 28px;
            padding: 0 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .status-badge[data-status="normal"] {
            background: #dcfce7;
            color: #166534;
        }

        .status-badge[data-status="low"] {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-badge[data-status="high"] {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-badge[data-status=""],
        .status-badge[data-status="pending"] {
            background: var(--gray-100);
            color: var(--gray-400);
        }

        /* ── Footer Controls ── */
        .footer-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            background: #bae6fd;
            border-radius: 12px;
            border: 1px solid #7dd3fc;
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
        }

        .summary-mini {
            display: flex;
            gap: 16px;
            font-size: 0.85rem;
        }

        .summary-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }

        .summary-item .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Report Actions Grid ─────────────────────── */
        .report-actions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            padding: 12px;
            position: relative;
        }

        .ra-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 10px 6px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.72rem;
            letter-spacing: 0.2px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            min-height: 62px;
        }

        .ra-btn::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 100%);
            pointer-events: none;
        }

        .ra-btn:hover {
            transform: translateY(-2px) scale(1.03);
            filter: brightness(1.1);
        }

        .ra-btn:active {
            transform: translateY(0) scale(0.98);
        }

        .ra-icon {
            font-size: 1.15rem;
            line-height: 1;
        }

        .ra-label {
            line-height: 1.2;
            text-align: center;
        }

        /* Individual Button Colors */
        .ra-preview {
            background: linear-gradient(135deg, #0EA5E9, #0284C7);
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(14, 165, 233, 0.3);
        }
        .ra-print {
            background: linear-gradient(135deg, #6366F1, #4F46E5);
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(99, 102, 241, 0.3);
        }
        .ra-genpdf {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(139, 92, 246, 0.3);
        }
        .ra-heading {
            background: linear-gradient(135deg, #10B981, #059669);
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(16, 185, 129, 0.3);
        }
        .ra-noheading {
            background: linear-gradient(135deg, #14B8A6, #0D9488);
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(20, 184, 166, 0.3);
        }
        .ra-justprint {
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: #FFFFFF;
            box-shadow: 0 3px 8px rgba(245, 158, 11, 0.3);
        }

        /* Blocked overlay (for dues/slip pending) */
        .ra-blocked-overlay {
            position: absolute;
            bottom: 8px;
            left: 12px;
            right: 12px;
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            color: #92400E;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 0.72rem;
            font-weight: 700;
            text-align: center;
            border: 1px solid #FCD34D;
            box-shadow: 0 2px 6px rgba(245, 158, 11, 0.15);
            pointer-events: none;
        }
        .ra-blocked-overlay.ra-dues {
            background: linear-gradient(135deg, #FEE2E2, #FECACA);
            color: #991B1B;
            border-color: #FCA5A5;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.15);
        }

        /* Download link */
        .ra-download-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 8px 12px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #10B981;
            border: 1.5px solid #10B981;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
            background: #ECFDF5;
        }
        .ra-download-link:hover {
            background: #10B981;
            color: #FFFFFF;
            box-shadow: 0 4px 8px rgba(16, 185, 129, 0.25);
            transform: translateY(-1px);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .result-main-layout {
                grid-template-columns: 1fr;
                height: auto;
            }

            .result-local-sidebar {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }
        }

        /* ── Comments & Remarks Modal ──────────────── */
        .cr-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            animation: fadeInOverlay 0.25s ease-out;
        }
        .cr-modal-overlay.active {
            display: flex;
        }
        .cr-modal {
            background: #fff;
            border-radius: 16px;
            width: 520px;
            max-width: 90vw;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }
        .cr-modal-header {
            padding: 16px 20px;
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cr-modal-close {
            background: rgba(255,255,255,0.2);
            border: none;
            color: #fff;
            font-size: 1.3rem;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        .cr-modal-close:hover {
            background: rgba(255,255,255,0.35);
        }
        .cr-modal-body {
            padding: 20px;
        }
        .cr-textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid var(--gray-200);
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: inherit;
            resize: vertical;
            transition: border-color 0.2s, box-shadow 0.2s;
            min-height: 120px;
        }
        .cr-textarea:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.12);
        }
        .cr-char-count {
            text-align: right;
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 4px;
        }
        .cr-modal-footer {
            padding: 12px 20px 16px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid var(--gray-100);
        }
        .cr-badge {
            color: #22c55e;
            font-size: 0.65rem;
            position: absolute;
            top: 2px;
            right: 4px;
        }
        .comments-remarks-btn {
            transition: all 0.2s;
        }
        .comments-remarks-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
        }
        @keyframes fadeInOverlay {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── Floating WhatsApp Button ──────────────── */
        @keyframes whatsappPulse {
            0% { box-shadow: 0 6px 20px rgba(37,211,102,0.4); }
            50% { box-shadow: 0 6px 30px rgba(37,211,102,0.6), 0 0 0 10px rgba(37,211,102,0.1); }
            100% { box-shadow: 0 6px 20px rgba(37,211,102,0.4); }
        }
        #whatsappFloatingBtn:hover {
            transform: scale(1.12);
            box-shadow: 0 8px 28px rgba(37,211,102,0.55);
        }
        #whatsappFloatingBtn:active {
            transform: scale(0.95);
        }
        #whatsappFloatingBtnNoPhone:hover {
            transform: scale(1.05);
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // ── Auto-Status Calculation ──────────────────────────
            function calcStatus(input) {
                var valStr = input.value.trim();
                var val = parseFloat(valStr);
                var min = parseFloat(input.dataset.min);
                var max = parseFloat(input.dataset.max);
                var row = input.closest('.component-row');
                var badge = row.querySelector('.status-badge');

                // Reset
                input.classList.remove('is-low', 'is-high', 'is-normal');

                if (valStr === '') {
                    badge.setAttribute('data-status', 'pending');
                    badge.innerHTML = '—';
                    updateGlobalSummary();
                    return;
                }

                if (isNaN(val)) {
                    var upperVal = valStr.toUpperCase();
                    var isBloodGroup = /^(A|B|AB|O)\s*(POSITIVE|NEGATIVE|\+|\-)$/.test(upperVal);
                    
                    if (!isBloodGroup && (upperVal === 'POSITIVE' || upperVal === 'REACTIVE' || upperVal === 'INCOMPATIBLE' || upperVal === 'DETECTED')) {
                        badge.setAttribute('data-status', 'high');
                        badge.innerHTML = '<span style="color:#991b1b; font-size:12px; font-weight:900; margin-right:4px;">↑</span> Abnormal';
                        input.classList.add('is-high');
                    } else if (!isBloodGroup && (upperVal === 'NEGATIVE' || upperVal === 'NON-REACTIVE' || upperVal === 'NON REACTIVE' || upperVal === 'COMPATIBLE' || upperVal === 'NOT DETECTED')) {
                        badge.setAttribute('data-status', 'normal');
                        badge.innerHTML = '<span style="color:#16a34a; font-size:12px; font-weight:800;">Normal</span>';
                        input.classList.add('is-normal');
                    } else {
                        badge.setAttribute('data-status', 'pending');
                        badge.innerHTML = '—';
                    }
                    updateGlobalSummary();
                    return;
                }

                if (isNaN(min) || isNaN(max) || (min === 0 && max === 0)) {
                    badge.setAttribute('data-status', 'pending');
                    badge.innerHTML = '—';
                    updateGlobalSummary();
                    return;
                }

                if (val < min) {
                    badge.setAttribute('data-status', 'low');
                    badge.innerHTML = '<span style="color:#1e40af; font-size:12px; font-weight:900; margin-right:4px;">↓</span> Low';
                    input.classList.add('is-low');
                } else if (val > max) {
                    badge.setAttribute('data-status', 'high');
                    badge.innerHTML = '<span style="color:#991b1b; font-size:12px; font-weight:900; margin-right:4px;">↑</span> High';
                    input.classList.add('is-high');
                } else {
                    badge.setAttribute('data-status', 'normal');
                    badge.innerHTML = '<span style="color:#16a34a; font-size:12px; font-weight:800;">Normal</span>';
                    input.classList.add('is-normal');
                }

                updateGlobalSummary();
            }

            // ── Global Summary Calculation ──────────────────────
            function updateGlobalSummary() {
                const badges = document.querySelectorAll('.status-badge');
                let normal = 0, low = 0, high = 0, pending = 0;

                badges.forEach(function (b) {
                    const status = b.getAttribute('data-status');
                    if (status === 'normal') normal++;
                    else if (status === 'low') low++;
                    else if (status === 'high') high++;
                    else pending++;
                });

                document.querySelector('.summary-normal').textContent = normal + ' Normal';
                document.querySelector('.summary-low').textContent = low + ' Low';
                document.querySelector('.summary-high').textContent = high + ' High';
                document.querySelector('.summary-pending').textContent = pending + ' Pending';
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

            // ── Sidebar Tab Management ────────────────────────────
            const navItems = document.querySelectorAll('.test-nav-item');
            const panes = document.querySelectorAll('.tab-pane');

            function switchTab(targetId) {
                // Update Sidebar
                navItems.forEach(item => {
                    if (item.dataset.tabTarget === targetId) {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                });

                // Update Content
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

                // Scroll nav item into view
                const activeNavItem = document.querySelector('.test-nav-item.active');
                if (activeNavItem) {
                    activeNavItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }

            navItems.forEach(item => {
                item.addEventListener('click', function () {
                    switchTab(this.dataset.tabTarget);
                });
            });

            window.switchNext = function () {
                const activeNav = document.querySelector('.test-nav-item.active');
                const nextNav = activeNav.nextElementSibling;
                if (nextNav && nextNav.classList.contains('test-nav-item')) {
                    switchTab(nextNav.dataset.tabTarget);
                }
            };

            window.switchPrev = function () {
                const activeNav = document.querySelector('.test-nav-item.active');
                const prevNav = activeNav.previousElementSibling;
                if (prevNav && prevNav.classList.contains('test-nav-item')) {
                    switchTab(prevNav.dataset.tabTarget);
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

            // ── Real-Time Status Calculation ──
            function calculateStatuses() {
                let counts = { normal: 0, low: 0, high: 0, pending: 0 };
                
                document.querySelectorAll('.component-row').forEach(row => {
                    const input = row.querySelector('.result-input');
                    const badge = row.querySelector('.status-badge');
                    if (!input || !badge) return;
                    
                    const valStr = input.value.trim();
                    const min = parseFloat(input.dataset.min);
                    const max = parseFloat(input.dataset.max);
                    
                    if (valStr === '') {
                        badge.dataset.status = 'pending';
                        badge.innerHTML = '—';
                        counts.pending++;
                        return;
                    }
                    
                    const val = parseFloat(valStr);
                    if (isNaN(val)) {
                        const upperVal = valStr.toUpperCase();
                        const isBloodGroup = /^(A|B|AB|O)\s*(POSITIVE|NEGATIVE|\+|\-)$/.test(upperVal);
                        
                        if (!isBloodGroup && (upperVal === 'POSITIVE' || upperVal === 'REACTIVE' || upperVal === 'INCOMPATIBLE' || upperVal === 'DETECTED')) {
                            badge.dataset.status = 'high';
                            badge.innerHTML = '<span style="color:#991b1b; font-size:12px; font-weight:900; margin-right:4px;">↑</span> Abnormal';
                            counts.high++;
                            return;
                        } else if (!isBloodGroup && (upperVal === 'NEGATIVE' || upperVal === 'NON-REACTIVE' || upperVal === 'NON REACTIVE' || upperVal === 'COMPATIBLE' || upperVal === 'NOT DETECTED')) {
                            badge.dataset.status = 'normal';
                            badge.innerHTML = '<span style="color:#16a34a; font-size:12px; font-weight:800;">Normal</span>';
                            counts.normal++;
                            return;
                        } else {
                            badge.dataset.status = 'pending';
                            badge.innerHTML = '—';
                            counts.pending++; 
                            return;
                        }
                    }
                    
                    if (isNaN(min) || isNaN(max) || (min === 0 && max === 0)) {
                        badge.dataset.status = '';
                        badge.innerHTML = '—';
                        counts.pending++;
                        return;
                    }

                    let isHigh = (max !== null && !isNaN(max) && val > max && max !== 0);
                    let isLow = (min !== null && !isNaN(min) && val < min && min !== 0);

                    if (isHigh) {
                        badge.dataset.status = 'high';
                        badge.innerHTML = '<span style="color:#991b1b; font-size:12px; font-weight:900; margin-right:4px;">↑</span> High';
                        counts.high++;
                    } else if (isLow) {
                        badge.dataset.status = 'low';
                        badge.innerHTML = '<span style="color:#1e40af; font-size:12px; font-weight:900; margin-right:4px;">↓</span> Low';
                        counts.low++;
                    } else {
                        badge.dataset.status = 'normal';
                        badge.innerHTML = '<span style="color:#16a34a; font-size:12px; font-weight:800;">Normal</span>';
                        counts.normal++;
                    }
                });
                
                // Update Summary Footer
                const sumNormal = document.querySelector('.summary-normal');
                if(sumNormal) sumNormal.textContent = counts.normal + ' Normal';
                const sumLow = document.querySelector('.summary-low');
                if(sumLow) sumLow.textContent = counts.low + ' Low';
                const sumHigh = document.querySelector('.summary-high');
                if(sumHigh) sumHigh.textContent = counts.high + ' High';
                const sumPending = document.querySelector('.summary-pending');
                if(sumPending) sumPending.textContent = counts.pending + ' Pending';
            }

            // Attach event listeners to all result inputs
            document.querySelectorAll('.result-input').forEach(input => {
                input.addEventListener('input', calculateStatuses);
                input.addEventListener('change', calculateStatuses); // For selects
            });
            
            // Initial Calculation
            calculateStatuses();

            // ── Keyboard Navigation (Enter, Up, Down) ──────────────────────────────
            document.addEventListener('keydown', function (e) {
                if (e.target.classList.contains('result-input')) {
                    const isSelect = e.target.tagName.toUpperCase() === 'SELECT';

                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const pane = e.target.closest('.tab-pane');
                        const inputs = Array.from(pane.querySelectorAll('.result-input'));
                        const currentIndex = inputs.indexOf(e.target);

                        if (currentIndex > -1 && currentIndex < inputs.length - 1) {
                            inputs[currentIndex + 1].focus();
                        } else if (currentIndex === inputs.length - 1) {
                            if (typeof window.switchNext === 'function') window.switchNext();
                        }
                    } else if (e.key === 'ArrowDown' && !isSelect) {
                        e.preventDefault();
                        const pane = e.target.closest('.tab-pane');
                        const inputs = Array.from(pane.querySelectorAll('.result-input'));
                        const currentIndex = inputs.indexOf(e.target);

                        if (currentIndex > -1 && currentIndex < inputs.length - 1) {
                            inputs[currentIndex + 1].focus();
                        }
                    } else if (e.key === 'ArrowUp' && !isSelect) {
                        e.preventDefault();
                        const pane = e.target.closest('.tab-pane');
                        const inputs = Array.from(pane.querySelectorAll('.result-input'));
                        const currentIndex = inputs.indexOf(e.target);

                        if (currentIndex > 0) {
                            inputs[currentIndex - 1].focus();
                        }
                    }
                }
            });

        });

        // ── Comments & Remarks Modal Logic ──────────────────
        function openModal(type) {
            var modalId = type + 'Modal';
            var textareaId = type + 'Textarea';
            var hiddenId = type + 'Hidden';
            var charCountId = type + 'CharCount';

            var modal = document.getElementById(modalId);
            var textarea = document.getElementById(textareaId);
            var hidden = document.getElementById(hiddenId);

            textarea.value = hidden.value;
            var counter = document.getElementById(charCountId);
            if (counter) counter.textContent = textarea.value.length;
            
            modal.classList.add('active');
            setTimeout(function() { textarea.focus(); }, 100);
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        function saveModalField(type) {
            var textareaId = type + 'Textarea';
            var hiddenId = type + 'Hidden';
            var badgeId = type + 'Badge';
            var modalId = type + 'Modal';

            var textarea = document.getElementById(textareaId);
            var hidden = document.getElementById(hiddenId);
            var badge = document.getElementById(badgeId);

            hidden.value = textarea.value;

            // Show/hide badge indicator
            if (textarea.value.trim().length > 0) {
                badge.style.display = 'inline';
            } else {
                badge.style.display = 'none';
            }

            closeModal(modalId);
        }

        // Bind button clicks
        document.getElementById('openCommentsBtn').addEventListener('click', function() {
            openModal('comments');
        });
        document.getElementById('openRemarksBtn').addEventListener('click', function() {
            openModal('remarks');
        });

        // Character count for textareas
        document.getElementById('commentsTextarea').addEventListener('input', function() {
            document.getElementById('commentsCharCount').textContent = this.value.length;
        });
        document.getElementById('remarksTextarea').addEventListener('input', function() {
            document.getElementById('remarksCharCount').textContent = this.value.length;
        });

        // Close modals on overlay click
        document.querySelectorAll('.cr-modal-overlay').forEach(function(overlay) {
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) {
                    overlay.classList.remove('active');
                }
            });
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.cr-modal-overlay.active').forEach(function(m) {
                    m.classList.remove('active');
                });
            }
        });

        // Initialize badges on load
        (function() {
            var commentsVal = document.getElementById('commentsHidden').value;
            var remarksVal = document.getElementById('remarksHidden').value;
            if (commentsVal && commentsVal.trim().length > 0) {
                document.getElementById('commentsBadge').style.display = 'inline';
            }
            if (remarksVal && remarksVal.trim().length > 0) {
                document.getElementById('remarksBadge').style.display = 'inline';
            }
        })();

        // ── Auto-save on specific actions ─────────────────────────────────
        // Helper: performs AJAX save and returns true/false
        async function autoSaveResults(btn) {
            const form = document.getElementById('resultsForm');
            const formData = new FormData(form);
            
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (!response.ok) {
                    if (response.status === 419) {
                        alert('Session expired. Please refresh the page and log in again.');
                        return false;
                    }
                    throw new Error('Server returned ' + response.status);
                }
                return true;
            } catch(err) {
                console.error('Auto-save error', err);
                alert('Error saving data before report generation.');
                return false;
            }
        }

        document.querySelectorAll('.auto-save-action').forEach(function(btn) {
            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                const targetHref = this.getAttribute('data-href');
                const isPdf = targetHref === 'submit-pdf';
                
                const oldHtml = this.innerHTML;
                this.innerHTML = '⏳ Processing...';
                this.style.opacity = '0.7';
                this.style.pointerEvents = 'none';
                
                const form = document.getElementById('resultsForm');
                const formData = new FormData(form);
                
                try {
                    // Mute redirects from the server by signaling AJAX request
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    if (!response.ok) {
                        if (response.status === 419) {
                            alert('Session expired. Please refresh the page and log in again.');
                            return;
                        }
                        throw new Error('Server returned ' + response.status);
                    }
                    
                    if (isPdf) {
                        document.getElementById('generatePdfSidebar').submit();
                    } else {
                        window.open(targetHref, '_blank');
                    }


                } catch(err) {
                    console.error('Auto-save error', err);
                    alert('Error saving data before report generation.');
                } finally {
                    this.innerHTML = oldHtml;
                    this.style.opacity = '1';
                    this.style.pointerEvents = 'auto';
                }
            });
        });

        // ── "Just Print" — auto-save then open print page with auto window.print() ──
        document.querySelectorAll('.auto-save-action-print').forEach(function(btn) {
            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                const targetHref = this.getAttribute('data-href');
                
                const oldHtml = this.innerHTML;
                this.innerHTML = '<span class="ra-icon">⏳</span><span class="ra-label">Saving...</span>';
                this.style.opacity = '0.7';
                this.style.pointerEvents = 'none';
                
                const saved = await autoSaveResults(this);
                
                if (saved) {
                    // Open print page and auto-trigger print dialog
                    const printWin = window.open(targetHref, '_blank');
                    if (printWin) {
                        printWin.addEventListener('load', function() {
                            setTimeout(function() { printWin.print(); }, 600);
                        });
                    }

                }
                
                this.innerHTML = oldHtml;
                this.style.opacity = '1';
                this.style.pointerEvents = 'auto';
            });
        });

        // ── WhatsApp Floating Button Logic ─────────────────────────────────
        (function() {
            // No phone number button
            var noPhoneBtn = document.getElementById('whatsappFloatingBtnNoPhone');
            if (noPhoneBtn) {
                noPhoneBtn.addEventListener('click', function() {
                    alert('This patient does not have a phone number registered. Please add a phone number first.');
                });
            }

            // Main WhatsApp button
            var waBtn = document.getElementById('whatsappFloatingBtn');
            if (!waBtn) return;

            var patientPhone = @json($patient->phone ?? '');
            var patientName = @json($patient->name ?? 'Patient');
            var reportNumber = @json($labReport->report_number);
            var downloadUrl = @json(route('lab-reports.download', $labReport));
            var generatePdfUrl = @json(route('lab-reports.generate-pdf', $labReport));
            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            var hasPdf = {{ $labReport->pdf_file_path ? 'true' : 'false' }};

            function formatPhoneForWhatsApp(phone) {
                // Remove all non-digit characters
                var digits = phone.replace(/\D/g, '');
                // Pakistani numbers: 03xx → 923xx
                if (digits.startsWith('0')) {
                    digits = '92' + digits.substring(1);
                }
                // If it doesn't start with country code, assume Pakistan
                if (!digits.startsWith('92') && digits.length === 10) {
                    digits = '92' + digits;
                }
                return digits;
            }

            waBtn.addEventListener('click', async function() {
                // Disable button while processing
                waBtn.style.pointerEvents = 'none';
                waBtn.style.opacity = '0.6';
                waBtn.innerHTML = '<svg width="28" height="28" viewBox="0 0 24 24" fill="white" style="animation:spin 1s linear infinite"><circle cx="12" cy="12" r="10" stroke="white" stroke-width="3" fill="none" stroke-dasharray="31.4" stroke-dashoffset="10"/></svg>';

                try {
                    // Step 1: Auto-save current results first
                    var form = document.getElementById('resultsForm');
                    var formData = new FormData(form);
                    
                    var saveResponse = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });

                    if (!saveResponse.ok && saveResponse.status !== 302) {
                        throw new Error('Failed to save results');
                    }

                    // Step 2: Generate PDF if not already generated
                    if (!hasPdf) {
                        var pdfFormData = new FormData();
                        pdfFormData.append('_token', csrfToken);

                        var pdfResponse = await fetch(generatePdfUrl, {
                            method: 'POST',
                            body: pdfFormData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (pdfResponse.ok) {
                            hasPdf = true;
                        }
                    }

                    // Step 3: Open WhatsApp with download link
                    var formattedPhone = formatPhoneForWhatsApp(patientPhone);
                    var message = 'Dear ' + patientName + ',\n\n' +
                        'Your lab report (' + reportNumber + ') is ready.\n\n' +
                        '📄 Download your report here:\n' + downloadUrl + '\n\n' +
                        'Thank you,\nAllied Clinical Laboratory';

                    var waUrl = 'https://wa.me/' + formattedPhone + '?text=' + encodeURIComponent(message);
                    window.open(waUrl, '_blank');

                } catch(err) {
                    console.error('WhatsApp share error:', err);
                    alert('Error preparing report for WhatsApp. Please try again.');
                } finally {
                    // Restore button
                    waBtn.style.pointerEvents = 'auto';
                    waBtn.style.opacity = '1';
                    waBtn.innerHTML = '<svg width="32" height="32" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>';
                }
            });
        })();
    </script>

    {{-- ═══════ SCREENING PANEL AUTO-COMMENT ═══════ --}}
    <script>
        (function() {
            // Screening test IDs
            const SCREENING_IDS = { hbsag: '447', hcv: '167', hiv: '465' };

            // Scenario comments (must match backend exactly)
            const SCENARIOS = {
                // Scenario 1: All Reactive
                'R_R_R': 'HBsAg, Anti-HCV and HIV I & II are reactive by Immunochromatographic (rapid) method. These are screening tests; confirmation by ELISA/CLIA and nucleic acid testing (HBV DNA PCR, HCV RNA PCR, and HIV viral load) is strongly recommended. Clinical correlation is advised.',
                // Scenario 2: Only HBV Reactive
                'R_NR_NR': 'HBsAg is reactive while Anti-HCV and HIV I & II are non-reactive by Immunochromatographic (rapid) method. HBsAg is a screening test; confirmation by ELISA/CLIA and HBV DNA PCR is recommended.',
                // Scenario 3: Only HCV Reactive
                'NR_R_NR': 'Anti-HCV is reactive while HBsAg and HIV I & II are non-reactive by Immunochromatographic (rapid) method. Anti-HCV is a screening test; confirmation by ELISA/CLIA and HCV RNA PCR is recommended.',
                // Scenario 4: Only HIV Reactive
                'NR_NR_R': 'HIV I & II are reactive while HBsAg and Anti-HCV are non-reactive by Immunochromatographic (rapid) method. This is a screening test; confirmation by ELISA/CLIA and further evaluation as per standard HIV testing algorithm is recommended.',
                // Scenario 5: All Non-Reactive
                'NR_NR_NR': 'HBsAg, Anti-HCV and HIV I & II are non-reactive by Immunochromatographic (rapid) method. These are screening tests; results should be interpreted in clinical context. If clinically indicated, repeat testing may be considered.'
            };

            function isReactive(val) {
                if (!val) return null;
                var upper = val.toUpperCase().trim();
                // Handle Positive/Negative as equivalent to Reactive/Non-Reactive
                if (upper === 'POSITIVE') return true;
                if (upper === 'NEGATIVE') return false;
                if (upper.indexOf('REACTIVE') === -1) return null; // no recognizable value
                return upper.indexOf('NON') === -1; // true=Reactive, false=Non-Reactive
            }

            function getResultForTestId(testId) {
                // Find the result input for this test ID by looking at hidden test_id inputs
                var hiddenInputs = document.querySelectorAll('input[name*="[test_id]"]');
                for (var i = 0; i < hiddenInputs.length; i++) {
                    if (hiddenInputs[i].value === testId) {
                        var row = hiddenInputs[i].closest('.component-row');
                        if (row) {
                            var resultInput = row.querySelector('.result-input');
                            if (resultInput) return resultInput.value;
                        }
                    }
                }
                return null;
            }

            function evaluateScreeningPanel() {
                var hbsVal = getResultForTestId(SCREENING_IDS.hbsag);
                var hcvVal = getResultForTestId(SCREENING_IDS.hcv);
                var hivVal = getResultForTestId(SCREENING_IDS.hiv);

                // Need all 3 tests present
                if (hbsVal === null || hcvVal === null || hivVal === null) return;

                var hbs = isReactive(hbsVal);
                var hcv = isReactive(hcvVal);
                var hiv = isReactive(hivVal);

                // All must be recognizable (Reactive or Non-Reactive)
                if (hbs === null || hcv === null || hiv === null) return;

                var key = (hbs ? 'R' : 'NR') + '_' + (hcv ? 'R' : 'NR') + '_' + (hiv ? 'R' : 'NR');
                var comment = SCENARIOS[key] || null;

                if (comment) {
                    // Auto-populate the comments hidden field
                    var hidden = document.getElementById('commentsHidden');
                    if (hidden) {
                        hidden.value = comment;

                        // Update the modal textarea if it exists
                        var textarea = document.getElementById('commentsTextarea');
                        if (textarea) textarea.value = comment;

                        // Show badge indicator
                        var badge = document.getElementById('commentsBadge');
                        if (badge) badge.style.display = 'inline';

                        // Show auto-comment indicator on the button
                        var btn = document.getElementById('openCommentsBtn');
                        if (btn && !btn.querySelector('.auto-comment-tag')) {
                            var tag = document.createElement('span');
                            tag.className = 'auto-comment-tag';
                            tag.style.cssText = 'font-size:0.65rem; background:#dcfce7; color:#166534; padding:1px 5px; border-radius:4px; margin-left:4px; font-weight:700;';
                            tag.textContent = '🔬 Auto';
                            btn.appendChild(tag);
                        }
                    }
                }
            }

            // Listen for changes on all result inputs (input + change for selects)
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('result-input')) {
                    evaluateScreeningPanel();
                }
            });
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('result-input')) {
                    evaluateScreeningPanel();
                }
            });

            // Run once on page load in case values are already filled
            evaluateScreeningPanel();
        })();
    </script>

    {{-- ═══════ ICT MALARIA (Test 473) AUTO-COMMENT ═══════ --}}
    <script>
        (function() {
            const ICT_MALARIA_TEST_ID = '473';

            const ICT_COMMENTS = {
                'DETECTED': 'Malaria antigen is detected by Immunochromatographic (ICT/Rapid) method. This is a screening test; correlation with peripheral blood smear examination is recommended for confirmation and species identification. Clinical correlation is advised.',
                'NOT DETECTED': 'Malaria antigen is not detected by Immunochromatographic (ICT/Rapid) method. However, a negative result does not exclude malaria infection; if clinically suspected, repeat testing and/or peripheral blood smear examination is recommended.'
            };

            function getResultForTestId(testId) {
                var hiddenInputs = document.querySelectorAll('input[name*="[test_id]"]');
                for (var i = 0; i < hiddenInputs.length; i++) {
                    if (hiddenInputs[i].value === testId) {
                        var row = hiddenInputs[i].closest('.component-row');
                        if (row) {
                            var resultInput = row.querySelector('.result-input');
                            if (resultInput) return resultInput.value;
                        }
                    }
                }
                return null;
            }

            function isIctMalariaPresent() {
                var hiddenInputs = document.querySelectorAll('input[name*="[test_id]"]');
                for (var i = 0; i < hiddenInputs.length; i++) {
                    if (hiddenInputs[i].value === ICT_MALARIA_TEST_ID) return true;
                }
                return false;
            }

            function evaluateIctMalaria() {
                if (!isIctMalariaPresent()) return;

                var val = getResultForTestId(ICT_MALARIA_TEST_ID);
                if (!val) return;

                var upperVal = val.toUpperCase().trim();
                var comment = ICT_COMMENTS[upperVal] || null;
                if (!comment) return;

                // Auto-populate the comments hidden field
                var hidden = document.getElementById('commentsHidden');
                if (hidden) {
                    hidden.value = comment;

                    // Update the modal textarea if it exists
                    var textarea = document.getElementById('commentsTextarea');
                    if (textarea) textarea.value = comment;

                    // Show badge indicator
                    var badge = document.getElementById('commentsBadge');
                    if (badge) badge.style.display = 'inline';

                    // Show auto-comment indicator on the button
                    var btn = document.getElementById('openCommentsBtn');
                    if (btn && !btn.querySelector('.auto-comment-tag')) {
                        var tag = document.createElement('span');
                        tag.className = 'auto-comment-tag';
                        tag.style.cssText = 'font-size:0.65rem; background:#dcfce7; color:#166534; padding:1px 5px; border-radius:4px; margin-left:4px; font-weight:700;';
                        tag.textContent = '🦠 Auto';
                        btn.appendChild(tag);
                    }
                }
            }

            // Listen for changes on all result inputs
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('result-input')) {
                    evaluateIctMalaria();
                }
            });
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('result-input')) {
                    evaluateIctMalaria();
                }
            });

            // Run once on page load in case values are already filled
            evaluateIctMalaria();
        })();
    </script>

    {{-- ═══════ ESR (Test 376) AUTO-COMMENT ═══════ --}}
    <script>
        (function() {
            const ESR_TEST_ID = '376';
            const patientGender = @json(strtolower($patient->gender ?? 'male'));

            // Gender-specific normal max (Male: 0-15, Female: 0-20)
            const normalMax = (patientGender === 'female') ? 20 : 15;

            const ESR_COMMENTS = {
                'normal': 'ESR is within normal reference limits. Clinical correlation is advised where necessary.',
                'mild': 'ESR is mildly elevated, which may be associated with inflammatory, infectious, or other clinical conditions. Clinical correlation is recommended.',
                'significant': 'Markedly elevated ESR may indicate significant inflammatory, infectious, autoimmune, or other pathological conditions. Further clinical evaluation and correlation with other laboratory findings are recommended.'
            };

            function getResultForTestId(testId) {
                var hiddenInputs = document.querySelectorAll('input[name*="[test_id]"]');
                for (var i = 0; i < hiddenInputs.length; i++) {
                    if (hiddenInputs[i].value === testId) {
                        var row = hiddenInputs[i].closest('.component-row');
                        if (row) {
                            var resultInput = row.querySelector('.result-input');
                            if (resultInput) return resultInput.value;
                        }
                    }
                }
                return null;
            }

            function isEsrPresent() {
                var hiddenInputs = document.querySelectorAll('input[name*="[test_id]"]');
                for (var i = 0; i < hiddenInputs.length; i++) {
                    if (hiddenInputs[i].value === ESR_TEST_ID) return true;
                }
                return false;
            }

            function evaluateEsr() {
                if (!isEsrPresent()) return;

                var val = getResultForTestId(ESR_TEST_ID);
                if (!val || val.trim() === '') return;

                var numVal = parseFloat(val);
                if (isNaN(numVal)) return;

                var comment;
                if (numVal <= normalMax) {
                    comment = ESR_COMMENTS.normal;
                } else if (numVal >= 50) {
                    comment = ESR_COMMENTS.significant;
                } else {
                    comment = ESR_COMMENTS.mild;
                }

                // Auto-populate the comments hidden field
                var hidden = document.getElementById('commentsHidden');
                if (hidden) {
                    hidden.value = comment;

                    var textarea = document.getElementById('commentsTextarea');
                    if (textarea) textarea.value = comment;

                    var badge = document.getElementById('commentsBadge');
                    if (badge) badge.style.display = 'inline';

                    var btn = document.getElementById('openCommentsBtn');
                    if (btn && !btn.querySelector('.auto-comment-tag')) {
                        var tag = document.createElement('span');
                        tag.className = 'auto-comment-tag';
                        tag.style.cssText = 'font-size:0.65rem; background:#dcfce7; color:#166534; padding:1px 5px; border-radius:4px; margin-left:4px; font-weight:700;';
                        tag.textContent = '🩸 Auto';
                        btn.appendChild(tag);
                    }
                }
            }

            // Listen for changes on all result inputs
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('result-input')) evaluateEsr();
            });
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('result-input')) evaluateEsr();
            });

            // Run once on page load
            evaluateEsr();
        })();
    </script>

    {{-- ═══════ CRP (Test 323) AUTO-COMMENT ═══════ --}}
    <script>
        (function() {
            const CRP_TEST_ID = '323';

            const CRP_COMMENTS = {
                'normal': 'CRP level is within normal reference limits. No significant acute inflammatory response is indicated at the time of testing. Clinical correlation is advised where necessary.',
                'mild': 'Mild elevation of CRP may be associated with low-grade inflammation, infection, or other inflammatory conditions. Clinical correlation is recommended.',
                'moderate': 'Moderately elevated CRP suggests an active inflammatory or infectious process. Correlation with clinical findings and other laboratory investigations is recommended.',
                'marked': 'Markedly elevated CRP may indicate severe infection, significant inflammation, tissue injury, or other serious pathological conditions. Further clinical evaluation is strongly recommended.'
            };

            function getResultForTestId(testId) {
                var hiddenInputs = document.querySelectorAll('input[name*="[test_id]"]');
                for (var i = 0; i < hiddenInputs.length; i++) {
                    if (hiddenInputs[i].value === testId) {
                        var row = hiddenInputs[i].closest('.component-row');
                        if (row) {
                            var resultInput = row.querySelector('.result-input');
                            if (resultInput) return resultInput.value;
                        }
                    }
                }
                return null;
            }

            function isCrpPresent() {
                var hiddenInputs = document.querySelectorAll('input[name*="[test_id]"]');
                for (var i = 0; i < hiddenInputs.length; i++) {
                    if (hiddenInputs[i].value === CRP_TEST_ID) return true;
                }
                return false;
            }

            function evaluateCrp() {
                if (!isCrpPresent()) return;

                var val = getResultForTestId(CRP_TEST_ID);
                if (!val || val.trim() === '') return;

                var numVal = parseFloat(val);
                if (isNaN(numVal)) return;

                var comment;
                if (numVal < 5) {
                    comment = CRP_COMMENTS.normal;
                } else if (numVal >= 5 && numVal <= 20) {
                    comment = CRP_COMMENTS.mild;
                } else if (numVal > 20 && numVal <= 100) {
                    comment = CRP_COMMENTS.moderate;
                } else {
                    comment = CRP_COMMENTS.marked;
                }

                // Auto-populate the comments hidden field
                var hidden = document.getElementById('commentsHidden');
                if (hidden) {
                    hidden.value = comment;

                    var textarea = document.getElementById('commentsTextarea');
                    if (textarea) textarea.value = comment;

                    var badge = document.getElementById('commentsBadge');
                    if (badge) badge.style.display = 'inline';

                    var btn = document.getElementById('openCommentsBtn');
                    if (btn && !btn.querySelector('.auto-comment-tag')) {
                        var tag = document.createElement('span');
                        tag.className = 'auto-comment-tag';
                        tag.style.cssText = 'font-size:0.65rem; background:#dcfce7; color:#166534; padding:1px 5px; border-radius:4px; margin-left:4px; font-weight:700;';
                        tag.textContent = '🩸 Auto';
                        btn.appendChild(tag);
                    }
                }
            }

            // Listen for changes on all result inputs
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('result-input')) evaluateCrp();
            });
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('result-input')) evaluateCrp();
            });

            // Run once on page load
            evaluateCrp();
        })();
    </script>

    {{-- ═══════ RA FACTOR AUTO-COMMENT ═══════ --}}
    <script>
        (function() {
            const RA_COMMENTS = {
                'negative': 'Rheumatoid Factor is not detected by Latex Agglutination method. A negative result does not completely exclude rheumatoid arthritis or other autoimmune disorders, as seronegative rheumatoid arthritis may occur. If clinical suspicion persists, further evaluation including Anti-CCP antibodies, ESR, CRP, ANA profile, and rheumatologic assessment is recommended. Clinical correlation is advised.',
                'positive': 'Rheumatoid Factor is detected by Latex Agglutination method. Positive results may be associated with rheumatoid arthritis or other autoimmune/inflammatory disorders. Correlation with clinical findings and further rheumatologic evaluation is recommended.'
            };

            const COMPONENT_NAMES = ['RA FACTOR', 'RHEUMATOID FACTOR'];

            function isRaPresent() {
                var hiddenInputs = document.querySelectorAll('input[name*="[test_component_name]"]');
                for (var i = 0; i < hiddenInputs.length; i++) {
                    var val = hiddenInputs[i].value.trim().toUpperCase();
                    if (COMPONENT_NAMES.includes(val)) return true;
                }
                return false;
            }

            function getResultForRa() {
                var hiddenInputs = document.querySelectorAll('input[name*="[test_component_name]"]');
                for (var i = 0; i < hiddenInputs.length; i++) {
                    var val = hiddenInputs[i].value.trim().toUpperCase();
                    if (COMPONENT_NAMES.includes(val)) {
                        var row = hiddenInputs[i].closest('.component-row');
                        if (row) {
                            var resultInput = row.querySelector('.result-input');
                            if (resultInput) return resultInput.value;
                        }
                    }
                }
                return null;
            }

            function evaluateRa() {
                if (!isRaPresent()) return;

                var val = getResultForRa();
                if (!val || val.trim() === '') return;

                var strVal = val.trim().toLowerCase();
                
                var comment = null;
                if (strVal === 'negative' || strVal === 'non-reactive' || strVal === 'non reactive') {
                    comment = RA_COMMENTS.negative;
                } else if (strVal === 'positive' || strVal === 'reactive') {
                    comment = RA_COMMENTS.positive;
                }
                
                if (!comment) return;

                // Auto-populate the comments hidden field
                var hidden = document.getElementById('commentsHidden');
                if (hidden) {
                    hidden.value = comment;

                    var textarea = document.getElementById('commentsTextarea');
                    if (textarea) textarea.value = comment;

                    var badge = document.getElementById('commentsBadge');
                    if (badge) badge.style.display = 'inline';

                    var btn = document.getElementById('openCommentsBtn');
                    if (btn && !btn.querySelector('.auto-comment-tag')) {
                        var tag = document.createElement('span');
                        tag.className = 'auto-comment-tag';
                        tag.style.cssText = 'font-size:0.65rem; background:#dcfce7; color:#166534; padding:1px 5px; border-radius:4px; margin-left:4px; font-weight:700;';
                        tag.textContent = '🩸 Auto';
                        btn.appendChild(tag);
                    }
                }
            }

            // Listen for changes on all result inputs
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('result-input')) evaluateRa();
            });
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('result-input')) evaluateRa();
            });

            // Run once on page load
            evaluateRa();
        })();
    </script>

    {{-- CBC Differential Counter UI --}}
    <div id="cbcDiffCounter" style="display:none; position:fixed; bottom:100px; right:30px; z-index:9999; padding:15px 25px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.15); font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); transform: translateY(20px); opacity:0; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border: 2px solid #bae6fd;">
        <div style="font-size:0.7rem; color:#0369a1; font-weight:800; text-transform:uppercase; letter-spacing:1px; margin-bottom:5px;">Differential Count</div>
        <div style="display:flex; align-items:baseline; gap:5px;">
            <span id="cbcTotalValue" style="font-size:3rem; font-weight:900; line-height:1; color:#0c4a6e;">0</span>
            <span style="font-size:1.4rem; font-weight:800; color:#0369a1;">%</span>
        </div>
        <div id="cbcCounterStatus" style="font-size:0.9rem; font-weight:700; margin-top:8px; display:flex; align-items:center; gap:8px;">
            <span id="cbcStatusIcon">⏳</span>
            <span id="cbcStatusText">Summing...</span>
        </div>
    </div>

    <script>
        (function() {
            const cbcFields = ['Neutrophils', 'Lymphocytes', 'Monocytes', 'Eosinophils'];
            const counterEl = document.getElementById('cbcDiffCounter');
            const totalValEl = document.getElementById('cbcTotalValue');
            const statusTxtEl = document.getElementById('cbcStatusText');
            const statusIconEl = document.getElementById('cbcStatusIcon');

            function calculateCurrentTotal() {
                let total = 0;
                document.querySelectorAll('.component-row').forEach(row => {
                    const nameInput = row.querySelector('input[name*="[test_component_name]"]');
                    if (nameInput && cbcFields.includes(nameInput.value)) {
                        const input = row.querySelector('.result-input');
                        if (input) total += parseFloat(input.value) || 0;
                    }
                });
                return total;
            }

            function hideCounter() {
                counterEl.style.transform = 'translateY(20px)';
                counterEl.style.opacity = '0';
                setTimeout(() => {
                    if (counterEl.style.opacity === '0') counterEl.style.display = 'none';
                }, 300);
            }

            function showCounter() {
                if (counterEl.style.display === 'none' || counterEl.style.opacity === '0') {
                    counterEl.style.display = 'block';
                    setTimeout(() => {
                        counterEl.style.transform = 'translateY(0)';
                        counterEl.style.opacity = '1';
                    }, 10);
                }
            }

            function updateCounter() {
                let total = calculateCurrentTotal();
                totalValEl.textContent = Math.round(total);
                
                if (Math.round(total) === 100) {
                    hideCounter();
                } else if (Math.round(total) > 100) {
                    // Over 100 — show red warning, do NOT hide
                    showCounter();
                    counterEl.style.borderColor = '#ef4444';
                    counterEl.style.background = 'rgba(254,226,226,0.97)';
                    totalValEl.style.color = '#dc2626';
                    statusTxtEl.textContent = 'Over 100!';
                    statusTxtEl.style.color = '#dc2626';
                    statusIconEl.textContent = '⚠️';
                } else {
                    showCounter();
                    counterEl.style.borderColor = '#0ea5e9';
                    counterEl.style.background = 'rgba(255,255,255,0.95)';
                    totalValEl.style.color = '#0369a1';
                    statusTxtEl.textContent = 'Current Sum';
                    statusTxtEl.style.color = '#0369a1';
                    statusIconEl.textContent = '📊';
                }
            }

            document.addEventListener('focusin', (e) => {
                if (e.target.classList.contains('result-input')) {
                    const row = e.target.closest('.component-row');
                    if (!row) return;
                    
                    const nameInput = row.querySelector('input[name*="[test_component_name]"]');
                    const compName = nameInput ? nameInput.value : '';

                    if (cbcFields.includes(compName)) {
                        let total = calculateCurrentTotal();
                        if (Math.round(total) !== 100) {
                            showCounter();
                        }
                        updateCounter();
                    } else {
                        // Moving to a non-CBC field: only hide if total is exactly 100 or below 100
                        // Keep the counter visible if total > 100 so user sees the warning
                        let total = calculateCurrentTotal();
                        if (Math.round(total) > 100) {
                            updateCounter();
                        } else {
                            hideCounter();
                        }
                    }
                }
            });

            document.addEventListener('input', (e) => {
                if (e.target.classList.contains('result-input')) {
                    const row = e.target.closest('.component-row');
                    if (!row) return;
                    
                    const nameInput = row.querySelector('input[name*="[test_component_name]"]');
                    const compName = nameInput ? nameInput.value : '';
                    
                    if (cbcFields.includes(compName)) {
                        updateCounter();
                    }
                }
            });
        })();
    </script>
@endsection