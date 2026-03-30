<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Commission Receipt - {{ $doctor->doctor_name }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.4; font-size: 13px; }
        .header { text-align: center; border-bottom: 2px solid #0d9488; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #0d9488; margin: 0; font-size: 28px; }
        .header p { margin: 5px 0 0 0; color: #666; font-size: 14px; }
        
        .receipt-info { margin-bottom: 30px; display: table; width: 100%; }
        .info-box { display: table-cell; width: 50%; vertical-align: top; }
        
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .summary-table th { background: #f8fafc; text-align: left; padding: 12px; border-bottom: 2px solid #e2e8f0; }
        .summary-table td { padding: 12px; border-bottom: 1px solid #f1f5f9; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 11px; }
        .data-table th { background: #f8fafc; text-align: left; padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .data-table td { padding: 8px; border-bottom: 1px solid #f1f5f9; }
        
        .total-row { background: #f8fafc; font-weight: bold; }
        .total-row td { border-top: 2px solid #e2e8f0; font-size: 14px; color: #0d9488; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 11px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 20px; }
        .signature { margin-top: 80px; display: table; width: 100%; }
        .sig-box { display: table-cell; width: 50%; text-align: center; }
        .sig-line { border-top: 1px solid #333; width: 150px; margin: 0 auto 10px auto; }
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
            <img src="{{ $logoBase64 }}" style="height: 80px; max-width: 300px; object-fit: contain; margin-bottom: 10px;">
        @else
            <h1>ALLIED CLINICAL LAB</h1>
        @endif
        <p>Opposite Gulab Devi Hospital, Ferozpur Road, Lahore</p>
        <p>Phone: 042-35913333 | Email: info@alliedclinicallab.com</p>
    </div>

    <div class="receipt-info">
        <div class="info-box">
            <h3 style="margin:0 0 10px 0;color:#0d9488">DOCTOR DETAILS</h3>
            <strong>Name:</strong> {{ $doctor->doctor_name }}<br>
            <strong>Phone:</strong> {{ $doctor->phone ?? 'N/A' }}<br>
            <strong>Type:</strong> {{ ucfirst($doctor->commission_type) }} ({{ $doctor->commission_value }}{{ $doctor->commission_type == 'percentage' ? '%' : ' Rs' }})
        </div>
        <div class="info-box" style="text-align:right">
            <h3 style="margin:0 0 10px 0;color:#0d9488">RECEIPT DETAILS</h3>
            <strong>Date:</strong> {{ date('d M Y') }}<br>
            <strong>Period:</strong> {{ $summary['date_range'] }}<br>
            <strong>Status:</strong> Ledger Summary
        </div>
    </div>

    <h3 style="color:#0d9488;border-bottom:1px solid #e2e8f0;padding-bottom:5px">PATIENT LEDGER</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Patient Name</th>
                <th>Invoice #</th>
                <th style="text-align:right">Invoice Amount</th>
                <th style="text-align:right">Commission</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commissions as $comm)
                <tr>
                    <td>{{ $comm->created_at->format('d/m/Y') }}</td>
                    <td>{{ $comm->patient->name ?? '—' }}</td>
                    <td>{{ $comm->invoice->invoice_number ?? '—' }}</td>
                    <td style="text-align:right">Rs. {{ number_format($comm->invoice_amount, 0) }}</td>
                    <td style="text-align:right">Rs. {{ number_format($comm->commission_amount, 0) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" style="text-align:right">TOTAL SUMMARY</td>
                <td style="text-align:right">Rs. {{ number_format($summary['total_invoice_amount'], 0) }}</td>
                <td style="text-align:right">Rs. {{ number_format($summary['total_commission'], 0) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="signature">
        <div class="sig-box">
            <div class="sig-line"></div>
            Manager Signature
        </div>
        <div class="sig-box">
            <div class="sig-line"></div>
            Doctor Signature
        </div>
    </div>

    <div class="footer">
        This is a computer-generated statement and does not require a physical stamp.<br>
        &copy; {{ date('Y') }} Allied Clinical Lab. All Rights Reserved.
    </div>
</body>
</html>
