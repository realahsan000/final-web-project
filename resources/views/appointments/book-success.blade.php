<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Booked — Lab Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .success-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 480px;
            padding: 48px 32px;
            text-align: center;
        }
        .success-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #10b981, #34d399);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            animation: pop 0.5s ease;
        }
        @keyframes pop {
            0% { transform: scale(0); }
            70% { transform: scale(1.15); }
            100% { transform: scale(1); }
        }
        .success-icon svg { color: #fff; }
        h1 {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 10px;
        }
        .msg {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 28px;
        }
        .info-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 28px;
            font-size: 13px;
            color: #166534;
            text-align: left;
            line-height: 1.7;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            padding: 10px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #fff;
        }
        .btn-primary:hover { opacity: 0.9; }
        .btn-outline {
            background: #fff;
            color: #374151;
            border: 1.5px solid #e5e7eb;
        }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="success-icon">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>

        <h1>Appointment Requested!</h1>
        <p class="msg">Your appointment has been submitted successfully. Our staff will review and confirm your appointment shortly.</p>

        <div class="info-box">
            <strong>What happens next?</strong><br>
            ✓ Your appointment is now <strong>pending review</strong><br>
            ✓ Our staff will confirm the slot<br>
            ✓ You will receive an <strong>SMS confirmation</strong> once approved<br>
            ✓ Please arrive <strong>10 minutes early</strong> on the day
        </div>

        <div class="btn-group">
            <a href="{{ route('appointments.book') }}" class="btn btn-primary">Book Another</a>
            <a href="{{ route('login') }}" class="btn btn-outline">Staff Login</a>
        </div>
    </div>
</body>
</html>
