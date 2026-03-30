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
            line-height: 1.4;
            position: relative;
            min-height: 100%;
        }

        /* ── Page Wrapper ──────────────────────────────── */
        .page-wrapper {
            width: 100%;
            min-height: 100%;
            padding: 0 25px;
            position: relative;
            padding-bottom: 15px;
        }

        /* ── Header space (pre-printed on pad) ──────────── */
        .header-spacer {
            height: 100px; /* space for pre-printed header on pad */
        }

        /* ── Patient Info ───────────────────────────────── */
        .patient-info-section {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 10px;
        }
        .patient-info-section td {
            vertical-align: top;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 3px 0;
            font-size: 9pt;
            vertical-align: top;
        }
        .info-label {
            font-weight: 700;
            color: #333;
            white-space: nowrap;
            width: 130px;
        }
        .info-value {
            font-weight: 600;
            color: #000;
        }
        .info-value-name {
            font-weight: 800;
            color: #000;
            text-transform: uppercase;
            font-size: 10pt;
        }
        .info-separator {
            border-top: 1.5px solid #1a1a1a;
            margin: 10px 0 8px 0;
        }

        /* ── QR Code Area ──────────────────────────────── */
        .qr-area {
            text-align: right;
            vertical-align: top;
        }
        .qr-box {
            width: 75px;
            height: 75px;
            border: 1.5px solid #333;
            padding: 3px;
            border-radius: 4px;
            background: #fff;
            overflow: hidden;
            display: inline-block;
        }
        .qr-label {
            font-size: 6.5pt;
            color: #666;
            text-align: center;
            margin-top: 2px;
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

        /* ── Report Title ──────────────────────────────── */
        .report-title {
            text-align: center;
            font-size: 14pt;
            font-weight: 800;
            color: #1a1a1a;
            padding: 8px 0 5px 0;
            border-bottom: 2px solid #1a1a1a;
            border-top: 1px solid #ccc;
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
        .col-test { width: 25%; text-align: left; }
        .col-result { width: 12%; text-align: center; font-weight: 700; }
        .col-flag { width: 4%; text-align: center; }
        .col-unit { width: 10%; text-align: left; }
        .col-ref { width: 49%; text-align: left; }

        /* Result flags */
        .flag-high { color: #cc0000; font-weight: 800; }
        .flag-low  { color: #0033cc; font-weight: 800; }
        .val-high  { color: #cc0000; font-weight: 800; }
        .val-low   { color: #0033cc; font-weight: 800; }

        /* ── Footer space (pre-printed on pad) ──────────── */
        .footer-spacer {
            height: 60px; /* space for pre-printed footer on pad */
        }

        /* ── Print-specific ─────────────────────────────── */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            @page {
                margin: 10mm 12mm;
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
        $regDate = $patient?->registration_date ?? $labReport->created_at;
        $reportDate = $labReport->report_date ?? $labReport->created_at;
        $refDoctor = $patient?->doctor?->doctor_name ?? $patient?->referring_doctor ?? '—';

        $totalDue = $patient ?
            $patient->invoices()
                ->where('status', '!=', 'Paid')
                ->get()
                ->sum(fn($i) => $i->total_amount - $i->paid_amount) : 0;
    @endphp

    <div class="page-wrapper">

        <!-- ═══════════ HEADER SPACE (pre-printed on pad) ═══════════ -->
        <div class="header-spacer"></div>

        <!-- ═══════════ DUE AMOUNT CAUTION ═══════════ -->
        @if($totalDue > 0)
        <div class="due-caution">
            <h2>⚠ CAUTION: PAYMENT PENDING</h2>
            <p>Total Outstanding Balance: ₨ {{ number_format($totalDue, 2) }}</p>
        </div>
        @endif

        <!-- ═══════════ PATIENT INFORMATION ═══════════ -->
        <div class="info-separator"></div>
        <table class="patient-info-section">
            <tr>
                <!-- Left Column -->
                <td style="width: 50%; padding-right: 15px;">
                    <table class="info-table">
                        <tr>
                            <td class="info-label">Medical Record #</td>
                            <td>: &nbsp;<span class="info-value">{{ $patient?->mr_number ?? '—' }} ({{ $labReport->report_number }})</span></td>
                        </tr>
                        <tr>
                            <td class="info-label">Patient Name</td>
                            <td>: &nbsp;<span class="info-value-name">{{ $patient && $patient->gender === 'Male' ? 'Mr. ' : ($patient && $patient->gender === 'Female' ? 'Ms. ' : '') }}{{ $patient?->name ?? '—' }}</span></td>
                        </tr>
                        <tr>
                            <td class="info-label">Specimen ID</td>
                            <td>: &nbsp;<span class="info-value">{{ $labReport->specimen_id ?? '—' }}</span></td>
                        </tr>
                        <tr>
                            <td class="info-label">Specimen</td>
                            <td>
                                @php
                                    $src = $patient?->sample_source ?? 'Collected at Lab';
                                    $map = [
                                        'Sample from Allied Lahore Lab' => 'Collected at Lab',
                                        'Sample from Allied Clinical Lab' => 'Collected at Lab',
                                        'Collected At Lab' => 'Collected at Lab',
                                        'Sample brought from Home' => 'Collected at Home',
                                        'Collected At Home' => 'Collected at Home',
                                        'Sample brought from Hospital' => 'From Hospital',
                                        'Sample came from outside the lab' => 'Outside Referral Sample',
                                        'Outside Referral Sample' => 'Outside Referral Sample',
                                    ];
                                    $display = $map[$src] ?? $src;
                                @endphp
                                : &nbsp;<span class="info-value">{{ $display }}</span>
                            </td>
                        </tr>
                    </table>
                </td>

                <!-- Right Column -->
                <td style="width: 50%; padding-left: 15px; border-left: 1px solid #ccc;">
                    <table class="info-table">
                        <tr>
                            <td class="info-label">Age / Gender</td>
                            <td>: &nbsp;<span class="info-value">{{ $patient?->age ?? '—' }}Y / {{ $patient?->gender ?? '—' }}</span></td>
                        </tr>
                        <tr>
                            <td class="info-label">Receptionist</td>
                            <td>: &nbsp;<span class="info-value">{{ strtoupper($labReport->creator?->name ?? 'Receptionist') }}</span></td>
                        </tr>
                        <tr>
                            <td class="info-label">Requesting Physician</td>
                            <td>: &nbsp;<span class="info-value">{{ strtoupper($refDoctor) }}</span></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="padding-top: 5px;">
                                <table style="width: 100%; border-collapse: collapse; margin-top: 5px; border-top: 1px solid #eee; padding-top: 5px;">
                                    <tr>
                                        <td style="font-weight: 700; font-size: 8pt; width: 100px;">Requested On</td>
                                        <td style="font-size: 8pt;">: {{ $labReport->requested_on?->format('d-M-Y h:i A') ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight: 700; font-size: 8pt;">Collected On</td>
                                        <td style="font-size: 8pt;">: {{ $labReport->collected_on?->format('d-M-Y h:i A') ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight: 700; font-size: 8pt;">Reported On</td>
                                        <td style="font-size: 8pt;">: {{ $labReport->reported_on?->format('d-M-Y h:i A') ?? '—' }}</td>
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
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <!-- ═══════════ ACCREDITATION NOTE ═══════════ -->
        <div style="font-size: 7.5pt; color: #666; padding: 6px 0 4px 0; margin-top: 15px;">
            * &nbsp;Tests performed under strict quality control system
        </div>

    </div><!-- end .page-wrapper -->

    <!-- ═══════════ FOOTER SPACE (pre-printed on pad) ═══════════ -->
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
