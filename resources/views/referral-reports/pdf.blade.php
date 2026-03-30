<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Referral Report - {{ $summary['type'] === 'overview' ? 'Overview' : $summary['doctor_name'] }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #1e3a8a;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #64748b;
        }
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .summary-box h3 {
            margin-top: 0;
            margin-bottom: 10px;
            color: #0f172a;
        }
        .filters {
            font-size: 11px;
            color: #475569;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
        }
        .text-right { text-align: right; }
        .footer {
            margin-top: 30px;
            font-size: 10px;
            color: #94a3b8;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('images/logo.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoData = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . pathinfo($logoPath, PATHINFO_EXTENSION) . ';base64,' . base64_encode($logoData);
        }
    @endphp
    <div class="header">
        @if($logoBase64)
            <img src="{{ $logoBase64 }}" style="height: 60px; max-width: 250px; object-fit: contain; margin-bottom: 5px;">
        @else
            <h1>Allied Clinical Lab</h1>
        @endif
        <h2 style="margin:0; font-size:18px; color:#1e3a8a;">Referral Report</h2>
        <p>Report Type: {{ $summary['type'] === 'overview' ? 'Aggregated Overview' : 'Doctor Detail — ' . $summary['doctor_name'] }}</p>
        <p>Generated on: {{ now()->format('Y-m-d H:i') }}</p>
    </div>

    <div class="filters">
        <strong>Filters Applied:</strong> 
        Date From: {{ $request->date_from ?: 'All time' }} | 
        Date To: {{ $request->date_to ?: 'All time' }} | 
        Status: {{ ucfirst($request->status) ?: 'All' }}
        @if($request->search)
        | Search: "{{ $request->search }}"
        @endif
    </div>

    <div class="summary-box">
        <h3>Report Summary</h3>
        <table style="border:none; margin:0;">
            <tr style="border:none;">
                @if($summary['type'] === 'detail')
                    <td style="border:none;"><strong>Total Patients:</strong> {{ $summary['total_referred'] }}</td>
                @endif
                <td style="border:none;"><strong>Total Revenue:</strong> Rs. {{ number_format($summary['total_revenue'], 2) }}</td>
                <td style="border:none;"><strong>Total Commission:</strong> Rs. {{ number_format($summary['total_comm'], 2) }}</td>
                @if($summary['type'] === 'detail')
                    <td style="border:none;"><strong>Paid:</strong> Rs. {{ number_format($summary['total_paid'], 2) }}</td>
                    <td style="border:none;"><strong>Pending:</strong> Rs. {{ number_format($summary['total_pending'], 2) }}</td>
                @endif
            </tr>
        </table>
    </div>

    @if($summary['type'] === 'overview')
        <table>
            <thead>
                <tr>
                    <th>Doctor Name</th>
                    <th class="text-right">Total Patients</th>
                    <th class="text-right">Total Revenue</th>
                    <th class="text-right">Total Commission</th>
                    <th class="text-right">Paid</th>
                    <th class="text-right">Pending</th>
                </tr>
            </thead>
            <tbody>
                @foreach($referrals as $row)
                    <tr>
                        <td>{{ $row->doctor->doctor_name ?? 'Unknown' }}</td>
                        <td class="text-right">{{ $row->total_patients }}</td>
                        <td class="text-right">Rs. {{ number_format($row->total_revenue, 2) }}</td>
                        <td class="text-right">Rs. {{ number_format($row->total_commission, 2) }}</td>
                        <td class="text-right">Rs. {{ number_format($row->paid_commission, 2) }}</td>
                        <td class="text-right">Rs. {{ number_format($row->pending_commission, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <table>
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>MR Number</th>
                    <th>Invoice No</th>
                    <th>Date</th>
                    <th class="text-right">Invoice Total</th>
                    <th class="text-right">Commission</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($commissions as $comm)
                    <tr>
                        <td>{{ $comm->patient->name ?? 'N/A' }}</td>
                        <td>{{ $comm->patient->mr_number ?? 'N/A' }}</td>
                        <td>{{ $comm->invoice->invoice_number ?? 'N/A' }}</td>
                        <td>{{ $comm->created_at->format('Y-m-d') }}</td>
                        <td class="text-right">Rs. {{ number_format($comm->invoice_amount, 2) }}</td>
                        <td class="text-right">Rs. {{ number_format($comm->commission_amount, 2) }}</td>
                        <td>{{ ucfirst($comm->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Confidential Document | Laboratory Management System | Page 1
    </div>

</body>
</html>
