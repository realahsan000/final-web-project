<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab Report - {{ $labReport->report_number }}</title>
    <style>
        /* ── Base Reset ─────────────────────────────────── */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', 'Helvetica', 'Arial', sans-serif;
            font-size: 10pt;
            color: #1a1a1a;
            padding: 20px 25px;
            line-height: 1.4;
        }

        /* ── Header ─────────────────────────────────────── */
        .header-bar {
            width: 100%;
            border-bottom: 3px solid #006064;
            padding-bottom: 10px;
            margin-bottom: 0;
        }
        .header-bar td {
            vertical-align: middle;
        }
        .lab-name {
            font-size: 24pt;
            font-weight: 800;
            color: #004d40;
            letter-spacing: 1px;
            margin: 0;
        }
        .lab-name-urdu {
            font-size: 16pt;
            font-weight: 700;
            color: #004d40;
            direction: rtl;
        }
        .lab-subtitle {
            font-size: 13pt;
            font-weight: 700;
            color: #333;
            text-align: center;
            margin: 2px 0 0 0;
        }
        .caduceus-icon {
            width: 50px;
            height: 50px;
        }
        .accreditation-box {
            text-align: right;
            font-size: 7.5pt;
            color: #555;
            line-height: 1.3;
        }
        .accreditation-box .badge {
            display: inline-block;
            border: 2px solid #006064;
            border-radius: 4px;
            padding: 3px 8px;
            font-weight: 700;
            font-size: 9pt;
            color: #006064;
            letter-spacing: 0.5px;
        }

        /* ── Patient Info ───────────────────────────────── */
        .patient-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            border: 1px solid #888;
        }
        .patient-grid td {
            padding: 3px 8px;
            font-size: 9pt;
            border-bottom: 1px solid #ccc;
            vertical-align: top;
        }
        .patient-grid .lbl {
            font-weight: 700;
            color: #333;
            white-space: nowrap;
            width: 15%;
        }
        .patient-grid .val {
            color: #000;
            font-weight: 600;
        }
        .patient-grid .val-name {
            color: #000;
            font-weight: 700;
            text-transform: uppercase;
        }
        .patient-grid .sep {
            width: 5px;
            padding: 0 3px;
            color: #666;
        }

        /* ── Report Title ──────────────────────────────── */
        .report-title {
            text-align: center;
            font-size: 16pt;
            font-weight: 800;
            color: #1a1a1a;
            padding: 10px 0 6px 0;
            border-bottom: 2px solid #000;
            margin-bottom: 4px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* ── Section Headers ───────────────────────────── */
        .section-hdr {
            font-weight: 800;
            font-size: 10.5pt;
            color: #1a1a1a;
            padding: 6px 8px 3px 8px;
            border-bottom: 1px solid #999;
            margin-top: 6px;
        }
        .sample-type {
            font-size: 9pt;
            color: #444;
            padding: 2px 8px 4px 8px;
            font-weight: 600;
        }

        /* ── Results Table ──────────────────────────────── */
        .results-table {
            width: 100%;
            border-collapse: collapse;
        }
        .results-table th {
            background-color: #f0f0f0;
            color: #333;
            font-size: 8.5pt;
            font-weight: 700;
            text-transform: capitalize;
            padding: 5px 8px;
            border-bottom: 2px solid #666;
            border-top: 1px solid #999;
        }
        .results-table td {
            padding: 4px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 9.5pt;
            vertical-align: top;
        }
        .results-table tr:last-child td {
            border-bottom: 1px solid #999;
        }

        /* Column widths & alignment */
        .col-test { width: 18%; text-align: left; }
        .col-result { width: 10%; text-align: center; font-weight: 700; }
        .col-flag { width: 4%; text-align: center; }
        .col-unit { width: 10%; text-align: left; }
        .col-ref { width: 22%; text-align: left; }
        .col-method { width: 36%; text-align: left; }

        /* Result flags */
        .flag-high { color: #cc0000; font-weight: 800; }
        .flag-low  { color: #0033cc; font-weight: 800; }
        .val-high  { color: #cc0000; font-weight: 800; }
        .val-low   { color: #0033cc; font-weight: 800; }

        /* ── Footer ─────────────────────────────────────── */
        .footer-note {
            font-size: 8pt;
            color: #333;
            padding: 6px 0 4px 0;
            border-top: 1px solid #000;
            margin-top: 20px;
        }
        .footer-table {
            width: 100%;
            margin-top: 10px;
        }
        .footer-table td {
            vertical-align: top;
            padding: 4px;
        }
        .sig-block {
            font-size: 8.5pt;
            color: #333;
            text-align: center;
        }
        .sig-block .sig-title {
            font-weight: 700;
            color: #555;
            margin-bottom: 25px;
        }
        .sig-block .sig-name {
            font-weight: 800;
            color: #000;
            font-size: 9pt;
            text-transform: uppercase;
        }
        .sig-block .sig-role {
            font-weight: 600;
            color: #444;
            font-size: 8pt;
        }
        .sig-block .sig-license {
            font-size: 7.5pt;
            color: #666;
        }
        .sig-line {
            width: 150px;
            border-bottom: 1px solid #000;
            margin: 0 auto 5px auto;
        }
        .stamp-box {
            border: 1px solid #006064;
            border-radius: 4px;
            padding: 4px 10px;
            display: inline-block;
            font-size: 8pt;
            font-weight: 700;
            color: #006064;
        }

        /* ── Print-specific ─────────────────────────────── */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            @page { margin: 10mm 12mm; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    @php
        $patient = $labReport->patient;
        $visit = $labReport->visit;
        $groupedResults = $labReport->results?->groupBy('test_id');
        $regDate = $patient?->registration_date ?? $labReport->created_at;
        $reportDate = $labReport->report_date ?? $labReport->created_at;
        $refDoctor = $patient?->doctor?->doctor_name ?? $patient?->referring_doctor ?? '—';
        
        $totalDue = $patient ? 
            $patient->invoices()
                ->where('status', '!=', 'Paid')
                ->get()
                ->sum(fn($i) => $i->total_amount - $i->paid_amount) : 0;
    @endphp

    <!-- ═══════════ HEADER ═══════════ -->
    <table class="header-bar" style="width:100%">
        <tr>
            <td style="width:40%;vertical-align:middle">
                <h1 class="lab-name">Lahore Lab</h1>
            </td>
            <td style="width:20%;text-align:center;vertical-align:middle">
                <!-- Caduceus Icon -->
                <svg class="caduceus-icon" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="32" cy="12" r="8" fill="#cc0000" opacity="0.15"/>
                    <path d="M32 8 v48" stroke="#006064" stroke-width="2.5" fill="none"/>
                    <path d="M26 14 c-6 4 -8 10 -2 14 c6 4 6 8 0 12 c-6 4 -4 10 2 14" stroke="#006064" stroke-width="2" fill="none"/>
                    <path d="M38 14 c6 4 8 10 2 14 c-6 4 -6 8 0 12 c6 4 4 10 -2 14" stroke="#006064" stroke-width="2" fill="none"/>
                    <circle cx="24" cy="10" r="3" fill="#cc0000"/>
                    <circle cx="40" cy="10" r="3" fill="#cc0000"/>
                    <line x1="22" y1="56" x2="42" y2="56" stroke="#006064" stroke-width="2.5"/>
                </svg>
            </td>
            <td style="width:40%;text-align:right;vertical-align:middle">
                <div class="accreditation-box">
                    <div class="badge">ISO 15189</div>
                    <div style="margin-top:3px;font-size:7pt;color:#777">Quality Assured Laboratory</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- ═══════════ SUB-HEADER ═══════════ -->
    <div class="lab-subtitle">Laboratory Report</div>

    <!-- ═══════════ DUE AMOUNT CAUTION ═══════════ -->
    @if($totalDue > 0)
    <div style="background-color: #fee2e2; border: 2px solid #ef4444; color: #b91c1c; padding: 10px; margin: 10px 0; text-align: center; border-radius: 4px;">
        <h2 style="margin: 0; font-size: 14pt; font-weight: 800; text-transform: uppercase;">CAUTION: PAYMENT PENDING</h2>
        <p style="margin: 5px 0 0 0; font-size: 10pt; font-weight: 700;">
            Total Outstanding Balance: ₨ {{ number_format($totalDue, 2) }}
        </p>
    </div>
    @endif

    <!-- ═══════════ NEW HEADER INFORMATION GRID ═══════════ -->
    <table style="width:100%; border-collapse: collapse; margin-top: 15px;">
        <tr>
            <!-- Left Column -->
            <td style="width:50%; vertical-align: top; padding-right: 15px;">
                <table style="width:100%; border-collapse: collapse;">
                    <tr>
                        <td style="font-weight:700; width:130px; padding:2px 0; font-size:9pt;">Medical Record #</td>
                        <td style="padding:2px 0; font-size:9pt;">: &nbsp;<span style="font-weight:600;">{{ $patient?->mr_number ?? '—' }} ({{ $labReport->report_number }})</span></td>
                    </tr>
                    <tr>
                        <td style="font-weight:700; padding:2px 0; font-size:9pt;">Patient Name</td>
                        <td style="padding:2px 0; font-size:9pt;">: &nbsp;<span style="font-weight:800; text-transform:uppercase; font-size:10pt;">{{ $patient?->name ?? '—' }}</span></td>
                    </tr>
                    <tr>
                        <td style="font-weight:700; padding:2px 0; font-size:9pt;">Specimen ID</td>
                        <td style="padding:2px 0; font-size:9pt;">: &nbsp;<span style="font-weight:600;">{{ $labReport->specimen_id ?? '—' }}</span></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding-top:10px;">
                            <div style="border:1.5px solid #444; border-radius:4px; min-height:60px; padding:8px; background:#fcfcfc;">
                                <div style="font-weight:800; font-size:8pt; text-transform:uppercase; color:#444; border-bottom:1px solid #ddd; margin-bottom:5px; padding-bottom:2px;">Clinical Information</div>
                                <div style="font-size:8.5pt; color:#222; font-style:italic; line-height:1.2;">
                                    {{ $labReport->clinical_info ?? 'No abnormal findings noted. Please correlate clinically.' }}
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>

            <!-- Right Column -->
            <td style="width:50%; vertical-align: top; padding-left: 15px; border-left: 1px solid #ccc;">
                <table style="width:100%; border-collapse: collapse;">
                    <tr>
                        <td style="font-weight:700; width:130px; padding:2px 0; font-size:9pt;">Age / Gender</td>
                        <td style="padding:2px 0; font-size:9pt;">: &nbsp;<span style="font-weight:600;">{{ $patient?->age ?? '—' }}Y / {{ $patient?->gender ?? '—' }}</span></td>
                    </tr>
                    <tr>
                        <td style="font-weight:700; padding:2px 0; font-size:9pt;">Location</td>
                        <td style="padding:2px 0; font-size:9pt;">: &nbsp;<span style="font-weight:600;">{{ strtoupper($labReport->location ?? 'LAHORE') }}</span></td>
                    </tr>
                    <tr>
                        <td style="font-weight:700; padding:2px 0; font-size:9pt;">Requesting Physician</td>
                        <td style="padding:2px 0; font-size:9pt;">: &nbsp;<span style="font-weight:600;">{{ strtoupper($refDoctor) }}</span></td>
                    </tr>
                    <tr>
                        <td style="font-weight:700; padding:2px 0; font-size:9pt;">Account #</td>
                        <td style="padding:2px 0; font-size:9pt;">: &nbsp;<span style="font-weight:600;">{{ $labReport->account_number ?? '—' }}</span></td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding-top:5px;">
                            <table style="width:100%; border-collapse: collapse; margin-top:5px; border-top:1px solid #eee; padding-top:5px;">
                                <tr>
                                    <td style="font-weight:700; font-size:8pt; width:100px;">Requested On</td>
                                    <td style="font-size:8pt;">: {{ $labReport->requested_on?->format('d-M-Y h:i A') ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:700; font-size:8pt;">Collected On</td>
                                    <td style="font-size:8pt;">: {{ $labReport->collected_on?->format('d-M-Y h:i A') ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:700; font-size:8pt;">Reported On</td>
                                    <td style="font-size:8pt;">: {{ $labReport->reported_on?->format('d-M-Y h:i A') ?? '—' }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- ═══════════ REPORT CATEGORY TITLE ═══════════ -->
    @php
        // Get the category name from the first test
        $firstResult = $labReport->results?->first();
        $categoryName = $firstResult?->test?->category?->name ?? 'LABORATORY';
    @endphp
    <div class="report-title">{{ strtoupper($categoryName) }}</div>

    <!-- ═══════════ RESULTS TABLE HEADER ═══════════ -->
    <table class="results-table">
        <thead>
            <tr>
                <th class="col-test" style="text-align:left">Test</th>
                <th class="col-result">Result</th>
                <th class="col-flag"></th>
                <th class="col-unit" style="text-align:left">Unit</th>
                <th class="col-ref" style="text-align:left">Biological Reference</th>
                <th class="col-method" style="text-align:left">Methodology</th>
            </tr>
        </thead>
    </table>

    <!-- ═══════════ TEST RESULTS BY GROUP ═══════════ -->
    @foreach($groupedResults as $testId => $results)
        @php
            $test = $results->first()->test;
        @endphp

        <div class="section-hdr">
            {{ $test->name }} @if($test->short_name)({{ $test->short_name }})@endif
        </div>
        <div class="sample-type">Sample Type : EDTA WHOLE BLOOD</div>

        <table class="results-table">
            <tbody>
                @foreach($results as $result)
                    @php
                        $val = floatval($result->result_value);
                        $min = floatval($result->normal_range_min);
                        $max = floatval($result->normal_range_max);

                        $isNumeric = is_numeric($result->result_value);
                        $hasRange = !is_null($result->normal_range_min) && !is_null($result->normal_range_max);

                        $flag = '';
                        $valClass = '';

                        if ($isNumeric && $hasRange) {
                            if ($val < $min) {
                                $flag = 'L';
                                $valClass = 'val-low';
                            } elseif ($val > $max) {
                                $flag = 'H';
                                $valClass = 'val-high';
                            }
                        }

                        $rangeDisplay = $hasRange
                            ? number_format($min, 1) . ' - ' . number_format($max, 1)
                            : ($result->normal_range ?? '—');
                    @endphp
                    <tr>
                        <td class="col-test">
                            * {{ $result->test_component_name }}
                        </td>
                        <td class="col-result {{ $valClass }}">
                            {{ $result->result_value ?? '—' }}
                        </td>
                        <td class="col-flag">
                            @if($flag === 'H')
                                <span class="flag-high">H</span>
                            @elseif($flag === 'L')
                                <span class="flag-low">L</span>
                            @endif
                        </td>
                        <td class="col-unit">{{ $result->unit ?? '' }}</td>
                        <td class="col-ref">{{ $rangeDisplay }}</td>
                        <td class="col-method">{{ $result->methodology ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <!-- ═══════════ FOOTER ═══════════ -->
    <div class="footer-note">
        * &nbsp;Tests marked with (*) are accredited by ISO 15189 certification
    </div>

    <table class="footer-table">
        <tr>
            <td style="width:45%;text-align:center">
                <div class="sig-block">
                    <div class="sig-title">Verified by</div>
                    <div class="sig-line"></div>
                    <div class="sig-name">{{ $labReport->creator?->name ?? 'LAB TECHNICIAN' }}</div>
                    <div class="sig-role">Lab Technician</div>
                    <div class="sig-license">License No: —</div>
                </div>
            </td>
            <td style="width:10%"></td>
            <td style="width:45%;text-align:center">
                <div class="sig-block">
                    <div class="sig-title">Authorized by</div>
                    <div class="sig-line"></div>
                    <div class="sig-name">{{ $refDoctor }}</div>
                    <div class="sig-role">Pathologist</div>
                    <div class="sig-license">License No: —</div>
                    @if($labReport->qr_code_path)
                        <div style="margin-top:5px">
                            <div class="stamp-box">
                                Lahore Lab
                            </div>
                        </div>
                    @else
                        <div style="margin-top:5px">
                            <div class="stamp-box">
                                Lahore Lab
                            </div>
                        </div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- ═══════════ QR CODE ═══════════ -->
    @if($labReport->qr_code_path && \Illuminate\Support\Facades\File::exists(public_path('storage/qrcodes/' . $labReport->qr_code_path)))
    <div style="text-align:center;margin-top:10px">
        <div style="display:inline-block;border:1px solid #ccc;border-radius:6px;padding:8px;text-align:center">
            <div style="font-size:7pt;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:5px">Report Verification</div>
            <div style="width:80px;height:80px;margin:0 auto;overflow:hidden">
                {!! file_get_contents(public_path('storage/qrcodes/' . $labReport->qr_code_path)) !!}
            </div>
            <div style="font-size:6.5pt;color:#64748b;margin-top:4px">Scan to verify</div>
        </div>
    </div>
    @endif

    <!-- ═══════════ END NOTE ═══════════ -->
    <div style="text-align:center;font-size:7.5pt;color:#999;margin-top:10px;padding-top:8px;border-top:1px dotted #ccc">
        This report is the property of Lahore Lab. Unauthorized reproduction is prohibited.<br>
        For queries, contact: +92-42-XXXXXXXX | info@lahorelab.com
    </div>

@if(isset($forPrint) && $forPrint)
<script>
    window.onload = function() {
        window.print();
    }
</script>
@endif

</body>
</html>
