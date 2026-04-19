@if(!isset($is_include))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab Report - {{ $labReport->report_number }}</title>
@endif
    <style>
        /* ── Base Reset ─────────────────────────────────── */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', 'Helvetica', 'Arial', sans-serif;
            font-size: 10pt;
            color: #1a1a1a;
            line-height: 1.35;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* ── Page Wrapper ──────────────────────────────── */
        .page-wrapper {
            width: 100%;
            padding: 0;
            padding-bottom: 40px;
        }

        /* ── Report Title Banner ───────────────────────── */
        .report-main-title {
            text-align: center;
            font-size: 16pt;
            font-weight: 700;
            color: #1a1a1a;
            padding: 8px 0 6px 0;
            letter-spacing: 1px;
        }

        /* ── Patient Info Box ─────────────────── */
        .patient-info-box {
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            padding: 6px 0 8px 0;
            margin-bottom: 2px;
        }
        .patient-info-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .patient-info-grid td {
            padding: 1.5px 4px;
            font-size: 8.5pt;
            vertical-align: top;
            line-height: 1.4;
        }
        .pi-label {
            font-weight: 700;
            color: #333;
            white-space: nowrap;
            width: 1%;
        }
        .pi-value {
            font-weight: 600;
            color: #000;
            white-space: nowrap;
        }
        .pi-value-name {
            font-weight: 800;
            color: #000;
            text-transform: uppercase;
            font-size: 9pt;
            white-space: nowrap;
        }
        .pi-colon {
            width: 10px;
            padding: 0 2px;
            font-weight: 700;
            text-align: center;
        }
        .pi-date-label {
            font-weight: 700;
            color: #333;
            white-space: nowrap;
            text-align: right;
            padding-right: 4px;
            width: 1%;
        }
        .pi-date-value {
            font-weight: 600;
            color: #000;
            white-space: nowrap;
        }



        /* ── Due Amount Caution ─────────────────────────── */
        .due-caution {
            background-color: #fee2e2;
            border: 2px solid #ef4444;
            color: #b91c1c;
            padding: 8px;
            margin: 8px 0;
            text-align: center;
            border-radius: 3px;
        }
        .due-caution h2 {
            margin: 0;
            font-size: 13pt;
            font-weight: 800;
            text-transform: uppercase;
        }
        .due-caution p {
            margin: 4px 0 0 0;
            font-size: 10pt;
            font-weight: 700;
        }

        /* ── Category Title ───────────────────────────── */
        .report-title {
            text-align: center;
            font-size: 14pt;
            font-weight: 800;
            color: #0369a1;
            background-color: #e0f2fe;
            padding: 10px 0 6px 0;
            margin-bottom: 2px;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: 1px solid #bae6fd;
        }

        /* ── Section Headers ───────────────────────────── */
        .section-hdr {
            font-weight: 800;
            font-size: 10pt;
            color: #1a1a1a;
            padding: 5px 4px 2px 4px;
            border-bottom: 1px solid #bbb;
            margin-top: 4px;
        }
        .sample-type {
            font-size: 8.5pt;
            color: #444;
            padding: 1px 4px 3px 4px;
            font-weight: 600;
        }

        /* ── Results Table ──────────────────────────────── */
        .results-table {
            width: 100%;
            border-collapse: collapse;
        }
        .results-table th {
            background-color: #0284c7;
            color: #ffffff;
            font-size: 8pt;
            font-weight: 700;
            text-transform: capitalize;
            padding: 4px 4px;
            border-bottom: 2px solid #0369a1;
            border-top: none;
        }
        .results-table td {
            padding: 3px 4px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 8.5pt;
            vertical-align: top;
        }
        .results-table tr:last-child td {
            border-bottom: 1px solid #999;
        }

        /* Column widths & alignment */
        .col-test   { width: 35%; text-align: left; }
        .col-result { width: 15%; text-align: center; font-weight: 700; }
        .col-flag   { width: 5%;  text-align: center; }
        .col-unit   { width: 15%; text-align: left; }
        .col-ref    { width: 30%; text-align: center; }

        /* Result flags */
        .flag-high { color: #cc0000; font-weight: 800; }
        .flag-low  { color: #0033cc; font-weight: 800; }
        .val-high  { color: #cc0000; font-weight: 800; }
        .val-low   { color: #0033cc; font-weight: 800; }

        /* ── Footer Section (fixed to page bottom for PDF) ──────── */
        .report-footer-fixed {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 0 10mm;
        }
        /* In preview mode (embedded in app layout), footer flows inline */
        .report-footer-inline {
            margin-top: auto;
            padding: 0;
        }
        .report-footer-heading {
            font-size: 7pt;
            font-weight: 700;
            color: #1a1a1a;
            text-align: center;
            margin-bottom: 3px;
            letter-spacing: 0.2px;
        }
        .report-footer-double-rule {
            border: none;
            border-top: 1.5px solid #222;
            margin: 0;
            padding: 0;
        }
        .report-footer-double-rule-2 {
            border: none;
            border-top: 0.6px solid #222;
            margin: 2px 0 0 0;
            padding: 0;
        }
        .report-footer-disclaimer {
            font-size: 6pt;
            color: #333;
            text-align: center;
            line-height: 1.4;
            font-weight: 700;
            letter-spacing: 0.1px;
            padding: 4px 10px 2px 10px;
        }

        /* ── Results Border Box ────────────────────────── */
        .results-border-box {
            border: 2px solid #333;
            padding: 0 2px 10px 2px;
            margin-top: 2px;
        }



        /* ── Graphical Single Test Template ────────────── */
        .g-container {
            width: 100%;
            border: 2px solid #333;
            margin-top: 10px;
            padding: 0;
        }
        .g-header {
            text-align: center;
            font-size: 16pt;
            font-weight: 900;
            color: #000;
            padding: 10px 0;
            border-bottom: 2px solid #333;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        .g-body {
            padding: 20px 0;
            min-height: 250px;
        }
        .g-test-name {
            font-size: 18pt;
            font-weight: 900;
            color: #000;
            padding-left: 15px;
        }
        .g-chart-box {
            position: relative;
            height: 160px;
            width: 250px;
            margin: 0 auto;
        }
        .g-result-big {
            font-size: 38pt;
            font-weight: 700;
            line-height: 1;
            font-family: Arial, sans-serif;
            margin-bottom: -5px;
        }
        .g-status-big {
            font-size: 18pt;
            font-weight: 800;
            margin-top: 5px;
        }
        .g-unit-big {
            font-size: 10pt;
            font-weight: 700;
        }

        /* Qualitative Styles */
        .g-qual-box {
            width: 80%;
            margin: 0 auto;
            border: 4px solid #333;
            padding: 30px;
            text-align: center;
            border-radius: 15px;
        }
        .g-qual-val {
            font-size: 38pt;
            font-weight: 900;
            text-transform: uppercase;
        }

        .g-legend-wrap {
            margin-top: 14px;
            padding-right: 12px;
            text-align: right;
            font-family: 'Tahoma', 'Arial', sans-serif;
        }
        .g-legend-item {
            font-size: 7.5pt;
            letter-spacing: 0.1px;
            white-space: nowrap;
        }
        .g-legend-marker {
            font-size: 10pt;
            vertical-align: middle;
            margin-right: 4px;
        }
        .g-legend-label {
            font-weight: 800;
            color: #1a1a1a;
        }
        .g-legend-value {
            font-weight: 600;
            color: #555;
            font-size: 6.5pt;
        }

        /* ── Print-specific ─────────────────────────────── */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            @page {
                margin: 10mm 10mm;
                size: A4;
            }
            body { padding: 0; }
        }
    </style>
@if(!isset($is_include))
</head>
<body>
@endif

    @php
        $patient = $labReport->patient;
        $visit = $labReport->visit;
        

        // 1) First filter out empty results
        $validResults = [];
        if ($labReport->results) {
            foreach ($labReport->results->sortBy('sort_order') as $r) {
                if (trim($r->result_value ?? '') !== '') {
                    $validResults[] = $r;
                }
            }
        }
        
        // 2) Group by Department -> Test
        $resultsByDepartment = [];
        foreach ($validResults as $r) {
            $deptName = trim($r->test->report_heading) ?: ($r->test->category?->name ?? 'LABORATORY');
            $tId = $r->test_id;
            
            if (!isset($resultsByDepartment[$deptName])) {
                $resultsByDepartment[$deptName] = [];
            }
            if (!isset($resultsByDepartment[$deptName][$tId])) {
                $resultsByDepartment[$deptName][$tId] = [];
            }
            $resultsByDepartment[$deptName][$tId][] = $r;
        }
        
        // Convert inner arrays to collections to maintain compatibility
        foreach ($resultsByDepartment as $dept => $tests) {
            foreach ($tests as $tId => $resArray) {
                $resultsByDepartment[$dept][$tId] = collect($resArray);
            }
        }
        $regDate = $labReport->requested_on ?? $labReport->created_at;
        $collDate = $labReport->collected_on ?? $labReport->created_at;
        $reportDate = $labReport->reported_on ?? $labReport->created_at;
        $reqPhysicianRaw = $patient?->doctor?->doctor_name;
        $reqPhysician = !empty(trim($reqPhysicianRaw ?? '')) ? $reqPhysicianRaw : 'SELF';

        $referredByRaw = $patient?->referring_doctor;
        $referredBy = !empty(trim($referredByRaw ?? '')) ? $referredByRaw : 'SELF';

        $totalDue = $patient ?
            $patient->invoices()
                ->where('status', '!=', 'Paid')
                ->get()
                ->sum(fn($i) => $i->total_amount - $i->paid_amount) : 0;

        // ── Single Test Graphical Format Detection ──
        $isSingleTestMode = (count($validResults) === 1);
        $gTest = null;
        $gCat = '';
        $gType = 'numerical'; // default

        if ($isSingleTestMode) {
            $gTest = $validResults[0];
            $tn = strtoupper($gTest->test->name);
            
            $hemo = ['ESR', 'HB', 'PLATELETS', 'PLATELET COUNT', 'HEMOGLOBIN'];
            $biochem = ['SUGAR RANDOM', 'SUGAR FASTING', 'UREA', 'CREATININE', 'ALKALINE', 'SGPT', 'SGOT', 'BILIRUBIN', 'URIC ACID', 'ALT', 'AST', 'ALBUMIN'];
            $sero = ['ANTI HCV', 'HBSAG', 'HIV', 'VDRL', 'TYPHIDOT', 'MP ICT', 'CRP', 'RA FACTOR', 'RA', 'ASO', 'PREGNANCY', 'WIDAL'];

            if (in_array($tn, $hemo) || str_contains($tn, 'PLATELET')) {
                $gCat = 'HEMATOLOGY';
            } elseif (in_array($tn, $biochem)) {
                $gCat = 'BIOCHEMISTRY';
            } elseif (in_array($tn, $sero)) {
                $gCat = 'SEROLOGY';
                $gType = 'qualitative';
            } else {
                // Allow fallback if it feels like it might be one of them (fuzzy match)
                if (str_contains($tn, 'SUGAR') || str_contains($tn, 'GLUCOSE')) {
                    $gCat = 'BIOCHEMISTRY';
                } elseif (str_contains($tn, 'HCV') || str_contains($tn, 'HBS')) {
                    $gCat = 'SEROLOGY';
                    $gType = 'qualitative';
                } else {
                    $isSingleTestMode = false;
                }
            }
        }
    @endphp

    <div class="page-wrapper" style="max-width: 190mm; margin: 0 auto;">

        <table class="report-wrapper-table" style="width: 100%; border: none; border-collapse: collapse;">
            <thead style="display: table-header-group;">
                <tr>
                    <td style="border: none; padding: 0;">

        @if(!isset($withoutHeading) || !$withoutHeading)
        <!-- ═══════════ HEADER LOGO ═══════════ -->
        @php
            // Centralized logo path — to change the logo, simply replace public/images/logo.png
            // Works with PNG, SVG, JPG, etc. — just keep the same filename or update this one line.
            $logoFile = 'images/logo.png';
            // Use asset() URL for browser rendering (preview & print), public_path() for DomPDF
            $logoSrc = (isset($forPrint) && $forPrint) || (isset($is_include) && $is_include) ? asset($logoFile) : public_path($logoFile);
        @endphp
        <div class="report-header" style="text-align: left; margin-bottom: 5px; padding-top: 10px;">
            <img src="{{ $logoSrc }}" style="max-height: 130px; width: auto;" alt="Allied Lab">
        </div>

        <!-- ═══════════ LABORATORY REPORT TITLE ═══════════ -->
        <div class="report-main-title">Laboratory Report</div>
        @else
        <!-- Space for pre-printed letterhead -->
        <div style="height: 125px;"></div>
        @endif

        <!-- ═══════════ DUE AMOUNT CAUTION ═══════════ -->


        <!-- ═══════════ PATIENT INFORMATION BOX ═══════════ -->
        <div class="patient-info-box">
            <table class="patient-info-grid">
                <tr>
                    {{-- ── LEFT COLUMN ── --}}
                    <td style="width:26%; vertical-align:top; padding:0;">
                        <table style="width:100%; border-collapse:collapse;">
                            <tr>
                                <td class="pi-label">Sample No</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value">{{ $labReport->specimen_id ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">MR No</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value">{{ $patient?->mr_number ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">Visit No</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value">{{ $labReport->report_number ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">NIC</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value">{{ $patient?->cnic ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">Blood Group</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value" style="text-transform:uppercase;">{{ !empty($patient?->blood_group) ? $patient->blood_group : 'Unknown' }}</td>
                            </tr>
                            @if($labReport->visit_number)
                            <tr>
                                <td class="pi-label">Visit Count</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value">#{{ $labReport->visit_number }}</td>
                            </tr>
                            @endif
                        </table>
                    </td>

                    {{-- ── MIDDLE COLUMN ── --}}
                    <td style="width:42%; vertical-align:top; padding:0;">
                        <table style="width:100%; border-collapse:collapse;">
                            <tr>
                                <td class="pi-label">Name</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value-name">{{ $patient?->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">DOB & Age</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value">{{ $patient?->age ?? '—' }}Y</td>
                            </tr>
                            <tr>
                                <td class="pi-label">Gender</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value">{{ $patient?->gender ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">Requesting Physician</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value">{{ strtoupper($reqPhysician) }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">Referred By</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-value">{{ strtoupper($referredBy) }}</td>
                            </tr>
                        </table>
                    </td>

                    {{-- ── RIGHT COLUMN (DATES) ── --}}
                    <td style="width:32%; vertical-align:top; padding:0;">
                        <table style="width:100%; border-collapse:collapse;">
                            <tr>
                                <td class="pi-label">Registered Date</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-date-value">{{ $regDate?->format('d-m-Y h:i A') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">Collection Date</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-date-value">{{ $collDate?->format('d-m-Y h:i A') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">Receiving Time</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-date-value">{{ $collDate?->format('d-m-Y h:i A') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label">Reporting Time</td>
                                <td class="pi-colon">:</td>
                                <td class="pi-date-value">{{ $reportDate?->format('d-m-Y h:i A') ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="pi-label"></td>
                                <td class="pi-colon"></td>
                                <td></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

                    </td>
                </tr>
            </thead>
            <tbody style="display: table-row-group;">
                <tr>
                    <td style="border: none; padding: 0; vertical-align: top;">

        <!-- ═══════════ TEST RESULTS ═══════════ -->
        @if($isSingleTestMode)
            <div class="g-container">
                <div class="g-header">{{ $gCat }}</div>
                <div class="g-body">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <!-- Left: Test Name -->
                            <td style="width: 22%; vertical-align: top; padding-top: 10px;">
                                <div class="g-test-name">{{ $gTest->test->name }}</div>
                            </td>
                            
                            <!-- Center: Chart or Indicator -->
                            <td style="width: 53%; vertical-align: middle; text-align: left;">
                                @if($gType === 'numerical')
                                    @php
                                        $val = floatval($gTest->result_value);
                                        $min = floatval($gTest->normal_range_min);
                                        $max = floatval($gTest->normal_range_max) ?: ($min * 2 ?: 10);
                                        
                                        $isHigh = $val > $max;
                                        $isLow = ($min > 0 && $val < $min);
                                        $resColor = ($isHigh || $isLow) ? '#cc0000' : '#0000cc';
                                        $statText = $isHigh ? 'High' : ($isLow ? 'Low' : 'Normal');
                                        
                                        // Tick logic
                                        $center = $val;
                                        $tickStep = ($max - $min) / 4;
                                        if ($tickStep == 0) $tickStep = 1;
                                        
                                        $ticks = [];
                                        for($i = 3; $i >= -3; $i--) {
                                            $ticks[] = $center + ($i * $tickStep * 0.5);
                                        }
                                    @endphp
                                    <div class="g-chart-box" style="margin-left: 30px;">
                                        <table style="border-collapse: collapse; width: 100%;">
                                            @for($r = 0; $r < 6; $r++)
                                            <tr>
                                                <td style="width: 35px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 22px;">
                                                    <div style="position: absolute; top: -6px; right: 6px;">{{ number_format($ticks[$r], 1) }}</div>
                                                </td>
                                                <td style="border-top: 1px solid #ccc; border-left: 1px solid #ccc; border-right: 1px solid #ccc; {{ $r == 5 ? 'border-bottom: 1px solid #ccc;' : '' }}"></td>
                                            </tr>
                                            @endfor
                                            <tr>
                                                 <td style="width: 35px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 1px;">
                                                    <div style="position: absolute; top: -6px; right: 6px;">{{ number_format($ticks[6], 1) }}</div>
                                                </td>
                                                <td></td>
                                            </tr>
                                        </table>
                                        
                                        <!-- Marker at center -->
                                        <div style="position: absolute; left: 54%; top: 57px; background-color: {{ $resColor }}; color: #fff; padding: 1px 6px; font-size: 9.5pt; font-weight: bold; transform: translateX(-50%); border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                            {{ $gTest->result_value }}
                                        </div>

                                        @php
                                            $nRange = $gTest->normal_range ?: ($min > 0 ? $min.' - '.$max : 'Up to '.$max);
                                            $abLabel = 'Abnormal';
                                            if ($max > 0 && $min > 0) $abLabel = 'Above '.$max.' / Below '.$min;
                                            elseif ($max > 0) $abLabel = 'Above '.$max;
                                            elseif ($min > 0) $abLabel = 'Below '.$min;
                                        @endphp
                                        <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 5px;">
                                            <table style="width: 100%; border-collapse: collapse;">
                                                <tr>
                                                    <td style="width: 48%; text-align: right; vertical-align: top; padding-right: 15px;">
                                                        <span class="g-legend-item">
                                                            <span class="g-legend-marker" style="color: #0000cc;">&#9632;</span>
                                                            <span class="g-legend-label">Normal</span>
                                                            <span class="g-legend-value">({{$nRange}})</span>
                                                        </span>
                                                    </td>
                                                    <td style="width: 4%; text-align: center; color: #ddd;">|</td>
                                                    <td style="width: 48%; text-align: left; vertical-align: top; padding-left: 15px;">
                                                        <span class="g-legend-item">
                                                            <span class="g-legend-marker" style="color: #cc0000;">&#9632;</span>
                                                            <span class="g-legend-label">Abnormal</span>
                                                            <span class="g-legend-value">({{$abLabel}})</span>
                                                        </span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                @else
                                    {{-- Qualitative (Serology) --}}
                                    @php
                                        $vRaw = strtoupper(trim($gTest->result_value));
                                        $isPos = (str_contains($vRaw, 'POS') || str_contains($vRaw, 'REACTIVE'));
                                        $rCol = $isPos ? '#cc0000' : '#0000cc';
                                        $statText = $isPos ? 'Positive' : 'Negative';
                                    @endphp
                                    <div class="g-qual-box" style="border-color: {{ $rCol }};">
                                        <div style="font-size: 12pt; font-weight: 700; color: #555; margin-bottom: 10px; text-transform: uppercase;">Result Information</div>
                                        <div class="g-qual-val" style="color: {{ $rCol }};">{{ $statText }}</div>
                                        <div style="margin-top: 15px; font-size: 9pt; color: #777;">Checked on {{ $reportDate?->format('d/m/Y') }}</div>
                                        <div style="margin-top: 20px; padding-top: 10px; border-top: 1px solid #eee; text-align: center; font-size: 8.5pt;">
                                            <span style="color: #0000cc; font-weight: bold;">&#9632; Negative (Normal)</span> &nbsp;&nbsp;&nbsp;&nbsp;
                                            <span style="color: #cc0000; font-weight: bold;">&#9632; Positive (Abnormal)</span>
                                        </div>
                                    </div>
                                @endif
                            </td>
                            
                            <!-- Right: Result Metrics -->
                            <td style="width: 25%; text-align: left; padding-left: 15px; vertical-align: middle;">
                                <div class="g-result-big" style="color: {{ $resColor ?? $rCol }};">
                                    {{ $gTest->result_value }}
                                </div>
                                <div class="g-unit-big" style="color: {{ $resColor ?? $rCol }};">
                                    {{ $gTest->unit }}
                                </div>
                                <div class="g-status-big" style="color: {{ $resColor ?? $rCol }};">
                                    {{ $statText }}
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        @else
            <!-- ═══════════ TEST RESULTS BY DEPARTMENT ═══════════ -->
            @foreach($resultsByDepartment as $departmentName => $testsInDept)
                <div class="results-border-box" style="page-break-inside: avoid; break-inside: avoid;">

                    <!-- ═══════════ REPORT DEPARTMENT TITLE ═══════════ -->
                    <div class="report-title">{{ strtoupper($departmentName) }}</div>

                    @php 
                        $hasPrintedStandardHeader = false; 
                        
                        // Check if all tests in this department have the same sample type
                        $departmentSampleTypes = collect($testsInDept)->map(function ($results) {
                            $test = $results->first()->test;
                            return $test->sample_required ?? 'EDTA WHOLE BLOOD';
                        })->unique();
                        
                        $uniformSample = $departmentSampleTypes->count() === 1;
                    @endphp

                    @if($uniformSample)
                        <div class="sample-type" style="text-align: center; background-color: #f0f9ff; color: #0c4a6e; border-bottom: 1px solid #bae6fd; padding: 4px 0; margin-bottom: 5px;">Sample Type : {!! $departmentSampleTypes->first() !!}</div>
                    @endif

                    @foreach($testsInDept as $testId => $results)
                        @php
                            $test = $results->first()->test;
                            $sampleReq = $test->sample_required ?? 'EDTA WHOLE BLOOD';
                            $isGraphical = $test->report_format === 'graphical_trend';
                        @endphp

                        @if($isGraphical)
                            @php
                                $result = $results->first();
                                $valStr = $result->result_value ?? '0';
                                $val = floatval($valStr);
                                
                                $isHigh = false;
                                $maxNormal = floatval($result->normal_range_max) ?: 10;
                                if ($val > $maxNormal) {
                                    $isHigh = true;
                                }
                                
                                $resultColor = $isHigh ? '#cc0000' : '#0000cc';
                                $statusText = $isHigh ? 'High' : 'Normal';
                                
                                $rawUnit = $result->unit ?? 'mm/1st H';
                                $unit = str_ireplace('hour', 'H', $rawUnit);

                                // Ticks
                                $center = intval($val);
                                if ($val == 0) $center = 10;
                                $ticks = [];
                                for($i = 3; $i >= -3; $i--) {
                                    $ticks[] = $center + ($i * 0.5);
                                }
                            @endphp

                            <div style="border-top: 1.5px solid #bbb; border-bottom: 1.5px solid #bbb; margin: 15px 0; padding: 15px 0;">
                                <table style="width: 100%; border-collapse: collapse;">
                                    <tr>
                                        <!-- Left: Test Name -->
                                        <td style="width: 25%; vertical-align: top;">
                                            <div style="font-size: 14pt; font-weight: 800; color: #1a1a1a; margin-top: 5px;">{{ $test->name }}</div>
                                        </td>
                                        
                                        <!-- Center: Graph Grid -->
                                        <td style="width: 50%; vertical-align: middle; text-align: left;">
                                            <div style="position: relative; width: 280px; margin-left: 30px;">
                                                <table style="border-collapse: collapse; width: 100%;">
                                                    @for($r = 0; $r < 6; $r++)
                                                    <tr>
                                                        <td style="width: 35px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 22px;">
                                                            <div style="position: absolute; top: -6px; right: 6px;">{{ number_format($ticks[$r], 1) }}</div>
                                                        </td>
                                                        <td style="border-top: 1px solid #ccc; border-left: 1px solid #ccc; border-right: 1px solid #ccc; {{ $r == 5 ? 'border-bottom: 1px solid #ccc;' : '' }}"></td>
                                                    </tr>
                                                    @endfor
                                                    <tr>
                                                         <td style="width: 35px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 1px;">
                                                            <div style="position: absolute; top: -6px; right: 6px;">{{ number_format($ticks[6], 1) }}</div>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </table>
                                                
                                                <!-- Marker exactly at center line (row 3 top border) -->
                                                <div style="position: absolute; left: 54%; top: 57px; background-color: {{ $resultColor }}; color: #fff; padding: 1px 6px; font-size: 10pt; font-family: Tahoma, sans-serif; font-weight: bold; transform: translateX(-50%);">
                                                    {{ floatval($val) }}
                                                </div>

                                                <div style="margin-top: 5px; font-size: 7.5pt; font-family: Tahoma, sans-serif; font-weight: 600; color: #1a1a1a; line-height: 1.2; text-align: center;">
                                                    ({{ $labReport->specimen_id ?? $labReport->report_number }})<br>
                                                    {{ $collDate?->format('d/m/Y') }}
                                                </div>
                                                
                                                <div style="margin-top: 8px; font-size: 8pt; font-family: Tahoma, sans-serif; text-align: right; padding-right: 10px;">
                                                    <span style="color: #0000cc; font-weight: bold;">&#9632; Normal (&le;{{ intval($maxNormal) }})</span> &nbsp;&nbsp;&nbsp;
                                                    <span style="color: #cc0000; font-weight: bold;">&#9632; High (&gt;{{ intval($maxNormal) }})</span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Right: Huge Result -->
                                        <td style="width: 25%; text-align: center; vertical-align: middle;">
                                            <table style="margin: 0 auto; border-collapse: collapse;">
                                                <tr>
                                                    <td style="text-align: center; border: none; padding: 0;">
                                                        <div style="font-size: 56pt; font-weight: bold; color: {{ $resultColor }}; line-height: 1; font-family: Arial, sans-serif; margin-bottom: 0; white-space: nowrap;">
                                                            {{ floatval($val) }}
                                                        </div>
                                                    </td>
                                                    <td style="vertical-align: bottom; border: none; padding: 0; padding-bottom: 8px; text-align: left;">
                                                        <div style="font-size: 10pt; font-weight: bold; color: {{ $resultColor }}; white-space: nowrap; margin-left: -2px; letter-spacing: 0;">
                                                            {{ $unit }}
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center; border: none; padding: 0; padding-top: 5px;">
                                                        <div style="font-size: 18pt; font-weight: 800; color: {{ $resultColor }}; font-family: Arial, sans-serif;">
                                                            {{ $statusText }}
                                                        </div>
                                                    </td>
                                                    <td style="border: none;"></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                        @elseif(in_array($test->id, [616, 711, 317, 123, 323, 376, 441, 230, 250, 638, 637, 677, 676, 714, 585, 771]))
                            {{-- ═══════════ TARGETED GRAPHICAL FORMAT ═══════════ --}}
                            @foreach($results as $gTest)
                                @php
                                    $tn = strtoupper($gTest->test->name);
                                    $gCat = strtoupper($departmentName);
                                    $gType = 'numerical'; // default
                                    
                                    $sero = ['ANTI HCV', 'HBSAG', 'HIV', 'VDRL', 'TYPHIDOT', 'MP ICT', 'CRP', 'RA FACTOR', 'RA', 'ASO', 'PREGNANCY', 'WIDAL'];
                                    if (in_array($tn, $sero) || str_contains($tn, 'HCV') || str_contains($tn, 'HBS')) {
                                        $gType = 'qualitative';
                                    }
                                @endphp
                                <div class="g-container" style="margin-bottom: 5px; border: none; margin-top: 5px;">
                                    {{-- Removed g-header because department title is already printed above --}}
                                    <div class="g-body" style="padding-top: 10px; padding-bottom: 5px;">
                                        <table style="width: 100%; border-collapse: collapse;">
                                            <tr>
                                                <!-- Left: Test Name -->
                                                <td style="width: 22%; vertical-align: top; padding-top: 10px;">
                                                    <div class="g-test-name" style="font-size: 16pt;">{{ $gTest->test->name }}</div>
                                                </td>
                                                
                                                <!-- Center: Chart or Indicator -->
                                                <td style="width: 53%; vertical-align: middle; text-align: left;">
                                                    @if($gType === 'numerical')
                                                        @php
                                                            $val = floatval($gTest->result_value);
                                                            $min = floatval($gTest->normal_range_min);
                                                            $max = floatval($gTest->normal_range_max) ?: ($min * 2 ?: 10);
                                                            
                                                            $isHigh = $val > $max;
                                                            $isLow = ($min > 0 && $val < $min);
                                                            $resColor = ($isHigh || $isLow) ? '#cc0000' : '#0000cc';
                                                            $statText = $isHigh ? 'High' : ($isLow ? 'Low' : 'Normal');
                                                            
                                                            // Tick logic
                                                            $center = $val;
                                                            $tickStep = ($max - $min) / 4;
                                                            if ($tickStep == 0) $tickStep = 1;
                                                            
                                                            $ticks = [];
                                                            for($i = 3; $i >= -3; $i--) {
                                                                $ticks[] = $center + ($i * $tickStep * 0.5);
                                                            }
                                                        @endphp
                                                        <div class="g-chart-box" style="margin-left: 30px;">
                                                            <table style="border-collapse: collapse; width: 100%;">
                                                                @for($r = 0; $r < 6; $r++)
                                                                <tr>
                                                                    <td style="width: 35px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 22px;">
                                                                        <div style="position: absolute; top: -6px; right: 6px;">{{ number_format($ticks[$r], 1) }}</div>
                                                                    </td>
                                                                    <td style="border-top: 1px solid #ccc; border-left: 1px solid #ccc; border-right: 1px solid #ccc; {{ $r == 5 ? 'border-bottom: 1px solid #ccc;' : '' }}"></td>
                                                                </tr>
                                                                @endfor
                                                                <tr>
                                                                     <td style="width: 35px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 1px;">
                                                                        <div style="position: absolute; top: -6px; right: 6px;">{{ number_format($ticks[6], 1) }}</div>
                                                                    </td>
                                                                    <td></td>
                                                                </tr>
                                                            </table>
                                                            
                                                            <!-- Marker at center -->
                                                            <div style="position: absolute; left: 54%; top: 57px; background-color: {{ $resColor }}; color: #fff; padding: 1px 6px; font-size: 9.5pt; font-weight: bold; transform: translateX(-50%); border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                                                {{ $gTest->result_value }}
                                                            </div>

                                                            @php
                                                                $nRange = $gTest->normal_range ?: ($min > 0 ? $min.' - '.$max : 'Up to '.$max);
                                                                $abLabel = 'Abnormal';
                                                                if ($max > 0 && $min > 0) $abLabel = 'Above '.$max.' / Below '.$min;
                                                                elseif ($max > 0) $abLabel = 'Above '.$max;
                                                                elseif ($min > 0) $abLabel = 'Below '.$min;
                                                            @endphp
                                                            <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 5px;">
                                                                <table style="width: 100%; border-collapse: collapse;">
                                                                    <tr>
                                                                        <td style="width: 48%; text-align: right; vertical-align: top; padding-right: 15px;">
                                                                            <span class="g-legend-item">
                                                                                <span class="g-legend-marker" style="color: #0000cc;">&#9632;</span>
                                                                                <span class="g-legend-label">Normal</span>
                                                                                <span class="g-legend-value">({{$nRange}})</span>
                                                                            </span>
                                                                        </td>
                                                                        <td style="width: 4%; text-align: center; color: #ddd;">|</td>
                                                                        <td style="width: 48%; text-align: left; vertical-align: top; padding-left: 15px;">
                                                                            <span class="g-legend-item">
                                                                                <span class="g-legend-marker" style="color: #cc0000;">&#9632;</span>
                                                                                <span class="g-legend-label">Abnormal</span>
                                                                                <span class="g-legend-value">({{$abLabel}})</span>
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    @else
                                                        {{-- Qualitative (Serology) --}}
                                                        @php
                                                            $vRaw = strtoupper(trim($gTest->result_value));
                                                            $isPos = (str_contains($vRaw, 'POS') || str_contains($vRaw, 'REACTIVE'));
                                                            $rCol = $isPos ? '#cc0000' : '#0000cc';
                                                            $statText = $isPos ? 'Positive' : 'Negative';
                                                        @endphp
                                                        <div class="g-qual-box" style="border-color: {{ $rCol }};">
                                                            <div style="font-size: 12pt; font-weight: 700; color: #555; margin-bottom: 10px; text-transform: uppercase;">Result Information</div>
                                                            <div class="g-qual-val" style="color: {{ $rCol }};">{{ $statText }}</div>
                                                            <div style="margin-top: 15px; font-size: 9pt; color: #777;">Checked on {{ $reportDate?->format('d/m/Y') }}</div>
                                                            <div style="margin-top: 20px; padding-top: 10px; border-top: 1px solid #eee; text-align: center; font-size: 8.5pt;">
                                                                <span style="color: #0000cc; font-weight: bold;">&#9632; Negative (Normal)</span> &nbsp;&nbsp;&nbsp;&nbsp;
                                                                <span style="color: #cc0000; font-weight: bold;">&#9632; Positive (Abnormal)</span>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>
                                                
                                                <!-- Right: Result Metrics -->
                                                <td style="width: 25%; text-align: left; padding-left: 15px; vertical-align: middle;">
                                                    <div class="g-result-big" style="color: {{ $resColor ?? $rCol }};">
                                                        {{ $gTest->result_value }}
                                                    </div>
                                                    <div class="g-unit-big" style="color: {{ $resColor ?? $rCol }};">
                                                        {{ $gTest->unit }}
                                                    </div>
                                                    <div class="g-status-big" style="color: {{ $resColor ?? $rCol }};">
                                                        {{ $statText }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            @endforeach

                        @elseif($test->report_format === 'glucose_bar')
                            {{-- ═══════════ GLUCOSE BAR CHART FORMAT ═══════════ --}}
                            @php
                                $result = $results->first();
                                $valStr = $result->result_value ?? '0';
                                $val = floatval($valStr);
                                
                                $minNormal = floatval($result->normal_range_min) ?: 70;
                                $maxNormal = floatval($result->normal_range_max) ?: 99;
                                $preDiabetesMax = 126;
                                
                                $rawUnit = $result->unit ?? 'mg/dL';

                                // Determine status and color
                                if ($val < $minNormal) {
                                    $statusText = 'Low';
                                    $resultColor = '#0033cc';
                                } elseif ($val >= $minNormal && $val <= $maxNormal) {
                                    $statusText = 'Normal';
                                    $resultColor = '#6b7b26';
                                } elseif ($val > $maxNormal && $val <= $preDiabetesMax) {
                                    $statusText = 'Prediabetes';
                                    $resultColor = '#d4880f';
                                } else {
                                    $statusText = 'High';
                                    $resultColor = '#cc0000';
                                }

                                // Dynamic Y-axis ticks to ensure value always stays inside the chart bounds
                                $targetEnd = min(70, floor($val / 10) * 10 - 10);
                                $targetStart = max(100, ceil($val / 10) * 10 + 10);
                                
                                $desiredRows = 6;
                                // Calculate a nice step size (multiple of 5)
                                $tickStep = ceil(($targetStart - $targetEnd) / $desiredRows / 5) * 5;
                                if ($tickStep < 5) {
                                    $tickStep = 5;
                                }
                                
                                $tickEnd = $targetEnd;
                                $tickStart = $tickEnd + ($desiredRows * $tickStep);
                                
                                $tickValues = [];
                                for ($t = $tickStart; $t >= $tickEnd; $t -= $tickStep) {
                                    $tickValues[] = $t;
                                }
                                $totalRange = $tickStart - $tickEnd;
                                $numRows = count($tickValues) - 1; // Expected to be $desiredRows rows

                                // Calculate marker position (percentage from top)
                                $markerPercent = (($tickStart - $val) / $totalRange) * 100;

                                $descriptionText = $test->report_description ?? '';
                                $referenceText = $test->report_reference ?? '';
                            @endphp

                            <div style="border-top: 1.5px solid #bbb; border-bottom: 1.5px solid #bbb; margin: 10px 0; padding: 12px 0;">
                                <table style="width: 100%; border-collapse: collapse;">
                                    <tr>
                                        <!-- Left: Test Name + Description -->
                                        <td style="width: 30%; vertical-align: top; padding-right: 10px;">
                                            <div style="font-size: 12pt; font-weight: 800; color: #1a1a1a; margin-bottom: 8px; line-height: 1.3;">
                                                {{ $test->name }}
                                            </div>
                                            @if(!empty($descriptionText))
                                            <div style="font-size: 7pt; color: #333; line-height: 1.5; text-align: left;">
                                                {{ $descriptionText }}
                                            </div>
                                            @endif
                                        </td>
                                        
                                        <!-- Center: Vertical Bar Chart -->
                                        <td style="width: 45%; vertical-align: top; text-align: left;">
                                            <div style="position: relative; width: 300px; margin-left: 20px;">
                                                <table style="border-collapse: collapse; width: 100%;">
                                                    @for($r = 0; $r < $numRows; $r++)
                                                    <tr>
                                                        <td style="width: 30px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 22px;">
                                                            <div style="position: absolute; top: -6px; right: 6px;">{{ $tickValues[$r] }}</div>
                                                        </td>
                                                        <td style="border-top: 1px solid #ccc; border-left: 1px solid #ccc; border-right: 1px solid #ccc; {{ $r == $numRows - 1 ? 'border-bottom: 1px solid #ccc;' : '' }}"></td>
                                                    </tr>
                                                    @endfor
                                                    <tr>
                                                        <td style="width: 30px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 1px;">
                                                            <div style="position: absolute; top: -6px; right: 6px;">{{ $tickValues[$numRows] }}</div>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </table>
                                                
                                                <!-- Result Marker on chart -->
                                                @php
                                                    $rowHeight = 22;
                                                    $totalChartHeight = $numRows * $rowHeight;
                                                    $markerTop = ($markerPercent / 100) * $totalChartHeight;
                                                    if ($markerTop < 0) $markerTop = 0;
                                                    if ($markerTop > $totalChartHeight) $markerTop = $totalChartHeight;
                                                @endphp
                                                <div style="position: absolute; left: 54%; top: {{ intval($markerTop) }}px; background-color: {{ $resultColor }}; color: #fff; padding: 1px 6px; font-size: 10pt; font-family: Tahoma, sans-serif; font-weight: bold; transform: translate(-50%, -50%); z-index: 10;">
                                                    {{ floatval($val) }}
                                                </div>

                                                <div style="margin-top: 15px; font-size: 7.5pt; font-family: Tahoma, sans-serif; font-weight: 600; color: #1a1a1a; line-height: 1.2; text-align: center;">
                                                    ({{ $labReport->specimen_id ?? $labReport->report_number }})<br>
                                                    {{ $collDate?->format('d/m/Y') }}
                                                </div>
                                                
                                                <!-- Legend -->
                                                <div style="margin-top: 8px; font-size: 5.5pt; font-family: Tahoma, sans-serif; text-align: center; white-space: nowrap;">
                                                    <span style="color: #0033cc; font-weight: bold;">&#9632; Hypoglycemia (&lt;{{ intval($minNormal) }})</span> &nbsp;
                                                    <span style="color: #6b7b26; font-weight: bold;">&#9632; Normal ({{ intval($minNormal) }}-{{ intval($maxNormal) }})</span> &nbsp;
                                                    <span style="color: #d4880f; font-weight: bold;">&#9632; Prediabetes ({{ intval($maxNormal) + 1 }}-{{ $preDiabetesMax }})</span> &nbsp;
                                                    <span style="color: #cc0000; font-weight: bold;">&#9632; Diabetes Mellitus (&gt;{{ $preDiabetesMax }})</span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Right: Large Result -->
                                        <td style="width: 25%; text-align: center; vertical-align: middle;">
                                            <table style="margin: 0 auto; border-collapse: collapse;">
                                                <tr>
                                                    <td style="text-align: center; border: none; padding: 0;">
                                                        <div style="font-size: 48pt; font-weight: bold; color: {{ $resultColor }}; line-height: 1; font-family: Arial, sans-serif; white-space: nowrap;">
                                                            {{ floatval($val) }}
                                                        </div>
                                                    </td>
                                                    <td style="vertical-align: bottom; border: none; padding: 0; padding-bottom: 6px; text-align: left;">
                                                        <div style="font-size: 10pt; font-weight: bold; color: {{ $resultColor }}; white-space: nowrap; margin-left: -2px;">
                                                            {{ $rawUnit }}
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center; border: none; padding: 0; padding-top: 5px;">
                                                        <div style="font-size: 18pt; font-weight: 800; color: {{ $resultColor }}; font-family: Arial, sans-serif;">
                                                            {{ $statusText }}
                                                        </div>
                                                    </td>
                                                    <td style="border: none;"></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>

                                <!-- Reference line (no Note) -->
                                @if(!empty($referenceText))
                                <div style="margin-top: 10px; padding-top: 6px; border-top: 1px solid #ddd;">
                                    <div style="font-size: 7pt; color: #555; line-height: 1.4;">
                                        <strong>Reference :</strong> {{ $referenceText }}
                                    </div>
                                </div>
                                @endif
                            </div>

                        @else
                            <!-- ═══════════ RESULTS TABLE HEADER ═══════════ -->
                            @if(!$hasPrintedStandardHeader)
                            <table class="results-table">
                                <thead>
                                    <tr>
                                        <th class="col-test" style="text-align:left">Test</th>
                                        <th class="col-ref">Biological Reference</th>
                                        <th class="col-unit" style="text-align:left">Unit</th>
                                        <th class="col-result">Result</th>
                                        <th class="col-flag"></th>
                                    </tr>
                                </thead>
                            </table>
                            @php $hasPrintedStandardHeader = true; @endphp
                            @endif

                            <div class="section-hdr">
                                {{ $test->name }} @if($test->short_name)({{ $test->short_name }})@endif
                            </div>
                            @if(!$uniformSample)
                            <div class="sample-type">Sample Type : {!! $sampleReq !!}</div>
                            @endif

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
                                        <td class="col-ref">{{ $rangeDisplay }}</td>
                                        <td class="col-unit">{{ $result->unit ?? '' }}</td>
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
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @endif
                    @endforeach
                </div><!-- end .results-border-box -->
            @endforeach
        @endif

        <!-- ═══════════ COMMENTS & REMARKS ═══════════ -->
        @if(!empty($labReport->comments))
        <div style="margin-top: 10px; padding: 6px 4px;">
            <div style="font-weight: 800; font-size: 9pt; color: #1a1a1a; border-bottom: 1px solid #bbb; padding-bottom: 2px; margin-bottom: 4px;">
                Comments:
            </div>
            <div style="font-size: 8.5pt; color: #333; line-height: 1.5; padding: 2px 4px; white-space: pre-wrap;">{{ $labReport->comments }}</div>
        </div>
        @endif

        @if(!empty($labReport->remarks))
        <div style="margin-top: 6px; padding: 6px 4px;">
            <div style="font-weight: 800; font-size: 9pt; color: #1a1a1a; border-bottom: 1px solid #bbb; padding-bottom: 2px; margin-bottom: 4px;">
                Remarks:
            </div>
            <div style="font-size: 8.5pt; color: #333; line-height: 1.5; padding: 2px 4px; white-space: pre-wrap;">{{ $labReport->remarks }}</div>
        </div>
        @endif

                    </td>
                </tr>
            </tbody>
        </table><!-- end master report wrapper table -->

    </div><!-- end .page-wrapper -->

    <!-- ═══════════ FOOTER (fixed for PDF, inline for preview) ═══════════ -->
    <div class="{{ (isset($is_include) && $is_include) ? 'report-footer-inline' : 'report-footer-fixed' }}">
        <div class="report-footer-heading">Electronically Verified Reports No Signature Required</div>
        <hr class="report-footer-double-rule">
        <hr class="report-footer-double-rule-2">
        <div class="report-footer-disclaimer">
            All the Tests are performed under strict quality control system, even then all the samples are been preserved for 48 hrs for rechecking.<br>
            This report is not valid for court or law purpose.
        </div>
    </div>
@if(isset($forPrint) && $forPrint)
<script>
    window.onload = function() {
        window.print();
    }
</script>
@endif
@if(!isset($is_include))
</body>
</html>
@endif
