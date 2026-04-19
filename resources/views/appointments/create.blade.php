@extends('layouts.app')

@section('title', 'New Appointment')
@section('breadcrumb', 'Home / Appointments / Create')

@section('content')
    <div class="page-header">
        <h2>Book New Appointment</h2>
        <p>Schedule an appointment for an existing patient</p>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px">
            <strong>Please fix the following errors:</strong>
            <ul style="margin:8px 0 0 16px;font-size:13px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header"><h3>Appointment Details</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('appointments.store') }}">
                @csrf

                {{-- Patient Selection --}}
                <div style="margin-bottom:16px">
                    <label style="font-size:13px;font-weight:600;color:var(--gray-600);display:block;margin-bottom:6px">Patient <span style="color:#ef4444">*</span></label>
                    <select name="patient_id" id="patient_id" required style="width:100%;padding:10px 12px;border:1px solid var(--gray-200);border-radius:8px;font-size:14px">
                        <option value="">— Select Patient —</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }} — {{ $patient->phone }} (MR# {{ $patient->mr_number }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Date --}}
                <div style="margin-bottom:16px">
                    <label style="font-size:13px;font-weight:600;color:var(--gray-600);display:block;margin-bottom:6px">Appointment Date <span style="color:#ef4444">*</span></label>
                    <input type="date" name="appointment_date" id="appointment_date" value="{{ old('appointment_date') }}" min="{{ date('Y-m-d') }}" required style="width:100%;padding:10px 12px;border:1px solid var(--gray-200);border-radius:8px;font-size:14px">
                </div>

                {{-- Time Slot --}}
                <div style="margin-bottom:16px">
                    <label style="font-size:13px;font-weight:600;color:var(--gray-600);display:block;margin-bottom:6px">Available Time Slots <span style="color:#ef4444">*</span></label>
                    <div id="slots-container" style="display:flex;flex-wrap:wrap;gap:8px;min-height:40px">
                        <span style="color:var(--gray-400);font-size:13px">Select a date to see available slots</span>
                    </div>
                    <input type="hidden" name="appointment_time" id="appointment_time" value="{{ old('appointment_time') }}" required>
                </div>

                {{-- Notes --}}
                <div style="margin-bottom:20px">
                    <label style="font-size:13px;font-weight:600;color:var(--gray-600);display:block;margin-bottom:6px">Notes</label>
                    <textarea name="notes" rows="3" maxlength="1000" placeholder="Optional notes…" style="width:100%;padding:10px 12px;border:1px solid var(--gray-200);border-radius:8px;font-size:14px;resize:vertical">{{ old('notes') }}</textarea>
                </div>

                <div style="display:flex;gap:10px">
                    <button type="submit" class="btn btn-primary">Create Appointment</button>
                    <a href="{{ route('appointments.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    const dateInput = document.getElementById('appointment_date');
    const slotsContainer = document.getElementById('slots-container');
    const timeInput = document.getElementById('appointment_time');

    dateInput.addEventListener('change', function() {
        const date = this.value;
        if (!date) return;

        slotsContainer.innerHTML = '<span style="color:var(--gray-400);font-size:13px">Loading slots…</span>';
        timeInput.value = '';

        fetch(`{{ route('appointments.available-slots') }}?date=${date}`)
            .then(r => r.json())
            .then(data => {
                slotsContainer.innerHTML = '';
                if (data.slots.length === 0) {
                    slotsContainer.innerHTML = '<span style="color:#ef4444;font-size:13px">No available slots for this date.</span>';
                    return;
                }
                data.slots.forEach(slot => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.textContent = formatTime(slot);
                    btn.dataset.time = slot;
                    btn.style.cssText = 'padding:8px 16px;border:1px solid var(--gray-200);border-radius:6px;font-size:13px;cursor:pointer;background:#fff;transition:all 0.15s';
                    btn.addEventListener('click', function() {
                        document.querySelectorAll('#slots-container button').forEach(b => {
                            b.style.background = '#fff';
                            b.style.borderColor = 'var(--gray-200)';
                            b.style.color = 'inherit';
                        });
                        this.style.background = 'var(--accent)';
                        this.style.borderColor = 'var(--accent)';
                        this.style.color = '#fff';
                        timeInput.value = slot;
                    });
                    slotsContainer.appendChild(btn);
                });
            })
            .catch(() => {
                slotsContainer.innerHTML = '<span style="color:#ef4444;font-size:13px">Failed to load slots.</span>';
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
@endsection
