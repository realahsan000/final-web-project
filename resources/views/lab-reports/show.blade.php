@extends('layouts.app')

@section('title', 'Report ' . $labReport->report_number)
@section('breadcrumb', 'Home / Result Entry / ' . $labReport->report_number)

@section('content')
    @php
        $totalDue = $labReport->patient ?
            $labReport->patient->invoices()
                ->where('status', '!=', 'Paid')
                ->get()
                ->sum(fn($i) => $i->total_amount - $i->paid_amount) : 0;
    @endphp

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

    {{-- Due Amount Caution Alert --}}
    @if($totalDue > 0)
        <div class="alert alert-danger" style="background-color: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 1rem; margin-bottom: 1.5rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 12px;">
            <div style="font-size: 1.5rem;">⚠️</div>
            <div>
                <strong style="font-size: 1.1rem;">CAUTION: Payment Pending</strong>
                <p style="margin: 4px 0 0 0;">This patient has a total outstanding balance of <strong>₨ {{ number_format($totalDue, 2) }}</strong>. Please clear all dues before providing the report.</p>
            </div>
        </div>
    @endif

    {{-- Report Header --}}
    <div class="card" style="margin-bottom:1.5rem">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3>Report: {{ $labReport->report_number }}</h3>
            <span class="status {{ $labReport->isCompleted() ? 'completed' : 'pending' }}" style="font-size:0.9rem">
                {{ $labReport->status }}
            </span>
        </div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem">
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:4px">Patient</small>
                    <strong>{{ $labReport->patient?->name }}</strong>
                    <div style="color:var(--text-secondary);font-size:0.85rem">{{ $labReport->patient?->mr_number }}</div>
                </div>
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:4px">Gender / Age</small>
                    <strong>{{ $labReport->patient?->gender }}, {{ $labReport->patient?->age }} yrs</strong>
                </div>
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:4px">NIC</small>
                    <strong>{{ $labReport->patient?->cnic ?? '—' }}</strong>
                </div>
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:4px">Blood Group</small>
                    <strong>{{ !empty($labReport->patient?->blood_group) ? $labReport->patient->blood_group : 'Unknown' }}</strong>
                </div>
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:4px">Visit Date</small>
                    <strong>{{ $labReport->visit?->visit_date?->format('d M Y') }}</strong>
                </div>
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:4px">Report Date</small>
                    <strong>{{ $labReport->report_date?->format('d M Y') }}</strong>
                </div>
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:4px">Created By</small>
                    <strong>{{ $labReport->creator?->name }}</strong>
                </div>
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:4px">Referring Doctor</small>
                    <strong>{{ $labReport->patient?->referring_doctor }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- Results Table --}}
    <div class="card" style="margin-bottom:1.5rem">
        <div class="card-header">
            <h3>Test Results</h3>
        </div>
        <div class="card-body" style="padding:0">
            <form id="smsForm" method="POST" action="{{ route('lab-reports.send-sms', $labReport) }}">
                @csrf
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="sms-checkbox-cell" style="display:none; width:40px; text-align:center;">
                                    <input type="checkbox" id="selectAllSms" title="Select All">
                                </th>
                                <th>Test</th>
                            <th>Component</th>
                            <th>Result</th>
                            <th>Unit</th>
                            <th>Normal Range</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $currentTestId = null; @endphp
                        @forelse ($labReport->results?->sortBy('test_id') as $result)
                            <tr>
                                <td class="sms-checkbox-cell" style="display:none; text-align:center;">
                                    @if($result->result_value)
                                        <input type="checkbox" name="component_ids[]" value="{{ $result->id }}" class="sms-component-check" style="cursor:pointer;">
                                    @endif
                                </td>
                                <td>
                                    @if ($result->test_id !== $currentTestId)
                                        <strong>{{ $result->test?->name }}</strong>
                                        <div style="color:var(--text-secondary);font-size:0.8rem">{{ $result->test?->category?->name ?? '' }}</div>
                                        @php $currentTestId = $result->test_id; @endphp
                                    @endif
                                </td>
                                <td>{{ $result->test_component_name }}</td>
                                <td>
                                    @if ($result->result_value)
                                        <strong>{{ $result->result_value }}</strong>
                                    @else
                                        <span style="color:var(--text-secondary);font-style:italic">Not entered</span>
                                    @endif
                                </td>
                                <td>{{ $result->unit ?? '—' }}</td>
                                <td>{{ $result->normal_range ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;padding:2rem;color:var(--text-secondary)">
                                    No results entered yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Send SMS Action Section (Hidden by default) -->
            <div id="sendSmsContainer" style="display:none; padding:16px; border-top:1px solid #e2e8f0; background:#f8fafc; text-align:right;">
                <button type="submit" class="btn btn-primary" style="background:#10b981; border-color:#059669; padding:8px 24px;">
                    ✉️ Send SMS to Patient
                </button>
            </div>
            </form>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div style="display:flex;gap:12px;flex-wrap:wrap">
        @if ($labReport->isPending())
            <a href="{{ route('lab-reports.results.enter', $labReport) }}" class="btn btn-primary">
                ✏️ Enter / Edit Results
            </a>

            @if ($labReport->allResultsFilled())
                <form method="POST" action="{{ route('lab-reports.complete', $labReport) }}" style="display:inline"
                    onsubmit="return confirm('Mark this report as completed? This action restricts further editing.')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary" style="background:var(--success,#10b981)">
                        ✅ Mark as Completed
                    </button>
                </form>
            @endif
        @elseif (auth()->user()->isAdmin())
            <a href="{{ route('lab-reports.results.enter', $labReport) }}" class="btn btn-outline">
                ✏️ Edit Results (Admin)
            </a>
        @endif

        <a href="{{ route('lab-reports.index') }}" class="btn btn-outline">← Back to Reports</a>
    </div>

    {{-- R25: QR Code Verification Section --}}
    @if ($labReport->isCompleted() && $labReport->qr_code_path)
        <div class="card" style="margin-top:1.5rem">
            <div class="card-header">
                <h3>QR Code Verification</h3>
            </div>
            <div class="card-body" style="text-align:center;padding:24px">
                <img src="{{ asset('storage/qrcodes/' . $labReport->qr_code_path) }}"
                     alt="QR Code for report verification"
                     style="width:200px;height:200px;border:1px solid var(--gray-200,#e2e8f0);border-radius:8px;padding:8px">
                <p style="margin-top:12px;font-size:13px;color:var(--text-secondary,#64748b)">
                    Scan QR Code to verify report authenticity
                </p>
                <p style="margin-top:6px;font-size:11px;color:var(--text-secondary,#94a3b8);word-break:break-all">
                    {{ url('/verify-report/' . $labReport->verification_token) }}
                </p>
            </div>
        </div>
    @endif

    {{-- PDF Export & Print Actions (R11) --}}
    @if ($labReport->isCompleted() && auth()->user()->role->name !== 'Technician')
        <div class="card" style="margin-top: 1.5rem; background-color: #f8fafc; border-left: 4px solid #2563eb;">
            <div class="card-header">
                <h3>Report Actions (PDF)</h3>
            </div>
            <div class="card-body" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                <!-- Preview -->
                <a href="{{ route('lab-reports.preview', $labReport) }}" target="_blank" class="btn btn-outline" style="border-color: #64748b; color: #475569;">
                    👁️ Preview
                </a>
                
                <!-- Print -->
                @if($totalDue > 0)
                    <a href="#" onclick="alert('Cannot access PDF. The patient has a total pending due amount of Rs {{ number_format($totalDue, 2) }}. Please clear all dues first.'); return false;" class="btn btn-primary" style="background-color: #ef4444; border-color: #dc2626;">
                        🖨️ Print (Due: ₨ {{ number_format($totalDue, 2) }})
                    </a>
                @else
                    <a href="{{ route('lab-reports.print', $labReport) }}" target="_blank" class="btn btn-primary" style="background-color: #4f46e5; border-color: #4338ca;">
                        🖨️ Print
                    </a>
                @endif

                <!-- Export/Generate & Download -->
                <form method="POST" action="{{ route('lab-reports.generate-pdf', $labReport) }}" style="display:inline">
                    @csrf
                    @if($totalDue > 0)
                        <button type="button" onclick="alert('Cannot access PDF. The patient has a total pending due amount of Rs {{ number_format($totalDue, 2) }}. Please clear all dues first.'); return false;" class="btn btn-primary" style="background-color: #ef4444; border-color: #dc2626;">
                            📄 Generate & Save PDF (Due: ₨ {{ number_format($totalDue, 2) }})
                        </button>
                    @else
                        <button type="submit" class="btn btn-primary" style="background-color: #2563eb;">
                            📄 Generate & Save PDF
                        </button>
                    @endif
                </form>

                @if($labReport->pdf_file_path)
                    @if($totalDue > 0)
                        <a href="#" onclick="alert('Cannot access PDF. The patient has a total pending due amount of Rs {{ number_format($totalDue, 2) }}. Please clear all dues first.'); return false;" class="btn btn-outline" style="color: #ef4444; border-color: #ef4444;">
                            ⬇️ Download Latest PDF (Due: ₨ {{ number_format($totalDue, 2) }})
                        </a>
                    @else
                        <a href="{{ route('lab-reports.download', $labReport) }}" class="btn btn-outline" style="color: #10b981; border-color: #10b981;">
                            ⬇️ Download Latest PDF
                        </a>
                    @endif
                    <span style="font-size: 0.85rem; color: #64748b; margin-left: 10px;">
                        Last generated: {{ $labReport->generated_at->diffForHumans() }}
                    </span>
                @endif
                
                <!-- Send SMS Toggle -->
                <div style="margin-left:auto; display:flex; align-items:center; gap:8px;">
                    <span style="font-size:0.9rem; font-weight:600; color:#475569;">SMS Mode</span>
                    <label style="position:relative; display:inline-block; width:44px; height:24px; margin-bottom:0;">
                        <input type="checkbox" id="smsToggle" style="opacity:0; width:0; height:0;">
                        <span style="position:absolute; cursor:pointer; top:0; left:0; right:0; bottom:0; background-color:#cbd5e1; transition:.4s; border-radius:24px;" id="smsToggleSlider">
                            <span style="position:absolute; content:''; height:18px; width:18px; left:3px; bottom:3px; background-color:white; transition:.4s; border-radius:50%;" id="smsToggleCircle"></span>
                        </span>
                    </label>
                </div>
            </div>
        </div>
    @endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const smsToggle = document.getElementById('smsToggle');
        const smsToggleSlider = document.getElementById('smsToggleSlider');
        const smsToggleCircle = document.getElementById('smsToggleCircle');
        const smsCells = document.querySelectorAll('.sms-checkbox-cell');
        const sendSmsContainer = document.getElementById('sendSmsContainer');
        const smsCheckboxes = document.querySelectorAll('.sms-component-check');
        const selectAllSms = document.getElementById('selectAllSms');

        if(smsToggle) {
            smsToggle.addEventListener('change', function() {
                const isEnabled = this.checked;
                
                // Toggle switch UI
                if(isEnabled) {
                    smsToggleSlider.style.backgroundColor = '#10b981';
                    smsToggleCircle.style.transform = 'translateX(20px)';
                } else {
                    smsToggleSlider.style.backgroundColor = '#cbd5e1';
                    smsToggleCircle.style.transform = 'translateX(0)';
                }
                
                smsCells.forEach(cell => cell.style.display = isEnabled ? 'table-cell' : 'none');
                
                sendSmsContainer.style.display = isEnabled ? 'block' : 'none';
                
                // Uncheck all if disabled
                if (!isEnabled) {
                    smsCheckboxes.forEach(cb => cb.checked = false);
                    if (selectAllSms) selectAllSms.checked = false;
                }
            });

            const updateSmsContainer = () => {
                const checkedCount = Array.from(smsCheckboxes).filter(chk => chk.checked).length;
                if (selectAllSms) {
                    selectAllSms.checked = checkedCount === smsCheckboxes.length && smsCheckboxes.length > 0;
                }
            };

            smsCheckboxes.forEach(cb => {
                cb.addEventListener('change', updateSmsContainer);
            });

            if (selectAllSms) {
                selectAllSms.addEventListener('change', function() {
                    const isChecked = this.checked;
                    smsCheckboxes.forEach(cb => cb.checked = isChecked);
                    updateSmsContainer();
                });
            }
        }
    });
</script>
@endsection
