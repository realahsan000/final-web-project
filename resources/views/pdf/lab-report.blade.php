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
            line-height: 1.35;
            position: relative;
            min-height: 100%;
            margin: 0 !important;
        }

        /* ── Page Wrapper ──────────────────────────────── */
        .page-wrapper {
            width: 100%;
            min-height: 100%;
            padding: 0;
            position: relative;
            padding-bottom: 15px;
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
            color: #1a1a1a;
            padding: 10px 0 6px 0;
            margin-bottom: 2px;
            letter-spacing: 2px;
            text-transform: uppercase;
            border-bottom: 1px solid #999;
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
            background-color: #f5f5f5;
            color: #333;
            font-size: 8pt;
            font-weight: 700;
            text-transform: capitalize;
            padding: 4px 4px;
            border-bottom: 1.5px solid #666;
            border-top: 1px solid #999;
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

        /* ── Footer space ──────────────────────────────── */
        .footer-spacer {
            height: 60px;
        }

        /* ── Accreditation ─────────────────────────────── */
        .accreditation-note {
            font-size: 7.5pt;
            color: #666;
            padding: 6px 0 4px 0;
            margin-top: 15px;
        }

        /* ── Results Border Box ────────────────────────── */
        .results-border-box {
            border: 2px solid #333;
            padding: 0 2px 10px 2px;
            margin-top: 2px;
        }



        /* ── Print-specific ─────────────────────────────── */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            @page {
                margin: 2mm 2mm;
                size: A4;
            }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    @php
        $patient = $labReport->patient;
        $visit = $labReport->visit;
        $groupedResults = $labReport->results?->groupBy('test_id');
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
    @endphp

    <div class="page-wrapper">

        <!-- ═══════════ HEADER LOGO ═══════════ -->
        <div class="report-header" style="text-align: center; margin-bottom: 5px; padding-top: 10px;">
            <img src="{{ public_path('images/logo.png') }}" style="max-height: 85px; width: auto;" alt="Allied Lab">
        </div>

        <!-- ═══════════ LABORATORY REPORT TITLE ═══════════ -->
        <div class="report-main-title">Laboratory Report</div>

        <!-- ═══════════ DUE AMOUNT CAUTION ═══════════ -->
        @if($totalDue > 0)
        <div class="due-caution">
            <h2>⚠ CAUTION: PAYMENT PENDING</h2>
            <p>Total Outstanding Balance: ₨ {{ number_format($totalDue, 2) }}</p>
        </div>
        @endif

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



        <!-- ═══════════ REPORT CATEGORY TITLE ═══════════ -->
        @php
            $firstResult = $labReport->results?->first();
            $categoryName = $firstResult?->test?->category?->name ?? 'LABORATORY';
        @endphp
        <div class="results-border-box">
        <div class="report-title">{{ strtoupper($categoryName) }}</div>

        <!-- ═══════════ RESULTS TABLE HEADER ═══════════ -->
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
        @endforeach

        <!-- ═══════════ ACCREDITATION NOTE ═══════════ -->
        <div class="accreditation-note">
            * &nbsp;Tests performed under strict quality control system
        </div>
        </div><!-- end .results-border-box -->

    </div><!-- end .page-wrapper -->

    <!-- ═══════════ FOOTER SPACE ═══════════ -->
    <div class="footer-spacer"></div>


@if(isset($forPrint) && $forPrint)
<script>
    window.onload = function() {
        window.print();
    }
</script>
@endif

</body>
</html>
