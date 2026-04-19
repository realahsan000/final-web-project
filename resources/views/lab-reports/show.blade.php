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
    <div class="card" style="margin-bottom:1.5rem; border:none; box-shadow: 0 8px 24px rgba(14, 165, 233, 0.08); border-radius:16px; overflow:hidden;">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center; background:linear-gradient(135deg, #0ea5e9, #0284c7); border-bottom: none; padding: 24px;">
            <div style="display:flex; align-items:center; gap: 12px;">
                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 12px; display:flex; align-items:center; justify-content:center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                </div>
                <div>
                    <h3 style="margin:0; font-weight:800; color:white; font-size: 1.5rem; letter-spacing: 0.5px;">Report: {{ $labReport->report_number }}</h3>
                    <div style="color: rgba(255,255,255,0.8); font-size: 0.9rem; margin-top: 4px; font-weight: 500;">Comprehensive Patient Record</div>
                </div>
            </div>
            <span style="font-size:0.9rem; background: {{ $labReport->isCompleted() ? '#10b981' : '#f59e0b' }}; color: white; font-weight:800; padding:6px 16px; border-radius: 30px; box-shadow: 0 2px 6px rgba(0,0,0,0.15); letter-spacing: 1px; display: inline-flex; align-items: center; gap: 6px;">
                @if($labReport->isCompleted())
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                @endif
                {{ strtoupper($labReport->status) }}
            </span>
        </div>
        <div class="card-body" style="padding:24px; background:#f8fafc">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.5rem">
                
                {{-- Info Boxes --}}
                <div style="background:white; padding:16px; border-radius:12px; border-left: 4px solid #3b82f6; box-shadow:0 2px 10px rgba(0,0,0,0.03); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <small style="color:#64748b;display:block;margin-bottom:6px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Patient</small>
                    <strong style="color: #0f172a; font-size: 1.1rem; display: block;">{{ $labReport->patient?->name }}</strong>
                    <div style="color:#3b82f6;font-size:0.85rem; font-weight: 600; margin-top: 4px;">{{ $labReport->patient?->mr_number }}</div>
                </div>

                <div style="background:white; padding:16px; border-radius:12px; border-left: 4px solid #8b5cf6; box-shadow:0 2px 10px rgba(0,0,0,0.03); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <small style="color:#64748b;display:block;margin-bottom:6px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Gender / Age</small>
                    <strong style="color: #0f172a; font-size: 1.1rem; display: block;">{{ $labReport->patient?->gender }}, {{ $labReport->patient?->age }} yrs</strong>
                </div>

                <div style="background:white; padding:16px; border-radius:12px; border-left: 4px solid #f43f5e; box-shadow:0 2px 10px rgba(0,0,0,0.03); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <small style="color:#64748b;display:block;margin-bottom:6px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Blood Group</small>
                    <strong style="color: {{ !empty($labReport->patient?->blood_group) ? '#e11d48' : '#0f172a' }}; font-size: 1.1rem; display: block;">{{ !empty($labReport->patient?->blood_group) ? $labReport->patient->blood_group : 'Unknown' }}</strong>
                </div>

                <div style="background:white; padding:16px; border-radius:12px; border-left: 4px solid #10b981; box-shadow:0 2px 10px rgba(0,0,0,0.03); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <small style="color:#64748b;display:block;margin-bottom:6px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Visit Date</small>
                    <strong style="color: #0f172a; font-size: 1.1rem; display: block;">{{ $labReport->visit?->visit_date?->format('d M Y') }}</strong>
                </div>

                <div style="background:white; padding:16px; border-radius:12px; border-left: 4px solid #14b8a6; box-shadow:0 2px 10px rgba(0,0,0,0.03); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <small style="color:#64748b;display:block;margin-bottom:6px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Report Date</small>
                    <strong style="color: #0f172a; font-size: 1.1rem; display: block;">{{ $labReport->report_date?->format('d M Y') }}</strong>
                </div>

                <div style="background:white; padding:16px; border-radius:12px; border-left: 4px solid #f59e0b; box-shadow:0 2px 10px rgba(0,0,0,0.03); transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    @php
                        $refD = $labReport->patient?->doctor?->doctor_name ?? ($labReport->patient?->referring_doctor ?: 'Self');
                        $conD = $labReport->patient?->consultant_doctor;
                    @endphp
                    @if ($conD && $refD !== 'Self')
                        <small style="color:#64748b;display:block;margin-bottom:6px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Ref. Doctor / Consultant</small>
                        <strong style="color: #b45309; font-size: 1rem; display: block; line-height: 1.4;">{{ $refD }} <br> <span style="font-size:0.9rem; color:#d97706">{{ $conD }}</span></strong>
                    @elseif ($conD && $refD === 'Self')
                        <small style="color:#64748b;display:block;margin-bottom:6px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Consultant</small>
                        <strong style="color: #b45309; font-size: 1.1rem; display: block;">{{ $conD }}</strong>
                    @else
                        <small style="color:#64748b;display:block;margin-bottom:6px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Referring Doctor</small>
                        <strong style="color: #b45309; font-size: 1.1rem; display: block;">{{ $refD }}</strong>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Results Table --}}
    <div class="card" style="margin-bottom:1.5rem; border:none; box-shadow: 0 8px 24px rgba(16, 185, 129, 0.08); border-radius:16px; overflow:hidden;">
        <div class="card-header" style="background:linear-gradient(135deg, #10b981, #059669); border-bottom:none; padding: 20px 24px;">
            <div style="display:flex; align-items:center; gap: 12px;">
                <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 10px; display:flex; align-items:center; justify-content:center;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.31"></path><path d="M14 9.3V1.99"></path><path d="M8.5 2h7"></path><path d="M14 9.3a6.5 6.5 0 1 1-4 0"></path><path d="M5.52 16h12.96"></path></svg>
                </div>
                <h3 style="margin:0; font-weight:800; color:white; font-size: 1.3rem; letter-spacing: 0.5px;">Test Results</h3>
            </div>
        </div>
        <div class="card-body" style="padding:0">
            <form id="smsForm" method="POST" action="{{ route('lab-reports.send-sms', $labReport) }}">
                @csrf
                <div class="table-wrapper">
                    <table class="data-table" style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background-color: #f1f5f9; border-bottom: 2px solid #e2e8f0;">
                                <th class="sms-checkbox-cell" style="display:none; width:40px; text-align:center; padding: 14px 16px;">
                                    <input type="checkbox" id="selectAllSms" title="Select All">
                                </th>
                                <th style="padding: 14px 16px; color:#475569; font-size:0.8rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; text-align:left;">Test</th>
                                <th style="padding: 14px 16px; color:#475569; font-size:0.8rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; text-align:left;">Component</th>
                                <th style="padding: 14px 16px; color:#475569; font-size:0.8rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; text-align:left;">Result</th>
                                <th style="padding: 14px 16px; color:#475569; font-size:0.8rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; text-align:left;">Unit</th>
                                <th style="padding: 14px 16px; color:#475569; font-size:0.8rem; font-weight:800; text-transform:uppercase; letter-spacing:1px; text-align:left;">Normal Range</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $currentTestId = null; @endphp
                            @forelse ($labReport->results?->sortBy('test_id') as $index => $result)
                                <tr style="border-bottom: 1px solid #f1f5f9; background-color: {{ $index % 2 === 0 ? '#ffffff' : '#f8fafc' }}; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f1f5f9'" onmouseout="this.style.backgroundColor='{{ $index % 2 === 0 ? '#ffffff' : '#f8fafc' }}'">
                                    <td class="sms-checkbox-cell" style="display:none; text-align:center; padding: 16px;">
                                        @if($result->result_value)
                                            <input type="checkbox" name="component_ids[]" value="{{ $result->id }}" class="sms-component-check" style="cursor:pointer; width: 16px; height: 16px; accent-color: #10b981;">
                                        @endif
                                    </td>
                                    <td style="padding: 16px;">
                                        @if ($result->test_id !== $currentTestId)
                                            <strong style="color:#0f172a; font-size: 1rem;">{{ $result->test?->name }}</strong>
                                            <div style="color:#64748b;font-size:0.8rem; margin-top:2px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">{{ $result->test?->category?->name ?? '' }}</div>
                                            @php $currentTestId = $result->test_id; @endphp
                                        @endif
                                    </td>
                                    <td style="padding: 16px; color: #334155; font-weight: 500;">{{ $result->test_component_name }}</td>
                                    <td style="padding: 16px;">
                                        @if ($result->result_value)
                                            <strong style="color: #0f172a; font-size: 1.05rem; background: rgba(16,185,129,0.1); padding: 4px 10px; border-radius: 6px; border: 1px solid rgba(16,185,129,0.2);">{{ $result->result_value }}</strong>
                                        @else
                                            <span style="color:#94a3b8;font-style:italic; font-size:0.9rem;">Not entered</span>
                                        @endif
                                    </td>
                                    <td style="padding: 16px; color: #64748b; font-weight: 500;">{{ $result->unit ?? '—' }}</td>
                                    <td style="padding: 16px; color: #64748b; font-weight: 500;">{{ $result->normal_range ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center;padding:3rem;color:#94a3b8; font-size:1.1rem;">
                                        <div style="font-size:2.5rem; margin-bottom:10px;">🧪</div>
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

    {{-- Comments & Remarks --}}
    @if(!empty($labReport->comments) || !empty($labReport->remarks))
        <div class="card" style="margin-bottom:1.5rem">
            <div class="card-header">
                <h3>Comments & Remarks</h3>
            </div>
            <div class="card-body" style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:6px;font-weight:600;">💬 Comments</small>
                    @if(!empty($labReport->comments))
                        <div style="background:var(--gray-50,#f8fafc); padding:12px 16px; border-radius:8px; border-left:3px solid #8b5cf6; font-size:0.9rem; line-height:1.6; white-space:pre-wrap;">{{ $labReport->comments }}</div>
                    @else
                        <span style="color:var(--text-secondary);font-style:italic;font-size:0.85rem;">No comments added</span>
                    @endif
                </div>
                <div>
                    <small style="color:var(--text-secondary);display:block;margin-bottom:6px;font-weight:600;">📝 Remarks</small>
                    @if(!empty($labReport->remarks))
                        <div style="background:var(--gray-50,#f8fafc); padding:12px 16px; border-radius:8px; border-left:3px solid #f59e0b; font-size:0.9rem; line-height:1.6; white-space:pre-wrap;">{{ $labReport->remarks }}</div>
                    @else
                        <span style="color:var(--text-secondary);font-style:italic;font-size:0.85rem;">No remarks added</span>
                    @endif
                </div>
            </div>
        </div>
    @endif


    {{-- Action Buttons --}}
    <div style="display:flex;gap:16px;flex-wrap:wrap; margin-bottom: 2rem;">
        @if ($labReport->isPending())
            <a href="{{ route('lab-reports.results.enter', $labReport) }}" class="btn btn-primary" style="background: linear-gradient(135deg, #3b82f6, #2563eb); border: none; box-shadow: 0 4px 12px rgba(37,99,235,0.3); font-weight: 600; padding: 10px 20px;">
                ✏️ Enter / Edit Results
            </a>

            @if ($labReport->allResultsFilled())
                <form method="POST" action="{{ route('lab-reports.complete', $labReport) }}" style="display:inline"
                    onsubmit="return confirm('Mark this report as completed? This action restricts further editing.')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #10b981, #059669); border: none; box-shadow: 0 4px 12px rgba(16,185,129,0.3); font-weight: 600; padding: 10px 20px;">
                        ✅ Mark as Completed
                    </button>
                </form>
            @endif
        @elseif (auth()->user()->isAdmin())
            <a href="{{ route('lab-reports.results.enter', $labReport) }}" class="btn btn-outline" style="border: 2px solid #3b82f6; color: #2563eb; font-weight: 600; padding: 10px 20px; border-radius: 8px;">
                ✏️ Edit Results (Admin)
            </a>
        @endif

        <a href="{{ route('lab-reports.index') }}" class="btn btn-outline" style="border: 2px solid #cbd5e1; color: #475569; font-weight: 600; padding: 10px 20px; border-radius: 8px;">← Back to Reports</a>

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
                <a href="{{ route('lab-reports.print', $labReport) }}" target="_blank" class="btn btn-primary" style="background-color: #4f46e5; border-color: #4338ca;">
                    🖨️ Print w/ Heading
                </a>
                <a href="{{ route('lab-reports.print', $labReport) }}?without_heading=1" target="_blank" class="btn btn-primary" style="background-color: #0ea5e9; border-color: #0284c7;">
                    🖨️ Print w/o Heading
                </a>

                <!-- Export/Generate & Download -->
                <form method="POST" action="{{ route('lab-reports.generate-pdf', $labReport) }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="background-color: #2563eb;">
                        📄 Generate & Save PDF
                    </button>
                </form>

                @if($labReport->pdf_file_path)
                    <a href="{{ route('lab-reports.download', $labReport) }}" class="btn btn-outline" style="color: #10b981; border-color: #10b981;">
                        ⬇️ Download Latest PDF
                    </a>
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
