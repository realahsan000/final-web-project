<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Book an Appointment — Lab Management System</title>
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
        .booking-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 520px;
            overflow: hidden;
        }
        .booking-header {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            color: #fff;
            padding: 32px 28px;
            text-align: center;
        }
        .booking-header h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .booking-header p {
            font-size: 14px;
            opacity: 0.85;
        }
        .booking-body {
            padding: 28px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-group label .req {
            color: #ef4444;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(13,148,136,0.1);
        }
        textarea.form-control { resize: vertical; }
        .slots-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            min-height: 42px;
            align-items: center;
        }
        .slot-btn {
            padding: 8px 16px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            background: #fff;
            transition: all 0.15s;
            font-weight: 500;
        }
        .slot-btn:hover { border-color: var(--accent); }
        .slot-btn.active {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .slot-msg { font-size: 13px; color: #9ca3af; }
        .slot-msg.error { color: #ef4444; }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            margin-top: 8px;
        }
        .submit-btn:hover { opacity: 0.92; transform: translateY(-1px); }
        .submit-btn:active { transform: translateY(0); }
        .error-box {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }
        .error-box ul { margin: 6px 0 0 16px; }
        .login-link {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: #9ca3af;
        }
        .login-link a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="booking-card">
        <div class="booking-header">
            <h1>📅 Book an Appointment</h1>
            <p>Select a date and time slot to schedule your lab visit</p>
        </div>
        <div class="booking-body">
            @if($errors->any())
                <div class="error-box">
                    <strong>Please fix the following:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('appointments.book.store') }}" id="bookingForm">
                @csrf

                <div class="form-group">
                    <label>Your Name <span class="req">*</span></label>
                    <input type="text" name="patient_name" value="{{ old('patient_name') }}" class="form-control" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label>Phone Number <span class="req">*</span></label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="03XX-XXXXXXX" required pattern="03\d{2}-?\d{7}">
                </div>

                <div class="form-group">
                    <label>Appointment Date <span class="req">*</span></label>
                    <input type="date" name="appointment_date" id="appointment_date" value="{{ old('appointment_date') }}" min="{{ date('Y-m-d') }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Select Time Slot <span class="req">*</span></label>
                    <div class="slots-wrap" id="slots-container">
                        <span class="slot-msg">Pick a date to see available time slots</span>
                    </div>
                    <input type="hidden" name="appointment_time" id="appointment_time" value="{{ old('appointment_time') }}" required>
                </div>

                <div class="form-group">
                    <label>Notes <small style="font-weight:400;color:#9ca3af">(optional)</small></label>
                    <textarea name="notes" rows="2" maxlength="1000" class="form-control" placeholder="Any special requirements…">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="submit-btn">Book Appointment</button>
            </form>

            <div class="login-link">
                Already a staff member? <a href="{{ route('login') }}">Login here</a>
            </div>
        </div>
    </div>

    <script>
        const dateInput = document.getElementById('appointment_date');
        const slotsContainer = document.getElementById('slots-container');
        const timeInput = document.getElementById('appointment_time');

        dateInput.addEventListener('change', function() {
            const date = this.value;
            if (!date) return;

            slotsContainer.innerHTML = '<span class="slot-msg">Loading available slots…</span>';
            timeInput.value = '';

            fetch(`{{ route('appointments.book.slots') }}?date=${date}`)
                .then(r => r.json())
                .then(data => {
                    slotsContainer.innerHTML = '';
                    if (data.slots.length === 0) {
                        slotsContainer.innerHTML = '<span class="slot-msg error">No slots available for this date. Try another date.</span>';
                        return;
                    }
                    data.slots.forEach(slot => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'slot-btn';
                        btn.textContent = formatTime(slot);
                        btn.dataset.time = slot;
                        btn.addEventListener('click', function() {
                            document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('active'));
                            this.classList.add('active');
                            timeInput.value = slot;
                        });
                        slotsContainer.appendChild(btn);
                    });
                })
                .catch(() => {
                    slotsContainer.innerHTML = '<span class="slot-msg error">Failed to load slots. Please try again.</span>';
                });
        });

        function formatTime(time) {
            const [h, m] = time.split(':');
            const hour = parseInt(h);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const h12 = hour % 12 || 12;
            return `${h12}:${m} ${ampm}`;
        }
    </script>
</body>
</html>
