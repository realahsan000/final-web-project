<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab Report - {{ $labReport->report_number }}</title>
    <style>
        /* Base DOMPDF Styles */
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10pt;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Container */
        .container {
            width: 100%;
            margin: 0 auto;
        }

        /* Header Portion */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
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
            font-size: 16pt;
            font-weight: bold;
            color: #1e3a5f;
            margin: 0 0 5px 0;
        }
        .lab-address {
            font-size: 9pt;
            color: #666;
            margin: 0;
        }
        .report-title-badge {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            padding: 5px 15px;
            font-weight: bold;
            font-size: 11pt;
            border-radius: 4px;
        }

        /* Patient Info Block */
        .patient-info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .patient-info-table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
        }
        .label {
            font-size: 8pt;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
            display: block;
            margin-bottom: 2px;
        }
        .value {
            font-size: 10pt;
            font-weight: bold;
            color: #0f172a;
        }

        /* Grouped Tests Header */
        .test-group-header {
            background-color: #f1f5f9;
            color: #1e3a5f;
            padding: 6px 10px;
            font-weight: bold;
            font-size: 11pt;
            border-bottom: 2px solid #cbd5e1;
            margin-top: 15px;
        }

        /* Results Table */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .results-table th {
            background-color: transparent;
            color: #64748b;
            font-size: 8pt;
            text-transform: uppercase;
            text-align: left;
            padding: 6px 4px;
            border-bottom: 1px solid #cbd5e1;
        }
        .results-table td {
            padding: 6px 4px;
            border-bottom: 1px dotted #e2e8f0;
            font-size: 9.5pt;
        }
        .results-table tr:last-child td {
            border-bottom: none;
        }
        
        /* Column Alignments */
        .col-component { width: 35%; }
        .col-result { width: 15%; text-align: center; }
        .col-flag { width: 5%; text-align: center; }
        .col-unit { width: 15%; }
        .col-range { width: 30%; text-align: left; }

        .text-center { text-align: center !important; }

        /* Highlight Logic */
        .flag-high {
            color: #dc2626;
            font-weight: bold;
        }
        .flag-low {
            color: #2563eb;
            font-weight: bold;
        }
        .val-high {
            color: #dc2626;
            font-weight: bold;
        }
        .val-low {
            color: #2563eb;
            font-weight: bold;
        }
        
        /* Footer */
        .footer {
            position: absolute;
            bottom: 30px;
            width: 100%;
        }
        .footer-table {
            width: 100%;
            border-top: 1px solid #cbd5e1;
            padding-top: 10px;
        }
        .signature-line {
            width: 150px;
            border-bottom: 1px solid #000;
            margin-bottom: 5px;
        }
        .signature-text {
            font-size: 8pt;
            color: #64748b;
        }
        .qr-placeholder {
            width: 60px;
            height: 60px;
            border: 1px dashed #94a3b8;
            color: #94a3b8;
            font-size: 8pt;
            text-align: center;
            line-height: 60px;
        }
        .system-note {
            font-size: 7pt;
            color: #94a3b8;
            text-align: center;
            margin-top: 15px;
        }
        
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

<div class="container">

    <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td class="header-left">
                <h1 class="lab-name">Apex Diagnostic Laboratory</h1>
                <p class="lab-address">
                    123 Health Avenue, Medical District<br>
                    Phone: +1 800-555-0199 | Email: results@apexlab.com
                </p>
            </td>
            <td class="header-right">
                <div class="report-title-badge">LABORATORY REPORT</div>
                <div style="margin-top: 10px; font-size: 9pt;">
                    <strong>Printed On:</strong> {{ now()->format('d M Y, h:i A') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- Patient Section -->
    <table class="patient-info-table">
        <tr>
            <td style="width: 33%;">
                <span class="label">Patient Name</span>
                <span class="value">{{ $labReport->patient?->name }}</span>
            </td>
            <td style="width: 33%;">
                <span class="label">Age / Gender</span>
                <span class="value">{{ $labReport->patient?->age }} Y / {{ $labReport->patient?->gender }}</span>
            </td>
            <td style="width: 34%;">
                <span class="label">MR Number</span>
                <span class="value">{{ $labReport->patient?->mr_number }}</span>
            </td>
        </tr>
        <tr>
            <td>
                <span class="label">Sample ID / Report No</span>
                <span class="value">{{ $labReport->report_number }}</span>
            </td>
            <td>
                <span class="label">Referring Doctor</span>
                <span class="value">{{ $labReport->patient?->referring_doctor ?? 'Self' }}</span>
            </td>
            <td>
                <span class="label">Report Date</span>
                <span class="value">{{ $labReport->report_date?->format('d M Y') }}</span>
            </td>
        </tr>
    </table>

    <!-- Results Section Grouped by Test -->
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
                    <th class="col-component">Test Description</th>
                    <th class="col-result text-center">Result</th>
                    <th class="col-flag text-center">Flag</th>
                    <th class="col-unit">Unit</th>
                    <th class="col-range">Reference Range</th>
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
                        <td class="col-component">{{ $result->test_component_name }}</td>
                        <td class="col-result text-center {{ $valClass }}">
                            {{ $result->result_value }}
                        </td>
                        <td class="col-flag text-center">
                            @if($flag === 'H')
                                <span class="flag-high">H</span>
                            @elseif($flag === 'L')
                                <span class="flag-low">L</span>
                            @endif
                        </td>
                        <td class="col-unit">{{ $result->unit }}</td>
                        <td class="col-range">
                            @if($hasRange)
                                {{ $result->normal_range_min }} - {{ $result->normal_range_max }}
                            @else
                                {{ $result->normal_range ?? '-' }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <!-- Footer Section -->
    <div class="footer">
        <table class="footer-table">
            <tr>
                <td style="width: 30%; vertical-align: bottom;">
                    <!-- R25 QR Placeholder -->
                    <div class="qr-placeholder">QR Code</div>
                </td>
                <td style="width: 40%; text-align: center; vertical-align: bottom;">
                    <div class="system-note">
                        *** End of Report ***<br>
                        Generated electronically by {{ $labReport->creator?->name ?? 'System' }}.
                    </div>
                </td>
                <td style="width: 30%; text-align: right; vertical-align: bottom;">
                    <div class="signature-line" style="display:inline-block;"></div>
                    <div class="signature-text" style="margin-top: 5px;">Authorized Pathologist</div>
                </td>
            </tr>
        </table>
    </div>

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
