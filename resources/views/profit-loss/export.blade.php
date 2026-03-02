<!DOCTYPE html>
<html>
<head>
    <title>Income Statement - {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; padding: 40px; color: #1e293b; font-size: 14px; }
        .header { text-align: center; margin-bottom: 32px; border-bottom: 2px solid #1e293b; padding-bottom: 16px; }
        .header h1 { font-size: 22px; margin-bottom: 4px; }
        .header p { color: #64748b; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th { text-align: left; padding: 10px 8px; background: #f1f5f9; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .total-row td { font-weight: bold; border-top: 2px solid #1e293b; border-bottom: 2px solid #1e293b; background: #f8fafc; }
        .amount { text-align: right; font-variant-numeric: tabular-nums; }
        .positive { color: #16a34a; }
        .negative { color: #dc2626; }
        .footer { margin-top: 48px; text-align: center; font-size: 11px; color: #94a3b8; }
        @media print { body { padding: 20px; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h1>INCOME STATEMENT</h1>
        <p>Laboratory Management System</p>
        <p>Period: {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('F d, Y') }}</p>
    </div>

    <!-- Revenue Section -->
    <table>
        <thead><tr><th colspan="2">Revenue</th></tr></thead>
        <tbody>
            <tr>
                <td>Gross Revenue ({{ $statement['total_invoices'] }} Invoices)</td>
                <td class="amount">₨ {{ number_format($statement['gross_revenue'], 2) }}</td>
            </tr>
            <tr>
                <td>Less: Discounts Given</td>
                <td class="amount negative">(₨ {{ number_format($statement['total_discounts'], 2) }})</td>
            </tr>
            <tr class="total-row">
                <td>Net Revenue</td>
                <td class="amount positive">₨ {{ number_format($statement['net_revenue'], 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Expenses Section -->
    <table>
        <thead><tr><th colspan="2">Operating Expenses</th></tr></thead>
        <tbody>
            @forelse($expenseBreakdown as $cat)
                <tr>
                    <td>{{ $cat['category_name'] }}</td>
                    <td class="amount">₨ {{ number_format($cat['total'], 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="2" style="text-align:center; color:#94a3b8;">No expenses recorded.</td></tr>
            @endforelse
            <tr class="total-row">
                <td>Total Operating Expenses</td>
                <td class="amount negative">₨ {{ number_format($statement['total_expenses'], 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Profit Section -->
    <table>
        <thead><tr><th colspan="2">Profit Summary</th></tr></thead>
        <tbody>
            <tr class="total-row">
                <td>Gross Profit (Revenue − Expenses)</td>
                <td class="amount {{ $statement['gross_profit'] >= 0 ? 'positive' : 'negative' }}">
                    ₨ {{ number_format($statement['gross_profit'], 2) }}
                </td>
            </tr>
            <tr>
                <td>Net Cash Profit (Collected − Expenses)</td>
                <td class="amount {{ $statement['net_profit'] >= 0 ? 'positive' : 'negative' }}">
                    ₨ {{ number_format($statement['net_profit'], 2) }}
                </td>
            </tr>
            <tr>
                <td>Profit Margin</td>
                <td class="amount">{{ $statement['profit_margin'] }}%</td>
            </tr>
        </tbody>
    </table>

    <!-- Collections -->
    <table>
        <thead><tr><th colspan="2">Collections Summary</th></tr></thead>
        <tbody>
            <tr><td>Cash</td><td class="amount">₨ {{ number_format($statement['cash_collected'], 2) }}</td></tr>
            <tr><td>Card</td><td class="amount">₨ {{ number_format($statement['card_collected'], 2) }}</td></tr>
            <tr><td>Online</td><td class="amount">₨ {{ number_format($statement['online_collected'], 2) }}</td></tr>
            <tr class="total-row"><td>Total Collected</td><td class="amount">₨ {{ number_format($statement['total_collected'], 2) }}</td></tr>
            <tr><td>Pending Receivables</td><td class="amount negative">₨ {{ number_format($statement['pending_receivables'], 2) }}</td></tr>
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ \Carbon\Carbon::now()->format('F d, Y \\a\\t h:i A') }} | Lab Management System
    </div>
</body>
</html>
