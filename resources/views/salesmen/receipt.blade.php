<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt — {{ $payment->salesman->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; padding: 20px; color: #1e293b; }
        .receipt { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); overflow: hidden; }
        .receipt-header { background: linear-gradient(135deg, #10b981, #059669); color: #fff; padding: 32px; text-align: center; }
        .receipt-header h1 { font-size: 24px; font-weight: 800; margin-bottom: 4px; }
        .receipt-header p { font-size: 14px; opacity: 0.9; }
        .receipt-body { padding: 32px; }
        .receipt-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
        .receipt-row:last-child { border-bottom: none; }
        .receipt-label { color: #64748b; font-weight: 500; font-size: 14px; }
        .receipt-value { font-weight: 600; color: #1e293b; font-size: 14px; text-align: right; }
        .receipt-amount { background: #f0fdf4; border: 2px solid #bbf7d0; border-radius: 12px; padding: 20px; text-align: center; margin: 20px 0; }
        .receipt-amount .label { font-size: 12px; color: #059669; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; }
        .receipt-amount .value { font-size: 36px; font-weight: 800; color: #059669; margin-top: 4px; }
        .receipt-due { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 12px 16px; text-align: center; margin-top: 16px; }
        .receipt-due .label { font-size: 12px; color: #dc2626; font-weight: 600; }
        .receipt-due .value { font-size: 20px; font-weight: 800; color: #dc2626; }
        .receipt-footer { padding: 24px 32px; background: #f8fafc; border-top: 1px solid #e2e8f0; text-align: center; font-size: 12px; color: #94a3b8; }
        .print-btn { display: block; max-width: 200px; margin: 20px auto; padding: 12px 24px; background: #3b82f6; color: #fff; border: none; border-radius: 8px; font-weight: 600; font-size: 15px; cursor: pointer; text-align: center; }
        @media print {
            body { background: #fff; padding: 0; }
            .receipt { box-shadow: none; border-radius: 0; }
            .print-btn, .back-btn { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <h1>Payment Receipt</h1>
            <p>Lab Management System</p>
        </div>
        <div class="receipt-body">
            <div class="receipt-row">
                <span class="receipt-label">Receipt #</span>
                <span class="receipt-value">PAY-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Date</span>
                <span class="receipt-value">{{ $payment->payment_date->format('d M, Y') }}</span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Salesman</span>
                <span class="receipt-value">{{ $payment->salesman->name }}</span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Company</span>
                <span class="receipt-value">{{ $payment->salesman->company_name ?? '—' }}</span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Phone</span>
                <span class="receipt-value">{{ $payment->salesman->phone ?? '—' }}</span>
            </div>
            <div class="receipt-row">
                <span class="receipt-label">Payment Method</span>
                <span class="receipt-value">{{ $payment->payment_method }}</span>
            </div>
            @if($payment->reference_number)
            <div class="receipt-row">
                <span class="receipt-label">Reference #</span>
                <span class="receipt-value">{{ $payment->reference_number }}</span>
            </div>
            @endif
            @if($payment->notes)
            <div class="receipt-row">
                <span class="receipt-label">Notes</span>
                <span class="receipt-value">{{ $payment->notes }}</span>
            </div>
            @endif

            <div class="receipt-amount">
                <div class="label">Amount Paid</div>
                <div class="value">₨ {{ number_format($payment->amount) }}</div>
            </div>

            <div class="receipt-due">
                <div class="label">Remaining Due Balance</div>
                <div class="value">₨ {{ number_format($payment->salesman->total_due) }}</div>
            </div>

            <div class="receipt-row" style="margin-top:16px">
                <span class="receipt-label">Recorded By</span>
                <span class="receipt-value">{{ $payment->recordedBy->name ?? 'System' }}</span>
            </div>
        </div>
        <div class="receipt-footer">
            Generated on {{ now()->format('d M, Y h:i A') }} · Lab Management System
        </div>
    </div>
    <button class="print-btn" onclick="window.print()">🖨 Print Receipt</button>
    <a href="{{ route('admin.salesmen.ledger') }}" class="back-btn" style="display:block;text-align:center;margin:12px auto;color:#6366f1;font-size:14px;font-weight:600;text-decoration:none">← Back to Ledger</a>
</body>
</html>
