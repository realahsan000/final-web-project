<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab Report - {{ $labReport->report_number }}</title>
    <style>
        /* ── Base Reset ─────────────────────────────────── */
        * { margin: 0; padding: 0; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10pt;
            color: #1a1a1a;
            padding: 25px;
        }

        /* ── Header ─────────────────────────────────────── */
        .header-table {
            width: 100%;
            border-bottom: 3px solid #2d5bd1;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header-left {
            width: 60%;
            vertical-align: top;
        }
        .header-right {
            width: 40%;
            text-align: right;
            vertical-align: top;
        }
        .lab-name {
            font-size: 22pt;
            font-weight: bold;
            color: #1a2740;
            margin: 0 0 4px 0;
            letter-spacing: -0.5px;
        }
        .lab-tagline {
            font-size: 8pt;
            color: #5a6a82;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }
        .lab-contact {
            font-size: 9pt;
            color: #4a5568;
            line-height: 1.7;
        }
        .report-badge {
            display: inline-block;
            background-color: #2d5bd1;
            color: #ffffff;
            padding: 8px 20px;
            font-weight: bold;
            font-size: 11pt;
            border-radius: 6px;
            letter-spacing: 1px;
        }
        .print-date {
            margin-top: 10px;
            font-size: 9pt;
            color: #64748b;
        }

        /* ── Section Title ──────────────────────────────── */
        .section-title {
            background-color: #2d5bd1;
            color: #ffffff;
            padding: 6px 12px;
            font-size: 9pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0;
        }

        /* ── Patient Info ───────────────────────────────── */
        .patient-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border: 1px solid #cbd5e1;
        }
        .patient-table td {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            font-size: 9.5pt;
            vertical-align: top;
        }
        .patient-table .p-label {
            width: 30%;
            font-weight: bold;
            color: #374151;
            background-color: #f8fafc;
            font-size: 8.5pt;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .patient-table .p-value {
            width: 70%;
            color: #0f172a;
            font-weight: 600;
        }

        /* ── Test Group Header ──────────────────────────── */
        .test-group-header {
            background-color: #eef2ff;
            color: #1e3a5f;
            padding: 7px 12px;
            font-weight: bold;
            font-size: 10.5pt;
            border: 1px solid #c7d2fe;
            border-bottom: 2px solid #6366f1;
            margin-top: 18px;
        }

        /* ── Results Table ──────────────────────────────── */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .results-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 7px 8px;
            border-top: 1px solid #cbd5e1;
            border-bottom: 2px solid #94a3b8;
        }
        .results-table td {
            padding: 7px 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 9.5pt;
        }
        .results-table tr:last-child td {
            border-bottom: 1px solid #cbd5e1;
        }

        /* Column widths & alignment */
        .col-desc { width: 35%; text-align: left; }
        .col-result { width: 15%; text-align: right; font-weight: bold; }
        .col-flag { width: 5%; text-align: center; }
        .col-unit { width: 15%; text-align: center; }
        .col-range { width: 30%; text-align: right; }

        /* Result flags */
        .flag-high { color: #dc2626; font-weight: bold; }
        .flag-low  { color: #2563eb; font-weight: bold; }
        .val-high  { color: #dc2626; }
        .val-low   { color: #2563eb; }

        /* ── Separator ──────────────────────────────────── */
        .section-sep {
            border: none;
            border-top: 2px solid #2d5bd1;
            margin: 25px 0 15px 0;
        }

        /* ── Footer ─────────────────────────────────────── */
        .footer-table {
            width: 100%;
            margin-top: 30px;
            border-top: 2px solid #2d5bd1;
            padding-top: 15px;
        }
        .auth-section {
            vertical-align: bottom;
            text-align: right;
        }
        .signature-line {
            width: 160px;
            border-bottom: 1px solid #1a1a1a;
            margin-bottom: 4px;
            display: inline-block;
        }
        .auth-name {
            font-size: 10pt;
            font-weight: bold;
            color: #1a2740;
        }
        .auth-role {
            font-size: 8pt;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── QR Verification Box ────────────────────────── */
        .qr-box {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px;
            text-align: center;
            width: 140px;
        }
        .qr-box-title {
            font-size: 7pt;
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .qr-image {
            width: 90px;
            height: 90px;
            margin: 0 auto;
            overflow: hidden;
        }
        .qr-label {
            font-size: 6.5pt;
            color: #64748b;
            margin-top: 5px;
            line-height: 1.4;
        }

        /* ── End Note ───────────────────────────────────── */
        .end-note {
            text-align: center;
            font-size: 7.5pt;
            color: #94a3b8;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dotted #cbd5e1;
        }

        /* ── Print-specific ─────────────────────────────── */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            @page { margin: 15mm; }
        }
    </style>
</head>
<body>

    <!-- ═══════════ HEADER ═══════════ -->
    <table class="header-table">
        <tr>
            <td class="header-left">
                <h1 class="lab-name">Apex Diagnostic Laboratory</h1>
                <div class="lab-tagline">Precision · Care · Excellence</div>
                <div class="lab-contact">
                    123 Health Avenue, Medical District<br>
                    Phone: +1 800-555-0199<br>
                    Email: results@apexlab.com
                </div>
            </td>
            <td class="header-right">
                <div class="report-badge">LABORATORY REPORT</div>
                <div class="print-date">
                    <strong>Printed On:</strong> {{ now()->format('d M Y, h:i A') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- ═══════════ PATIENT INFORMATION ═══════════ -->
    <div class="section-title">Patient Information</div>
    <table class="patient-table">
        <tr>
            <td class="p-label">Patient Name</td>
            <td class="p-value">{{ $labReport->patient?->name ?? '—' }}</td>
        </tr>
        <tr>
            <td class="p-label">Age / Gender</td>
            <td class="p-value">{{ $labReport->patient?->age ?? '—' }} Y / {{ $labReport->patient?->gender ?? '—' }}</td>
        </tr>
        <tr>
            <td class="p-label">MR Number</td>
            <td class="p-value">{{ $labReport->patient?->mr_number ?? '—' }}</td>
        </tr>
        <tr>
            <td class="p-label">Sample ID / Report No</td>
            <td class="p-value">{{ $labReport->report_number }}</td>
        </tr>
        <tr>
            <td class="p-label">Referring Doctor</td>
            <td class="p-value">{{ $labReport->patient?->referring_doctor ?? 'Self' }}</td>
        </tr>
        <tr>
            <td class="p-label">Report Date</td>
            <td class="p-value">{{ $labReport->report_date?->format('d M Y') }}</td>
        </tr>
    </table>

    <!-- ═══════════ TEST RESULTS ═══════════ -->
    <div class="section-title">Test Results</div>

    @php
        $groupedResults = $labReport->results?->groupBy('test_id');
    @endphp

    @foreach($groupedResults as $testId => $results)
        @php
            $test = $results->first()->test;
        @endphp

        <div class="test-group-header">
            {{ $test->name }} @if($test->short_name)({{ $test->short_name }})@endif
        </div>

        <table class="results-table">
            <thead>
                <tr>
                    <th class="col-desc">Test Description</th>
                    <th class="col-result" style="text-align: right;">Result</th>
                    <th class="col-flag">Flag</th>
                    <th class="col-unit">Unit</th>
                    <th class="col-range" style="text-align: right;">Reference Range</th>
                </tr>
            </thead>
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
                    @endphp
                    <tr>
                        <td class="col-desc">{{ $result->test_component_name }}</td>
                        <td class="col-result {{ $valClass }}" style="text-align: right;">
                            {{ $result->result_value }}
                        </td>
                        <td class="col-flag">
                            @if($flag === 'H')
                                <span class="flag-high">H ↑</span>
                            @elseif($flag === 'L')
                                <span class="flag-low">L ↓</span>
                            @endif
                        </td>
                        <td class="col-unit">{{ $result->unit }}</td>
                        <td class="col-range" style="text-align: right;">
                            @if($hasRange)
                                {{ $result->normal_range_min }} – {{ $result->normal_range_max }}
                            @else
                                {{ $result->normal_range ?? '—' }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <!-- ═══════════ FOOTER ═══════════ -->
    <hr class="section-sep">

    <table class="footer-table" style="border-top: none; margin-top: 0; padding-top: 0;">
        <tr>
            <!-- Authorization Section (left) -->
            <td style="width: 40%; vertical-align: bottom;">
                <div class="signature-line"></div>
                <div class="auth-name">Dr. Laboratory Director</div>
                <div class="auth-role">Authorized Pathologist</div>
                <div style="margin-top: 10px;">
                    <div style="border: 1px solid #94a3b8; border-radius: 4px; padding: 4px 10px; display: inline-block; font-size: 7pt; color: #475569; text-transform: uppercase; letter-spacing: 1px;">
                        Lab Stamp
                    </div>
                </div>
            </td>

            <!-- Center: End note -->
            <td style="width: 30%; text-align: center; vertical-align: bottom;">
                <div style="font-size: 8pt; color: #475569; font-weight: bold; margin-bottom: 4px;">
                    *** End of Report ***
                </div>
                <div style="font-size: 7pt; color: #94a3b8; line-height: 1.5;">
                    Generated electronically.<br>
                    Signature not required.
                </div>
            </td>

            <!-- QR Verification (right) -->
            <td style="width: 30%; text-align: right; vertical-align: bottom;">
                @if($labReport->qr_code_path)
                    <div class="qr-box" style="display: inline-block;">
                        <div class="qr-box-title">Report Verification</div>
                        <div class="qr-image">
                            {!! file_get_contents(public_path('storage/qrcodes/' . $labReport->qr_code_path)) !!}
                        </div>
                        <div class="qr-label">
                            Scan to verify authenticity<br>
                            <span style="font-size: 5.5pt; color: #94a3b8;">{{ url('/verify-report/' . $labReport->verification_token) }}</span>
                        </div>
                    </div>
                @else
                    <div class="qr-box" style="display: inline-block;">
                        <div class="qr-box-title">Report Verification</div>
                        <div style="width: 90px; height: 90px; border: 1px dashed #94a3b8; margin: 0 auto; line-height: 90px; color: #94a3b8; font-size: 8pt;">QR Code</div>
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <!-- End Note -->
    <div class="end-note">
        This report is the property of Apex Diagnostic Laboratory. Unauthorized reproduction is prohibited.<br>
        For queries, contact: +1 800-555-0199 | results@apexlab.com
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
