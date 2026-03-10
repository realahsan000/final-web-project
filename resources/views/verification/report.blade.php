<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Verification — Apex Diagnostic Laboratory</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #334155;
        }

        .verification-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            max-width: 560px;
            width: 100%;
            overflow: hidden;
        }

        .verification-header {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            padding: 32px 28px;
            text-align: center;
            color: #ffffff;
        }

        .verified-icon {
            width: 72px;
            height: 72px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .verified-icon svg {
            width: 40px;
            height: 40px;
            stroke: #ffffff;
        }

        .verification-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .verification-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .verification-body {
            padding: 28px;
        }

        .info-group {
            margin-bottom: 20px;
        }

        .info-group:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .divider {
            height: 1px;
            background: #e2e8f0;
            margin: 20px 0;
        }

        .tests-section h3 {
            font-size: 14px;
            font-weight: 700;
            color: #1e3a5f;
            margin-bottom: 12px;
        }

        .test-list {
            list-style: none;
            padding: 0;
        }

        .test-list li {
            padding: 8px 12px;
            background: #f8fafc;
            border-radius: 6px;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 500;
            color: #334155;
            border-left: 3px solid #2563eb;
        }

        .verification-footer {
            background: #f8fafc;
            padding: 16px 28px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }

        .verification-footer p {
            font-size: 12px;
            color: #94a3b8;
        }

        .lab-stamp {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #1e40af;
            margin-top: 12px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .verified-timestamp {
            font-size: 12px;
            color: #64748b;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="verification-card">
        <div class="verification-header">
            <div class="verified-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <h1>Report Verified</h1>
            <p>This laboratory report is authentic and has been verified.</p>
        </div>

        <div class="verification-body">
            <div class="info-grid">
                <div class="info-group">
                    <div class="info-label">Report Number</div>
                    <div class="info-value">{{ $report->report_number }}</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-badge">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            VERIFIED
                        </span>
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            <div class="info-grid">
                <div class="info-group">
                    <div class="info-label">Patient Name</div>
                    <div class="info-value">{{ $report->patient?->name ?? '—' }}</div>
                </div>
                <div class="info-group">
                    <div class="info-label">Report Date</div>
                    <div class="info-value">{{ $report->report_date?->format('d M Y') }}</div>
                </div>
            </div>

            @if($type === 'report' && $report->doctor)
                <div class="info-group" style="margin-top: 16px;">
                    <div class="info-label">Referring Doctor</div>
                    <div class="info-value">{{ $report->doctor->name }}</div>
                </div>
            @endif

            <div class="divider"></div>

            <div class="tests-section">
                <h3>Test(s) Performed</h3>
                <ul class="test-list">
                    @if($type === 'report')
                        @foreach($report->reportTests as $rt)
                            <li>{{ $rt->test?->name ?? 'Unknown Test' }}</li>
                        @endforeach
                    @else
                        @php
                            $uniqueTests = $report->results->pluck('test')->unique('id');
                        @endphp
                        @foreach($uniqueTests as $test)
                            <li>{{ $test?->name ?? 'Unknown Test' }}</li>
                        @endforeach
                    @endif
                </ul>
            </div>

            <div class="divider"></div>

            <div style="text-align: center;">
                <div class="lab-stamp">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6v11l-3 3-3-3V3z"/><path d="M6 21h12"/></svg>
                    Apex Diagnostic Laboratory
                </div>

                @if($report->verified_at)
                    <div class="verified-timestamp">
                        First verified on {{ $report->verified_at->format('d M Y, h:i A') }}
                    </div>
                @endif
            </div>
        </div>

        <div class="verification-footer">
            <p>This verification confirms that the report was issued by Apex Diagnostic Laboratory.<br>
            For questions, contact: +1 800-555-0199 | results@apexlab.com</p>
        </div>
    </div>
</body>
</html>
