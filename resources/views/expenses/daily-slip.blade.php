<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Expense Slip — {{ $date->format('d M Y') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; color:#1e293b; background:#fff; padding:20px; font-size:13px; }
        .slip-container { max-width:800px; margin:0 auto; }

        /* Header */
        .slip-header { text-align:center; margin-bottom:24px; padding-bottom:16px; border-bottom:3px double #1e40af; }
        .slip-header h1 { font-size:22px; font-weight:800; color:#1e40af; letter-spacing:1px; }
        .slip-header p { color:#64748b; font-size:14px; margin-top:4px; }
        .slip-date { margin-top:8px; font-size:16px; font-weight:700; color:#334155; }

        /* Summary Row */
        .summary-row { display:flex; gap:20px; margin-bottom:24px; }
        .summary-box { flex:1; padding:16px 20px; border-radius:10px; text-align:center; }
        .summary-sales { background:#ecfdf5; border:2px solid #a7f3d0; }
        .summary-expenses { background:#fff1f2; border:2px solid #fecdd3; }
        .summary-net { background:#eff6ff; border:2px solid #bfdbfe; }
        .summary-box .s-label { font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; }
        .summary-box .s-value { font-size:24px; font-weight:800; margin-top:4px; }
        .summary-sales .s-value { color:#059669; }
        .summary-expenses .s-value { color:#dc2626; }
        .summary-net .s-value { color:#2563eb; }

        /* Section */
        .section { margin-bottom:24px; }
        .section-title { font-size:15px; font-weight:800; color:#fff; padding:10px 16px; border-radius:8px 8px 0 0; display:flex; align-items:center; gap:8px; }
        .section-lab { background:linear-gradient(135deg,#3b82f6,#2563eb); }
        .section-external { background:linear-gradient(135deg,#f59e0b,#d97706); }
        .section-supplier { background:linear-gradient(135deg,#8b5cf6,#7c3aed); }

        /* Table */
        table { width:100%; border-collapse:collapse; }
        thead th { background:#f8fafc; border:1px solid #e2e8f0; padding:8px 12px; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; color:#475569; text-align:left; }
        tbody td { border:1px solid #e2e8f0; padding:8px 12px; font-size:13px; }
        tbody tr:nth-child(even) { background:#f8fafc; }
        .td-amount { text-align:right; font-weight:700; color:#dc2626; }
        .subtotal-row { background:#f1f5f9 !important; }
        .subtotal-row td { font-weight:700; color:#1e293b; border-top:2px solid #cbd5e1; }

        /* Footer */
        .slip-footer { margin-top:32px; padding-top:16px; border-top:2px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; }
        .signature-area { width:200px; text-align:center; }
        .signature-line { border-top:1px solid #94a3b8; margin-top:40px; padding-top:4px; color:#64748b; font-size:12px; }

        .no-print { margin-bottom:20px; text-align:center; }
        .print-btn { background:linear-gradient(135deg,#3b82f6,#2563eb); color:#fff; border:none; padding:12px 32px; border-radius:8px; font-weight:700; font-size:14px; cursor:pointer; }
        .print-btn:hover { transform:scale(1.02); }

        @media print {
            .no-print { display:none !important; }
            body { padding:0; font-size:11px; }
            .summary-box .s-value { font-size:18px; }
            .slip-header h1 { font-size:18px; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="print-btn" onclick="window.print()">🖨 Print Expense Slip</button>
    </div>

    <div class="slip-container">
        {{-- Header --}}
        @php
            $logoPath = public_path('images/logo.png');
            $logoBase64 = '';
            if (file_exists($logoPath)) {
                $logoData = file_get_contents($logoPath);
                $logoBase64 = 'data:image/' . pathinfo($logoPath, PATHINFO_EXTENSION) . ';base64,' . base64_encode($logoData);
            }
        @endphp
        <div class="slip-header">
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" style="height: 60px; max-width: 250px; object-fit: contain; margin-bottom: 5px;">
            @else
                <h1>ALLIED CLINICAL LAB</h1>
            @endif
            <p>Daily Expense Report</p>
            <div class="slip-date">{{ $date->format('l, d F Y') }}</div>
        </div>

        {{-- Summary --}}
        <div class="summary-row">
            <div class="summary-box summary-sales">
                <div class="s-label">Today's Sales</div>
                <div class="s-value">₨ {{ number_format($todaySales) }}</div>
            </div>
            <div class="summary-box summary-expenses">
                <div class="s-label">Total Expenses</div>
                <div class="s-value">₨ {{ number_format($totalExpenses) }}</div>
            </div>
            <div class="summary-box summary-net">
                <div class="s-label">Net {{ $todaySales - $totalExpenses >= 0 ? 'Profit' : 'Loss' }}</div>
                <div class="s-value">₨ {{ number_format(abs($todaySales - $totalExpenses)) }}</div>
            </div>
        </div>

        {{-- Lab Expenses --}}
        @if($labExpenses->count())
        <div class="section">
            <div class="section-title section-lab">🔬 Lab Expenses ({{ $labExpenses->count() }} items)</div>
            <table>
                <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Payment</th><th>Vendor</th><th style="text-align:right">Amount</th></tr></thead>
                <tbody>
                    @foreach($labExpenses as $i => $exp)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $exp->title }}</strong>@if($exp->description)<br><small style="color:#64748b">{{ \Illuminate\Support\Str::limit($exp->description, 50) }}</small>@endif</td>
                        <td>{{ $exp->category?->name }}</td>
                        <td>{{ $exp->payment_method }}</td>
                        <td>{{ $exp->vendor ?? '—' }}</td>
                        <td class="td-amount">₨ {{ number_format($exp->amount) }}</td>
                    </tr>
                    @endforeach
                    <tr class="subtotal-row"><td colspan="5" style="text-align:right">Lab Expenses Subtotal</td><td class="td-amount">₨ {{ number_format($labExpenses->sum('amount')) }}</td></tr>
                </tbody>
            </table>
        </div>
        @endif

        {{-- External Expenses --}}
        @if($externalExpenses->count())
        <div class="section">
            <div class="section-title section-external">🏢 External Expenses ({{ $externalExpenses->count() }} items)</div>
            <table>
                <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Payment</th><th>Vendor</th><th style="text-align:right">Amount</th></tr></thead>
                <tbody>
                    @foreach($externalExpenses as $i => $exp)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $exp->title }}</strong>@if($exp->description)<br><small style="color:#64748b">{{ \Illuminate\Support\Str::limit($exp->description, 50) }}</small>@endif</td>
                        <td>{{ $exp->category?->name }}</td>
                        <td>{{ $exp->payment_method }}</td>
                        <td>{{ $exp->vendor ?? '—' }}</td>
                        <td class="td-amount">₨ {{ number_format($exp->amount) }}</td>
                    </tr>
                    @endforeach
                    <tr class="subtotal-row"><td colspan="5" style="text-align:right">External Expenses Subtotal</td><td class="td-amount">₨ {{ number_format($externalExpenses->sum('amount')) }}</td></tr>
                </tbody>
            </table>
        </div>
        @endif

        {{-- Supplier Payments --}}
        @if($supplierPayments->count())
        <div class="section">
            <div class="section-title section-supplier">🚚 Supplier / Salesman Payments ({{ $supplierPayments->count() }} items)</div>
            <table>
                <thead><tr><th>#</th><th>Title</th><th>Description</th><th>Payment</th><th>Vendor</th><th style="text-align:right">Amount</th></tr></thead>
                <tbody>
                    @foreach($supplierPayments as $i => $exp)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $exp->title }}</strong></td>
                        <td style="font-size:12px;color:#64748b">{{ \Illuminate\Support\Str::limit($exp->description, 50) }}</td>
                        <td>{{ $exp->payment_method }}</td>
                        <td>{{ $exp->vendor ?? '—' }}</td>
                        <td class="td-amount">₨ {{ number_format($exp->amount) }}</td>
                    </tr>
                    @endforeach
                    <tr class="subtotal-row"><td colspan="5" style="text-align:right">Supplier Payments Subtotal</td><td class="td-amount">₨ {{ number_format($supplierPayments->sum('amount')) }}</td></tr>
                </tbody>
            </table>
        </div>
        @endif

        @if($labExpenses->count() == 0 && $externalExpenses->count() == 0 && $supplierPayments->count() == 0)
        <div style="text-align:center;padding:48px;color:#94a3b8">
            <h3>No expenses recorded today</h3>
        </div>
        @endif

        {{-- Grand Total --}}
        <div style="background:linear-gradient(135deg,#1e293b,#334155);color:#fff;padding:16px 24px;border-radius:10px;display:flex;justify-content:space-between;align-items:center;margin-top:16px">
            <span style="font-size:16px;font-weight:700;text-transform:uppercase;letter-spacing:1px">Grand Total Expenses</span>
            <span style="font-size:28px;font-weight:800">₨ {{ number_format($totalExpenses) }}</span>
        </div>

        {{-- Footer --}}
        <div class="slip-footer">
            <div>
                <div style="font-size:11px;color:#94a3b8">Generated on {{ now()->format('d M Y, h:i A') }}</div>
                <div style="font-size:11px;color:#94a3b8">Printed by: {{ auth()->user()->name }}</div>
            </div>
            <div class="signature-area">
                <div class="signature-line">Authorized Signature</div>
            </div>
        </div>
    </div>
</body>
</html>
