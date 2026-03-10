<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Failed — Apex Diagnostic Laboratory</title>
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
            max-width: 480px;
            width: 100%;
            overflow: hidden;
        }

        .verification-header {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            padding: 32px 28px;
            text-align: center;
            color: #ffffff;
        }

        .error-icon {
            width: 72px;
            height: 72px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .error-icon svg {
            width: 40px;
            height: 40px;
            stroke: #ffffff;
        }

        .verification-header h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .verification-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .verification-body {
            padding: 32px 28px;
            text-align: center;
        }

        .verification-body h2 {
            font-size: 18px;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .verification-body p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .contact-info {
            margin-top: 20px;
            padding: 16px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .contact-info p {
            font-size: 13px;
            color: #475569;
            margin-bottom: 4px;
        }

        .contact-info strong {
            color: #0f172a;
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
    </style>
</head>
<body>
    <div class="verification-card">
        <div class="verification-header">
            <div class="error-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>
            <h1>Verification Failed</h1>
            <p>Invalid or expired verification link.</p>
        </div>

        <div class="verification-body">
            <h2>This report could not be verified.</h2>
            <p>The verification link you followed is invalid, has expired, or does not match any report in our system.</p>
            <p>If you believe this is an error, please contact the laboratory directly.</p>

            <div class="contact-info">
                <p><strong>Apex Diagnostic Laboratory</strong></p>
                <p>Phone: +1 800-555-0199</p>
                <p>Email: results@apexlab.com</p>
            </div>
        </div>

        <div class="verification-footer">
            <p>&copy; {{ date('Y') }} Apex Diagnostic Laboratory. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
