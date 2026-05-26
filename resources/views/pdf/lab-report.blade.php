@if(!isset($is_include))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $labReport->patient->name ?? 'Unknown' }}_MR_{{ $labReport->patient->mr_number ?? $labReport->report_number }}</title>
@endif
@php $isPdfMode = (!isset($is_include) || !$is_include) && (!isset($forPrint) || !$forPrint); @endphp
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
            padding: 4px 0 4px 0;
            margin-bottom: 2px;
            font-size: 0; /* fixes inline-block gaps */
        }
        .pi-col {
            display: inline-block;
            vertical-align: top;
            font-size: 8.5pt;
            line-height: 1.4;
        }
        .pi-col-left { width: 24%; }
        .pi-col-middle { width: 40%; overflow: visible; }
        .pi-col-right { width: 36%; }
        
        .pi-row {
            margin-bottom: 0.5px;
            padding: 0 4px;
            clear: both;
            overflow: hidden;
        }
        
        .pi-label {
            float: left;
            font-weight: 700;
            color: #333;
            width: 75px;
        }
        .pi-label-mid {
            float: left;
            font-weight: 700;
            color: #333;
            width: 125px;
        }
        .pi-label-date {
            float: left;
            font-weight: 700;
            color: #333;
            width: 95px;
            text-align: left;
            font-size: 7.5pt;
        }
        .pi-colon {
            float: left;
            width: 8px;
            font-weight: 700;
            text-align: center;
        }
        .pi-value {
            float: left;
            font-weight: 700;
            color: #000;
        }
        .pi-value-date {
            float: left;
            font-weight: 700;
            color: #000;
            padding-left: 4px;
        }
        .pi-value-name {
            float: left;
            font-weight: 800;
            color: #000;
            text-transform: uppercase;
            font-size: 9pt;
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
            color: #ffffff;
            background-color: #1A5276;
            padding: 10px 0 6px 0;
            margin-bottom: 2px;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: none;
        }

        /* ── Section Headers ───────────────────────────── */
        .section-hdr {
            font-weight: 800;
            font-size: 10pt;
            color: #0c4a6e;
            padding: 5px 4px 2px 8px;
            border-bottom: 1px solid #bae6fd;
            border-left: 3px solid #2980B9;
            background-color: #f0f9ff;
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
            background-color: #2980B9;
            color: #ffffff;
            font-size: 8pt;
            font-weight: 700;
            text-transform: capitalize;
            padding: 5px 4px;
            border-bottom: 2px solid #21618C;
            border-top: none;
        }
        .results-table td {
            padding: 3px 4px;
            border-bottom: 1px solid #e0f2fe;
            font-size: 9.5pt;
            font-weight: 700;
            vertical-align: top;
        }
        .results-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .results-table tr:nth-child(odd) td {
            background-color: #ffffff;
        }
        .results-table tr:last-child td {
            border-bottom: 2px solid #2980B9;
        }

        /* Column widths & alignment */
        .col-test   { width: 35%; text-align: left; }
        .results-table td.col-result { width: 15%; text-align: center; font-weight: 700; font-size: 12pt; }
        .results-table td.col-flag   { width: 5%;  text-align: center; font-size: 12pt; font-weight: 800; }
        .col-unit   { width: 15%; text-align: left; }
        .col-ref    { width: 30%; text-align: center; }

        /* Result flags */
        .flag-high   { color: #dc2626; font-weight: 800; }
        .flag-low    { color: #2563eb; font-weight: 800; }
        .flag-normal { color: #16a34a; font-weight: 800; }
        .val-high  { color: #dc2626; font-weight: 800; }
        .val-low   { color: #2563eb; font-weight: 800; }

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
            border: 2px solid #2980B9;
            border-top: 4px solid #2980B9;
            padding: 0 2px 10px 2px;
            margin-top: 15px;
        }



        /* ── Graphical Single Test Template ────────────── */
        .g-container {
            width: 100%;
            border: 2px solid #2980B9;
            margin-top: 10px;
            padding: 0;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .g-header {
            text-align: center;
            font-size: 14pt;
            font-weight: 800;
            color: #ffffff;
            background-color: #1A5276;
            padding: 10px 0 6px 0;
            border-bottom: none;
            letter-spacing: 2px;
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
            margin-top: 4px;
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

        /* ── Test Block ── */
        .test-block {
            page-break-inside: auto;
            break-inside: auto;
        }
        .test-block-compact {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* ── Repeating Header ── */
        .repeating-header {
            display: none; /* hidden on screen (only for DomPDF) */
        }

        /* ── Print-specific ─────────────────────────────── */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            @page {
                margin: 0 5mm 5mm 5mm;
                size: A4;
            }
            body { padding: 0; }
            /* Size-based: small tests stay together, large tests can split */
            .test-block {
                page-break-inside: auto;
                break-inside: auto;
            }
            .results-table thead {
                display: table-header-group !important;
                page-break-after: avoid !important;
                break-after: avoid !important;
            }
            .results-table tbody tr:last-child td {
                border-bottom: 2px solid #2980B9 !important;
            }
            .results-border-box {
                -webkit-box-decoration-break: clone;
                box-decoration-break: clone;
            }
            .results-table {
                -webkit-box-decoration-break: clone;
                box-decoration-break: clone;
                border-left: 2px solid #2980B9;
                border-right: 2px solid #2980B9;
                border-bottom: 2px solid #2980B9;
            }
            .test-block-compact {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            .g-container {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
    @if($isPdfMode)
        /* ── DomPDF-only: fixed header + large top margin ── */
        .repeating-header {
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 0 5mm;
        }
        .thead-header-content { display: none; }
        /* Server-side pagination handles page breaks; disable CSS-based avoidance
           to prevent conflicts that create blank pages */
        .test-block {
            page-break-inside: auto !important;
            break-inside: auto !important;
        }
        @page {
            margin: 55mm 5mm 42mm 5mm;
            size: A4;
        }
    @endif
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
        $reqPhysicianRaw = $patient?->doctor?->doctor_name ?? (!empty(trim($patient?->referring_doctor ?? '')) ? $patient->referring_doctor : null);
        $reqPhysician = !empty(trim($reqPhysicianRaw ?? '')) ? $reqPhysicianRaw : 'SELF';

        $referredByRaw = $patient?->consultant_doctor;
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

    <div class="page-wrapper" style="max-width: 200mm; margin: 0 auto;">

        @php
            $logoFile = 'images/logo.png';
            $logoSrc = (isset($forPrint) && $forPrint) || (isset($is_include) && $is_include) ? asset($logoFile) : public_path($logoFile);
            $qrSrc = null;
            $verifyUrl = null;
            if (!empty($labReport->qr_code_path)) {
                $qrSrc = (isset($forPrint) && $forPrint) || (isset($is_include) && $is_include)
                    ? asset('storage/qrcodes/' . $labReport->qr_code_path)
                    : storage_path('app/public/qrcodes/' . $labReport->qr_code_path);
            }
            if (!empty($labReport->verification_token)) {
                $verifyUrl = url('/verify-report/' . $labReport->verification_token);
            }
        @endphp

        {{-- ═══════════ FIXED HEADER FOR DOMPDF (repeats on every page) ═══════════ --}}
        <div class="repeating-header">
            @if(!isset($withoutHeading) || !$withoutHeading)
            <div class="report-header" style="margin-bottom: 0; padding-top: 2px; overflow: hidden;">
                <img src="{{ $logoSrc }}" style="max-height: 130px; width: auto; float: left;" alt="Allied Lab">
                @if($qrSrc)
                <div style="float: right; text-align: center; margin-top: 8px;">
                    <img src="{{ $qrSrc }}" style="height: 85px; width: 85px;" alt="QR Code">
                    @if($verifyUrl)
                    <div style="font-size: 5.5pt; color: #555; margin-top: 2px; max-width: 120px; word-break: break-all; line-height: 1.2;">{{ $verifyUrl }}</div>
                    @endif
                </div>
                @endif
            </div>
            @else
            <div style="height: 125px;"></div>
            @endif
            <div class="patient-info-box">
                <table cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse;">
                    <tr>
                        <td style="width:28%; vertical-align:top; font-size:9pt; line-height:1.4; padding:0;">
                            <div class="pi-row"><div class="pi-label">Sample No</div><div class="pi-colon">:</div><div class="pi-value">{{ $labReport->specimen_id ?? '—' }}</div></div>
                            <div class="pi-row"><div class="pi-label">MR No</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->mr_number ?? '—' }}</div></div>
                            <div class="pi-row" style="overflow:visible; white-space:nowrap;"><div class="pi-label">Visit No</div><div class="pi-colon">:</div><div class="pi-value">{{ $labReport->report_number ?? '—' }}</div></div>
                            <div class="pi-row" style="overflow:visible; white-space:nowrap;"><div class="pi-label">NIC</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->cnic ?? '—' }}</div></div>
                            <div class="pi-row"><div class="pi-label">Blood Group</div><div class="pi-colon">:</div><div class="pi-value" style="text-transform:uppercase;">{{ !empty($patient?->blood_group) ? $patient->blood_group : 'Unknown' }}</div></div>
                        </td>
                        <td style="width:40%; vertical-align:top; font-size:8pt; line-height:1.4; padding:0; white-space:nowrap;">
                            <div class="pi-row"><div class="pi-label-mid">Patient Name</div><div class="pi-colon">:</div><div class="pi-value-name">{{ $patient?->name ?? '—' }}</div></div>
                            <div class="pi-row"><div class="pi-label-mid">DOB & Age</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->age ?? '—' }}Y</div></div>
                            <div class="pi-row"><div class="pi-label-mid">Gender</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->gender ?? '—' }}</div></div>
                            <div class="pi-row"><div class="pi-label-mid">Referred By</div><div class="pi-colon">:</div><div class="pi-value">{{ strtoupper($referredBy) }}</div></div>
                            <div class="pi-row" style="overflow:visible;"><div class="pi-label-mid">Requesting Physician</div><div class="pi-colon">:</div><div style="overflow:visible; white-space:nowrap; font-weight:700; color:#000;">{{ strtoupper($reqPhysician) }}</div></div>
                        </td>
                        <td style="vertical-align:top; font-size:7.5pt; line-height:1.4; padding:0; white-space:nowrap;">
                            <div class="pi-row"><div class="pi-label-date">Registered On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $regDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                            <div class="pi-row"><div class="pi-label-date">Collected On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $collDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                            <div class="pi-row"><div class="pi-label-date">Received On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $collDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                            <div class="pi-row"><div class="pi-label-date">Reported On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $reportDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                            <div class="pi-row"><div class="pi-label-date">Sample Source</div><div class="pi-colon">:</div><div class="pi-value-date">{{ !empty($labReport->location) ? strtoupper($labReport->location) : 'Collected at Lab' }}</div></div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        @if(!$isPdfMode)
        <table class="report-wrapper-table" style="width: 100%; border: none; border-collapse: collapse;">
            <thead style="display: table-header-group;">
                <tr>
                    <td style="border: none; padding: 0;">
                        <div class="thead-header-content">
        @if(!isset($withoutHeading) || !$withoutHeading)
        <div class="report-header" style="margin-bottom: 0; padding-top: 2px; overflow: hidden;">
            <img src="{{ $logoSrc }}" style="max-height: 130px; width: auto; float: left;" alt="Allied Lab">
            @if($qrSrc)
            <div style="float: right; text-align: center; margin-top: 8px;">
                <img src="{{ $qrSrc }}" style="height: 85px; width: 85px;" alt="QR Code">
                @if($verifyUrl)
                <div style="font-size: 5.5pt; color: #555; margin-top: 2px; max-width: 120px; word-break: break-all; line-height: 1.2;">{{ $verifyUrl }}</div>
                @endif
            </div>
            @endif
        </div>
        @else
        <div style="height: 125px;"></div>
        @endif
        <div class="patient-info-box">
            <table cellpadding="0" cellspacing="0" border="0" style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="width:28%; vertical-align:top; font-size:9pt; line-height:1.4; padding:0;">
                        <div class="pi-row"><div class="pi-label">Sample No</div><div class="pi-colon">:</div><div class="pi-value">{{ $labReport->specimen_id ?? '—' }}</div></div>
                        <div class="pi-row"><div class="pi-label">MR No</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->mr_number ?? '—' }}</div></div>
                        <div class="pi-row" style="overflow:visible; white-space:nowrap;"><div class="pi-label">Visit No</div><div class="pi-colon">:</div><div class="pi-value">{{ $labReport->report_number ?? '—' }}</div></div>
                        <div class="pi-row" style="overflow:visible; white-space:nowrap;"><div class="pi-label">NIC</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->cnic ?? '—' }}</div></div>
                        <div class="pi-row"><div class="pi-label">Blood Group</div><div class="pi-colon">:</div><div class="pi-value" style="text-transform:uppercase;">{{ !empty($patient?->blood_group) ? $patient->blood_group : 'Unknown' }}</div></div>
                    </td>
                    <td style="width:40%; vertical-align:top; font-size:9pt; line-height:1.4; padding:0; white-space:nowrap;">
                        <div class="pi-row"><div class="pi-label-mid">Patient Name</div><div class="pi-colon">:</div><div class="pi-value-name">{{ $patient?->name ?? '—' }}</div></div>
                        <div class="pi-row"><div class="pi-label-mid">DOB & Age</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->age ?? '—' }}Y</div></div>
                        <div class="pi-row"><div class="pi-label-mid">Gender</div><div class="pi-colon">:</div><div class="pi-value">{{ $patient?->gender ?? '—' }}</div></div>
                        <div class="pi-row"><div class="pi-label-mid">Referred By</div><div class="pi-colon">:</div><div class="pi-value">{{ strtoupper($referredBy) }}</div></div>
                        <div class="pi-row" style="overflow:visible;"><div class="pi-label-mid">Requesting Physician</div><div class="pi-colon">:</div><div style="overflow:visible; white-space:nowrap; font-weight:700; color:#000;">{{ strtoupper($reqPhysician) }}</div></div>
                    </td>
                    <td style="vertical-align:top; font-size:7.5pt; line-height:1.4; padding:0; white-space:nowrap;">
                        <div class="pi-row"><div class="pi-label-date">Registered On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $regDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                        <div class="pi-row"><div class="pi-label-date">Collected On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $collDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                        <div class="pi-row"><div class="pi-label-date">Received On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $collDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                        <div class="pi-row"><div class="pi-label-date">Reported On</div><div class="pi-colon">:</div><div class="pi-value-date">{{ $reportDate?->format('d-m-Y h:i A') ?? '—' }}</div></div>
                        <div class="pi-row"><div class="pi-label-date">Sample Source</div><div class="pi-colon">:</div><div class="pi-value-date">{{ !empty($labReport->location) ? strtoupper($labReport->location) : 'Collected at Lab' }}</div></div>
                    </td>
                </tr>
            </table>
        </div>
                        </div>
                    </td>
                </tr>
            </thead>
            <tbody style="display: table-row-group;">
                <tr>
                    <td style="border: none; padding: 0; vertical-align: top;">
        @else
        <div class="report-wrapper-div" style="width: 100%; position: relative;">
        @endif

        <!-- ═══════════ TEST RESULTS ═══════════ -->
        @if($isSingleTestMode)
            <div class="g-container">
                <div class="g-header">{{ $gCat }}</div>
                <div class="g-body">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <!-- Left: Test Name -->
                            <td style="width: 22%; vertical-align: top; padding-top: 5px; padding-left: 15px;">
                                <div class="g-test-name">{{ $gTest->test->name }}</div>
                                @if((int)$gTest->test->id === 323)
                                    <div style="font-size: 8pt; color: #555; margin-top: 8px; line-height: 1.3;">
                                        <strong>Method:</strong> Latex Agglutination / Immunoturbidimetric
                                    </div>
                                @elseif((int)$gTest->test->id === 616)
                                    <div style="font-size: 8pt; color: #555; margin-top: 8px; line-height: 1.3;">
                                        <strong>Method:</strong> Latex Agglutination Method
                                    </div>
                                @endif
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
                                            if ((int)$gTest->test->id === 376) {
                                                $ptGender = strtolower($labReport->patient->gender ?? 'male');
                                                if ($ptGender === 'female') {
                                                    $nRange = 'Female: 0-20 | Male: 0-15';
                                                } else {
                                                    $nRange = 'Male: 0-15 | Female: 0-20';
                                                }
                                                $abLabel = 'Above '.$max;
                                            } elseif ((int)$gTest->test->id === 323) {
                                                $nRange = 'Less than 5';
                                                $abLabel = 'Above 5';
                                            } else {
                                                $nRange = $gTest->normal_range ?: ($min > 0 ? $min.' - '.$max : 'Up to '.$max);
                                                $abLabel = 'Abnormal';
                                                if ($max > 0 && $min > 0) $abLabel = 'Above '.$max.' / Below '.$min;
                                                elseif ($max > 0) $abLabel = 'Above '.$max;
                                                elseif ($min > 0) $abLabel = 'Below '.$min;
                                            }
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
                                        $isMalariaTest = str_contains(strtoupper($gTest->test->name ?? ''), 'MALARIA');
                                        $isPos = (str_contains($vRaw, 'POS') || str_contains($vRaw, 'REACTIVE') || $vRaw === 'DETECTED');
                                        $rCol = $isPos ? '#cc0000' : '#0000cc';
                                        if ($isMalariaTest) {
                                            $statText = $isPos ? 'Detected' : 'Not Detected';
                                        } else {
                                            $statText = $isPos ? 'Positive' : 'Negative';
                                        }
                                    @endphp
                                    <div class="g-qual-box" style="border-color: {{ $rCol }};">
                                        <div style="font-size: 12pt; font-weight: 700; color: #555; margin-bottom: 10px; text-transform: uppercase;">Result Information</div>
                                        <div class="g-qual-val" style="color: {{ $rCol }};">{{ $statText }}</div>
                                        <div style="margin-top: 15px; font-size: 9pt; color: #777;">Checked on {{ $reportDate?->format('d/m/Y') }}</div>
                                        <div style="margin-top: 20px; padding-top: 10px; border-top: 1px solid #eee; text-align: center; font-size: 8.5pt;">
                                            <span style="color: #0000cc; font-weight: bold;">&#9632; {{ $isMalariaTest ? 'Not Detected (Normal)' : 'Negative (Normal)' }}</span> &nbsp;&nbsp;&nbsp;&nbsp;
                                            <span style="color: #cc0000; font-weight: bold;">&#9632; {{ $isMalariaTest ? 'Detected (Abnormal)' : 'Positive (Abnormal)' }}</span>
                                        </div>
                                    </div>
                                @endif
                            </td>
                            
                            <!-- Right: Result Metrics -->
                            <td style="width: 25%; text-align: left; padding-left: 15px; vertical-align: middle;">
                                <div class="g-result-big" style="color: {{ $resColor ?? $rCol }};">
                                    {{ $gTest->result_value }} <span class="g-unit-big">{{ $gTest->unit }}</span>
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
            {{-- ═══════════ SMART PAGINATION: Greedy bin-packing (all modes) ═══════════ --}}
            @php
                $PAGE_CONTENT_H = $isPdfMode ? 170 : 195;
                $HT = [
                    'dept_title'=>12, 'border_box'=>9, 'sample_type'=>4, 'table_header'=>14,
                    'section_hdr'=>7, 'result_row'=>5, 'separator'=>3, 'graphical'=>53,
                    'graphical_sep'=>10, 'glucose_bar'=>80, 'safety'=>5,
                ];
                $graphicalTestIds = [616,711,317,123,323,376,441,230,250,638,637,677,676,714,585,771];

                // 1) Build flat list of all tests with heights
                $flatTests = [];
                foreach ($resultsByDepartment as $dn => $tid) {
                    $dST = collect($tid)->map(fn($r) => $r->first()->test->sample_required ?? 'EDTA WHOLE BLOOD')->unique();
                    foreach ($tid as $ti => $res) {
                        $t = $res->first()->test;
                        $isSp = ($t->report_format==='graphical_trend') || in_array($t->id,$graphicalTestIds) || ($t->report_format==='glucose_bar');
                        if ((($t->report_format==='graphical_trend') || in_array($t->id,$graphicalTestIds)) && $res->count() > 1) {
                            // SPLIT multi-component graphical tests so they can break across pages individually
                            foreach($res as $idx => $singleRes) {
                                $singleCol = collect([$singleRes]);
                                $hide = ($res->count() === 1 && trim($singleRes->test_component_name??'') === trim($t->name));
                                $h = $HT['graphical'];
                                if ($idx === 0 && !$hide) {
                                    $h += $HT['section_hdr']; // Add section header height to the first component
                                }
                                $flatTests[] = [
                                    'dept'=>$dn,
                                    'testId'=>$ti.'_'.$idx,
                                    'results'=>$singleCol,
                                    'test'=>$t,
                                    'height'=>$h,
                                    'isSpecial'=>$isSp,
                                    'uniformSample'=>$dST->count()===1,
                                    'deptSampleTypes'=>$dST,
                                    'isSubComponent'=>true,
                                    'subIndex'=>$idx,
                                    'origTestId'=>$ti
                                ];
                            }
                        } else {
                            if (($t->report_format==='graphical_trend') || in_array($t->id,$graphicalTestIds)) {
                                $h = $HT['graphical'];
                            }
                            elseif ($t->report_format==='glucose_bar') $h = $HT['glucose_bar'];
                            else { $hide=($res->count()===1 && trim($res->first()->test_component_name??'')=== trim($t->name)); $h=($hide?0:$HT['section_hdr'])+($HT['result_row']*$res->count()); }
                            $flatTests[] = [
                                'dept'=>$dn,
                                'testId'=>$ti,
                                'results'=>$res,
                                'test'=>$t,
                                'height'=>$h,
                                'isSpecial'=>$isSp,
                                'uniformSample'=>$dST->count()===1,
                                'deptSampleTypes'=>$dST,
                                'isSubComponent'=>false,
                                'subIndex'=>0,
                                'origTestId'=>$ti
                            ];
                        }
                    }
                }

                // 2) Greedy bin-packing (continue scanning after each placement)
                if (empty($flatTests)) {
                    $orderedBlocks = [];
                } else {
                $unplaced = range(0, count($flatTests)-1);
                $placedOrder = [];
                $pgU=0; $cD=null; $sH=false;
                while (!empty($unplaced)) {
                    if ($pgU==0) {
                        $idx=array_shift($unplaced); $e=$flatTests[$idx];
                        $nd=$e['height']+$HT['dept_title']+$HT['border_box'];
                        if(!$e['isSpecial']){$nd+=$HT['table_header']+($e['uniformSample']?$HT['sample_type']:0);$sH=true;}else{$sH=false;}
                        $placedOrder[]=$idx; $pgU=$nd; $cD=$e['dept']; continue;
                    }
                    $found=false;
                    foreach($unplaced as $ui=>$idx){
                        $e=$flatTests[$idx]; $dc=($e['dept']!==$cD); $nd=$e['height'];
                        if($dc){$nd+=$HT['dept_title']+$HT['border_box'];if(!$e['isSpecial'])$nd+=$HT['table_header']+($e['uniformSample']?$HT['sample_type']:0);}
                        else{$sep=$e['isSpecial']?$HT['graphical_sep']:$HT['separator'];$nd+=$sep;if(!$e['isSpecial']&&!$sH)$nd+=$HT['table_header']+($e['uniformSample']?$HT['sample_type']:0);}
                        if($nd<=$PAGE_CONTENT_H-$pgU-$HT['safety']){
                            array_splice($unplaced,$ui,1); $placedOrder[]=$idx;
                            $pgU+=$nd; $cD=$e['dept']; if(!$e['isSpecial'])$sH=true; $found=true;
                            break; // re-enter loop to recalculate remaining space
                        }
                    }
                    if(!$found){$pgU=0;$cD=null;$sH=false;}
                }

                // 3) Build ordered blocks — always create a new block on page breaks (even same dept)
                $orderedBlocks = []; $seenDepts = [];
                $pgU2=0; $cD2=null; $sH2=false;
                foreach ($placedOrder as $pi => $idx) {
                    $e=$flatTests[$idx]; $dc=($e['dept']!==$cD2);
                    $nd=$e['height'];
                    if($dc){$nd+=$HT['dept_title']+$HT['border_box'];if(!$e['isSpecial']){$nd+=$HT['table_header']+($e['uniformSample']?$HT['sample_type']:0);}}
                    else{$sep=$e['isSpecial']?$HT['graphical_sep']:$HT['separator'];$nd+=$sep;if(!$e['isSpecial']&&!$sH2)$nd+=$HT['table_header']+($e['uniformSample']?$HT['sample_type']:0);}
                    $isNP=false;
                    if($nd>$PAGE_CONTENT_H-$pgU2-$HT['safety']&&$pgU2>0){
                        $isNP=true;$pgU2=0;$sH2=false;
                        // Recalculate with full dept overhead for the new page
                        $nd=$e['height']+$HT['dept_title']+$HT['border_box'];
                        if(!$e['isSpecial']){$nd+=$HT['table_header']+($e['uniformSample']?$HT['sample_type']:0);$sH2=true;}
                    }
                    if($pi===0)$isNP=false;
                    $isCont=in_array($e['dept'],$seenDepts); $seenDepts[]=$e['dept'];
                    // Always create a new block on page break OR department change
                    if($pi===0 || $dc || $isNP || empty($orderedBlocks)){
                        $orderedBlocks[]=['dept'=>$e['dept'],'tests'=>[$e['testId']=>$e['results']],'pageBreak'=>$isNP,'isCont'=>($isNP && !$dc) ? true : $isCont,
                            'uniformSample'=>$e['uniformSample'],'deptSampleTypes'=>$e['deptSampleTypes']];
                    } else {
                        $orderedBlocks[count($orderedBlocks)-1]['tests'][$e['testId']]=$e['results'];
                    }
                    $pgU2+=$nd; $cD2=$e['dept']; if(!$e['isSpecial'])$sH2=true;
                }
                } // end if (!empty($flatTests))
            @endphp

            <!-- ═══════════ TEST RESULTS (optimized order) ═══════════ -->
            @foreach($orderedBlocks as $blockIdx => $block)
                @php
                    $departmentName = $block['dept'];
                    $uniformSample = $block['uniformSample'];
                    $departmentSampleTypes = $block['deptSampleTypes'];
                    $blockPageBreak = $block['pageBreak'];
                    $blockIsCont = $block['isCont'];
                    $blockTitle = strtoupper($departmentName) . ($blockIsCont ? ' (Cont.)' : '');
                    $lastPrintedTestName = null;
                @endphp

                @if($blockPageBreak && $blockIdx > 0)
                    @if(!$isPdfMode)
                        </td>
                    </tr>
                    <tr style="page-break-before: always;">
                        <td style="border: none; padding: 0; vertical-align: top;">
                    @endif
                @endif
                <div class="results-border-box" @if($blockPageBreak && $isPdfMode) style="page-break-before: always;" @endif>

                    @php $hasPrintedStandardHeader = false; $stdTableOpen = false; $titleShown = false; $prevWasGraphical = false; @endphp

                    @foreach($block['tests'] as $testId => $results)
                        @php
                            $test = $results->first()->test;
                            $sampleReq = $test->sample_required ?? 'EDTA WHOLE BLOOD';
                            $isGraphical = $test->report_format === 'graphical_trend';
                            $isTargetedGraphical = in_array($test->id, [616,711,317,123,323,376,441,230,250,638,637,677,676,714,585,771]);
                            $isGlucoseBar = ($test->report_format === 'glucose_bar');
                            $isStandardTest = !$isGraphical && !$isTargetedGraphical && !$isGlucoseBar;
                        @endphp

                        @if(!$isStandardTest)
                            {{-- Close standard table if open before rendering graphical --}}
                            @if($stdTableOpen)
                                </tbody></table>
                                @php $stdTableOpen = false; @endphp
                            @endif
                            @if($prevWasGraphical)
                            <div style="border-top: 1.5px dashed #aaa; margin: 20px 0;"></div>
                            @endif
                            @php $isCompact = ($results->count() <= 12); @endphp
                            <div class="test-block{{ $isCompact ? ' test-block-compact' : '' }}">
                            @if(!$titleShown)
                                <table style="width:100%; border-collapse:collapse; margin-bottom: 2px;">
                                    <tr>
                                        <th style="text-align:center; font-size:14pt; font-weight:800; color:#fff; background-color:#1A5276; padding:10px 0 6px 0; letter-spacing:2px; text-transform:uppercase; border:none;">
                                            {{ $blockTitle }}
                                        </th>
                                    </tr>
                                </table>
                                @php $titleShown = true; @endphp
                            @endif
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

                            @php
                                $hideHeader = ($results->count() === 1 && trim($results->first()->test_component_name ?? '') === trim($test->name));
                            @endphp
                            @if(!$hideHeader)
                            <div class="section-hdr">
                                {{ $test->name }} @if($test->short_name)({{ $test->short_name }})@endif
                            </div>
                            @endif
                            <div style="margin: 3px 0; padding: 8px 0 4px 0;">
                                <table style="width: 100%; border-collapse: collapse;">
                                    <tr>
                                        <!-- Left: Test Name -->
                                        <td style="width: 25%; vertical-align: top;">
                                            <div style="font-size: 14pt; font-weight: 800; color: #1a1a1a; margin-top: 5px;">{{ $result->test_component_name ?? $test->name }}</div>
                                        </td>
                                        
                                        <!-- Center: Graph Grid -->
                                        <td style="width: 50%; vertical-align: middle; text-align: left;">
                                            <div style="position: relative; width: 280px; margin-left: 30px;">
                                                <table style="border-collapse: collapse; width: 100%;">
                                                    @for($r = 0; $r < 6; $r++)
                                                    <tr>
                                                        <td style="width: 35px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 16px;">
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
                                                <div style="position: absolute; left: 54%; top: 39px; background-color: {{ $resultColor }}; color: #fff; padding: 1px 6px; font-size: 10pt; font-family: Tahoma, sans-serif; font-weight: bold; transform: translateX(-50%);">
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
                            @php
                                $hideHeader = ($results->count() === 1 && trim($results->first()->test_component_name ?? '') === trim($test->name));
                                if ($lastPrintedTestName === $test->name) {
                                    $hideHeader = true;
                                }
                            @endphp
                            @if(!$hideHeader)
                            <div class="section-hdr">
                                {{ $test->name }} @if($test->short_name)({{ $test->short_name }})@endif
                            </div>
                            @php $lastPrintedTestName = $test->name; @endphp
                            @endif
                            @foreach($results as $gTest)
                                @if(!$loop->first)
                                <div style="border-top: 1.5px dashed #aaa; margin: 20px 0;"></div>
                                @endif
                                @php
                                    $tn = strtoupper($gTest->test->name);
                                    $gCat = strtoupper($departmentName);
                                    $gType = 'numerical'; // default
                                    
                                    $sero = ['ANTI HCV', 'HBSAG', 'HIV', 'VDRL', 'TYPHIDOT', 'MP ICT', 'CRP', 'RA FACTOR', 'RA', 'ASO', 'PREGNANCY', 'WIDAL', 'ICT MALARIA'];
                                    if (in_array($tn, $sero) || str_contains($tn, 'HCV') || str_contains($tn, 'HBS') || str_contains($tn, 'MALARIA')) {
                                        $gType = 'qualitative';
                                    }
                                @endphp
                                <div class="g-container" style="margin-bottom: 0; border: none; margin-top: 0; padding: 4px 0 4px 0;">
                                    {{-- Removed g-header because department title is already printed above --}}
                                    <div class="g-body" style="padding-top: 5px; padding-bottom: 5px; width:100%;">
                                        <table style="width: 100%; border-collapse: collapse;">
                                            <tr>
                                                <!-- Left: Test Name -->
                                                <td style="width: 22%; vertical-align: top; padding-top: 5px; padding-left: 15px;">
                                                    <div class="g-test-name" style="font-size: 16pt;">{{ $gTest->test_component_name ?? $gTest->test->name }}</div>
                                                    @if((int)$gTest->test->id === 323)
                                                        <div style="font-size: 8pt; color: #555; margin-top: 8px; line-height: 1.3;">
                                                            <strong>Method:</strong> Latex Agglutination / Immunoturbidimetric
                                                        </div>
                                                    @elseif((int)$gTest->test->id === 616)
                                                        <div style="font-size: 8pt; color: #555; margin-top: 8px; line-height: 1.3;">
                                                            <strong>Method:</strong> Latex Agglutination Method
                                                        </div>
                                                    @endif
                                                </td>
                                                
                                                <!-- Center: Chart or Indicator -->
                                                <td style="width: 53%; vertical-align: middle; text-align: left;">
                                                    @if($gType === 'numerical')
                                                        @php
                                                            $val = floatval($gTest->result_value);
                                                            $min = floatval($gTest->normal_range_min);
                                                            $max = floatval($gTest->normal_range_max) ?: ($min * 2 ?: 10);
                                                            
                                                            // ESR (376): Gender-specific reference range
                                                            $isEsrTest = ((int)$test->id === 376);
                                                            if ($isEsrTest) {
                                                                $ptGender = strtolower($labReport->patient->gender ?? 'male');
                                                                $min = 0;
                                                                $max = ($ptGender === 'female') ? 20 : 15;
                                                            }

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
                                                                    <td style="width: 35px; text-align: right; font-size: 7.5pt; font-family: Tahoma, sans-serif; padding-right: 6px; position: relative; height: 16px;">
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
                                                            <div style="position: absolute; left: 54%; top: 39px; background-color: {{ $resColor }}; color: #fff; padding: 1px 6px; font-size: 9.5pt; font-weight: bold; transform: translateX(-50%); border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                                                {{ $gTest->result_value }}
                                                            </div>

                                                            @php
                                                                // ESR (376): Gender-aware reference display (bypass database normal_range)
                                                                if ($isEsrTest) {
                                                                    $ptGender = strtolower($labReport->patient->gender ?? 'male');
                                                                    if ($ptGender === 'female') {
                                                                        $nRange = 'Female: 0-20 | Male: 0-15';
                                                                    } else {
                                                                        $nRange = 'Male: 0-15 | Female: 0-20';
                                                                    }
                                                                    $abLabel = 'Above '.$max;
                                                                // CRP (323): Reference display
                                                                } elseif ((int)$test->id === 323) {
                                                                    $nRange = 'Less than 5';
                                                                    $abLabel = 'Above 5';
                                                                } else {
                                                                    $nRange = $gTest->normal_range ?: ($min > 0 ? $min.' - '.$max : 'Up to '.$max);
                                                                    $abLabel = 'Abnormal';
                                                                    if ($max > 0 && $min > 0) $abLabel = 'Above '.$max.' / Below '.$min;
                                                                    elseif ($max > 0) $abLabel = 'Above '.$max;
                                                                    elseif ($min > 0) $abLabel = 'Below '.$min;
                                                                }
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
                                                            $isMalariaTest = str_contains(strtoupper($gTest->test->name ?? ''), 'MALARIA');
                                                            $isPos = (str_contains($vRaw, 'POS') || str_contains($vRaw, 'REACTIVE') || $vRaw === 'DETECTED');
                                                            $rCol = $isPos ? '#cc0000' : '#0000cc';
                                                            if ($isMalariaTest) {
                                                                $statText = $isPos ? 'Detected' : 'Not Detected';
                                                            } else {
                                                                $statText = $isPos ? 'Positive' : 'Negative';
                                                            }
                                                        @endphp
                                                        <div class="g-qual-box" style="border-color: {{ $rCol }};">
                                                            <div style="font-size: 12pt; font-weight: 700; color: #555; margin-bottom: 10px; text-transform: uppercase;">Result Information</div>
                                                            <div class="g-qual-val" style="color: {{ $rCol }};">{{ $statText }}</div>
                                                            <div style="margin-top: 15px; font-size: 9pt; color: #777;">Checked on {{ $reportDate?->format('d/m/Y') }}</div>
                                                            <div style="margin-top: 20px; padding-top: 10px; border-top: 1px solid #eee; text-align: center; font-size: 8.5pt;">
                                                                <span style="color: #0000cc; font-weight: bold;">&#9632; {{ $isMalariaTest ? 'Not Detected (Normal)' : 'Negative (Normal)' }}</span> &nbsp;&nbsp;&nbsp;&nbsp;
                                                                <span style="color: #cc0000; font-weight: bold;">&#9632; {{ $isMalariaTest ? 'Detected (Abnormal)' : 'Positive (Abnormal)' }}</span>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>
                                                
                                                <!-- Right: Result Metrics -->
                                                <td style="width: 25%; text-align: left; padding-left: 15px; vertical-align: middle;">
                                                    <div class="g-result-big" style="color: {{ $resColor ?? $rCol }};">
                                                        {{ $gTest->result_value }} <span class="g-unit-big">{{ $gTest->unit }}</span>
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

                        @endif
                        </div><!-- end .test-block (graphical) -->
                        @php $prevWasGraphical = true; @endphp
                        @else
                            @php $prevWasGraphical = false; @endphp
                            {{-- ═══════════ STANDARD TEST — single table with repeating thead ═══════════ --}}
                            @if(!$stdTableOpen)
                                {{-- Open the combined table with department title + column headers in thead --}}
                                <table class="results-table" style="width:100%; border-collapse:collapse;">
                                    <thead>
                                        <tr>
                                            <th colspan="5" style="text-align:center; font-size:14pt; font-weight:800; color:#fff; background-color:#1A5276; padding:10px 0 6px 0; letter-spacing:2px; text-transform:uppercase; border:none;">
                                                {{ $blockTitle }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="col-test" style="text-align:left">Test</th>
                                            <th class="col-ref">Biological Reference</th>
                                            <th class="col-unit" style="text-align:left">Unit</th>
                                            <th class="col-result" rowspan="2" style="vertical-align:middle; background-color:#2980B9; border:2px solid #21618C;">
                                                <div style="font-size:9pt; font-weight:700; color:#fff;">Result</div>
                                                <div style="font-size:7pt; font-weight:600; color:#d4e6f1; margin-top:2px;">{{ $reportDate?->format('d-m-Y h:i A') ?? '—' }}</div>
                                            </th>
                                            <th class="col-flag" rowspan="2"></th>
                                        </tr>
                                        <tr>
                                            <td class="col-test" style="background-color:#e8f4fd; padding:3px 4px; border-bottom:1.5px solid #21618C;"></td>
                                            <td class="col-ref" style="background-color:#e8f4fd; padding:3px 4px; border-bottom:1.5px solid #21618C;"></td>
                                            <td class="col-unit" style="background-color:#e8f4fd; padding:3px 4px; border-bottom:1.5px solid #21618C;"></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @if($uniformSample)
                                    <tr><td colspan="5" style="text-align:left; padding:3px 4px; font-size:8.5pt; font-weight:600; color:#444;">Sample Type : {!! $departmentSampleTypes->first() !!}</td></tr>
                                    @endif
                                @php $stdTableOpen = true; $titleShown = true; $hasPrintedStandardHeader = true; @endphp
                            @else
                                {{-- Separator row between standard tests --}}
                                <tr><td colspan="5" style="border-top:1.5px dashed #aaa; padding:0; height:10px;"></td></tr>
                            @endif

                            @php
                                $hideHeader = ($results->count() === 1 && trim($results->first()->test_component_name ?? '') === trim($test->name));
                            @endphp
                            @if(!$hideHeader)
                            <tr><td colspan="5" style="font-weight:800; font-size:10pt; color:#0c4a6e; padding:5px 4px 2px 8px; border-bottom:1px solid #bae6fd; border-left:3px solid #2980B9; background-color:#f0f9ff;">
                                {{ $test->name }} @if($test->short_name)({{ $test->short_name }})@endif
                            </td></tr>
                            @endif
                            @if(!$uniformSample)
                            <tr><td colspan="5" style="font-size:8.5pt; color:#444; padding:1px 4px 3px 4px; font-weight:600;">Sample Type : {!! $sampleReq !!}</td></tr>
                            @endif

                            @foreach($results as $result)
                                @php
                                    $val = floatval($result->result_value);
                                    $min = floatval($result->normal_range_min);
                                    $max = floatval($result->normal_range_max);

                                    $isNumeric = is_numeric($result->result_value);
                                    $hasRange = !is_null($result->normal_range_min) && !is_null($result->normal_range_max) && ($result->normal_range_min > 0 || $result->normal_range_max > 0);

                                    $flag = '';
                                    $valClass = '';

                                    if ($isNumeric && $hasRange) {
                                        if ($val < $min) {
                                            $flag = 'L';
                                            $valClass = 'val-low';
                                        } elseif ($val > $max) {
                                            $flag = 'H';
                                            $valClass = 'val-high';
                                        } else {
                                            $flag = 'N';
                                        }
                                    } elseif (!$isNumeric && $result->result_value) {
                                        // Qualitative flagging for text-based results
                                        $qualUpper = strtoupper(trim($result->result_value));
                                        $skipFlag = ((int)$test->id === 473); // ICT Malaria: no H/N flag
                                        if (in_array($qualUpper, ['REACTIVE', 'POSITIVE', 'DETECTED'])) {
                                            $flag = $skipFlag ? '' : 'H';
                                            $valClass = 'val-high';
                                        } elseif (in_array($qualUpper, ['NON-REACTIVE', 'NON REACTIVE', 'NEGATIVE', 'NOT DETECTED'])) {
                                            $flag = $skipFlag ? '' : 'N';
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
                                        @elseif($flag === 'N')
                                            <span class="flag-normal">N</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                        @endif
                    @endforeach
                    {{-- Close standard table if still open --}}
                    @if($stdTableOpen)
                        </tbody></table>
                    @endif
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

        @if(!$isPdfMode)
                    </td>
                </tr>
            </tbody>
            <tfoot style="display: table-footer-group;">
                <tr>
                    <td style="height: 130px; border: none;"></td>
                </tr>
            </tfoot>
        </table>
        @else
        </div>
        @endif<!-- end master report wrapper table -->

    </div><!-- end .page-wrapper -->

    <!-- ═══════════ FOOTER (fixed for PDF, inline for preview) ═══════════ -->
    <div class="{{ (isset($is_include) && $is_include) ? 'report-footer-inline' : 'report-footer-fixed' }}">
        <div style="text-align: center; font-size: 7.5pt; font-weight: 700; color: #1a1a1a; padding: 6px 0 3px 0; letter-spacing: 0.3px;">
            This is a computer-generated report and does not require a physical signature
        </div>
        <hr style="border: none; border-top: 1.2px solid #222; margin: 0 0 3px 0;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; vertical-align: top; padding: 0 4px;">
                    <div style="font-size: 8pt; font-weight: 800; color: #1a1a1a; text-transform: uppercase;">Consultant Pathologist</div>
                    <div style="font-size: 7pt; font-weight: 600; color: #333;">MBBS, DC Path</div>
                </td>
                <td style="width: 50%; vertical-align: top; text-align: right; padding: 0 4px;">
                    <div style="font-size: 8pt; font-weight: 800; color: #1a1a1a; text-transform: uppercase;">Lab Technician</div>
                    <div style="font-size: 7pt; font-weight: 600; color: #333;">MLT (PMF)</div>
                </td>
            </tr>
        </table>
        <div style="height: 18px;"></div>
        <div style="border: 1px solid #999; padding: 2px 5px; margin: 0; font-size: 5pt; color: #333; line-height: 1.3; text-align: center; font-weight: 600;">
            <strong>NOTE:</strong> All the tests are performed on the most advanced, highly sophisticated, appropriate, and state of the art instruments with highly sensitive chemicals under strict conditions and with all care and diligence. However, the above results are NOT the DIAGNOSIS and should be correlated with clinical findings, patient's history, signs and symptoms and other diagnostic tests. Lab to lab variation may occur. This document is NEVER challengeable at any PLACE/COURT and in any CONDITION.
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
