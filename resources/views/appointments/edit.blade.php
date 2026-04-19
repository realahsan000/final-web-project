@extends('layouts.app')

@section('title', 'Edit Appointment')
@section('breadcrumb', 'Home / Appointments / Edit')

@section('content')
    <div class="page-header">
        <h2>Edit Appointment #{{ $appointment->id }}</h2>
        <p>Reschedule or update appointment details</p>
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

    @if(session('error'))
        <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        {{-- Reschedule --}}
        <div class="card">
            <div class="card-header"><h3>Reschedule</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('appointments.update', $appointment) }}">
                    @csrf @method('PUT')

                    {{-- Patient (read-only) --}}
                    <div style="margin-bottom:16px">
                        <label style="font-size:13px;font-weight:600;color:var(--gray-500);display:block;margin-bottom:6px">Patient</label>
                        <div style="padding:10px 12px;background:var(--gray-50);border:1px solid var(--gray-200);border-radius:8px;font-size:14px;color:var(--gray-600)">
                            {{ $appointment->patient->name ?? '—' }} — {{ $appointment->patient->phone ?? '' }}
                        </div>
                    </div>

                    {{-- Date --}}
                    <div style="margin-bottom:16px">
                        <label style="font-size:13px;font-weight:600;color:var(--gray-600);display:block;margin-bottom:6px">Appointment Date</label>
                        <input type="date" name="appointment_date" id="appointment_date" value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required style="width:100%;padding:10px 12px;border:1px solid var(--gray-200);border-radius:8px;font-size:14px">
                    </div>

                    {{-- Time Slot --}}
                    <div style="margin-bottom:16px">
                        <label style="font-size:13px;font-weight:600;color:var(--gray-600);display:block;margin-bottom:6px">Available Time Slots</label>
                        <div id="slots-container" style="display:flex;flex-wrap:wrap;gap:8px;min-height:40px">
                            <span style="color:var(--gray-400);font-size:13px">Loading slots…</span>
                        </div>
                        <input type="hidden" name="appointment_time" id="appointment_time" value="{{ old('appointment_time', \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i')) }}" required>
                    </div>

                    {{-- Notes --}}
                    <div style="margin-bottom:20px">
                        <label style="font-size:13px;font-weight:600;color:var(--gray-600);display:block;margin-bottom:6px">Notes</label>
                        <textarea name="notes" rows="3" maxlength="1000" style="width:100%;padding:10px 12px;border:1px solid var(--gray-200);border-radius:8px;font-size:14px;resize:vertical">{{ old('notes', $appointment->notes) }}</textarea>
                    </div>

                    <div style="display:flex;gap:10px">
                        <button type="submit" class="btn btn-primary">Update Appointment</button>
                        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Status Management --}}
        <div class="card">
            <div class="card-header"><h3>Status Management</h3></div>
            <div class="card-body">
                <div style="margin-bottom:16px">
                    <label style="font-size:13px;font-weight:600;color:var(--gray-500);display:block;margin-bottom:6px">Current Status</label>
                    @php
                        $colors = [
                            'pending'   => 'background:rgba(234,179,8,0.15);color:#b45309;border:1px solid rgba(234,179,8,0.3)',
                            'confirmed' => 'background:rgba(16,185,129,0.15);color:#065f46;border:1px solid rgba(16,185,129,0.3)',
                            'completed' => 'background:rgba(13,148,136,0.15);color:var(--accent-dark);border:1px solid rgba(13,148,136,0.3)',
                            'cancelled' => 'background:rgba(239,68,68,0.15);color:#991b1b;border:1px solid rgba(239,68,68,0.3)',
                        ];
                    @endphp
                    <div style="display:inline-block;padding:8px 16px;border-radius:8px;font-weight:600;font-size:14px;{{ $colors[$appointment->status] ?? '' }}">
                        {{ ucfirst($appointment->status) }}
                    </div>
                </div>

                <div style="margin-bottom:16px">
                    <label style="font-size:13px;font-weight:600;color:var(--gray-500);display:block;margin-bottom:8px">Available Transitions</label>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        @if($appointment->canTransitionTo('confirmed'))
                            <form method="POST" action="{{ route('appointments.update', $appointment) }}" onsubmit="return confirm('Confirm this appointment? SMS will be sent to the patient.')">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="btn btn-primary" style="background:#10b981;border-color:#10b981;width:100%;justify-content:center">
                                    ✓ Confirm Appointment
                                </button>
                            </form>
                        @endif

                        @if($appointment->canTransitionTo('completed'))
                            <form method="POST" action="{{ route('appointments.update', $appointment) }}" onsubmit="return confirm('Mark as completed?')">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-primary" style="background:var(--accent);border-color:var(--accent);width:100%;justify-content:center">
                                    ✓ Mark Completed
                                </button>
                            </form>
                        @endif

                        @if($appointment->canTransitionTo('cancelled'))
                            <form method="POST" action="{{ route('appointments.update', $appointment) }}" onsubmit="return confirm('Cancel this appointment? SMS will be sent to the patient.')">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#fca5a5;width:100%;justify-content:center">
                                    ✕ Cancel Appointment
                                </button>
                            </form>
                        @endif

                        @if(empty(App\Models\Appointment::TRANSITIONS[$appointment->status]) || count(App\Models\Appointment::TRANSITIONS[$appointment->status]) === 0)
                            <p style="color:var(--gray-400);font-size:13px">No further transitions available.</p>
                        @endif
                    </div>
                </div>

                {{-- Status Flow Diagram --}}
                <div style="margin-top:20px;padding:12px;background:var(--gray-50);border-radius:8px">
                    <label style="font-size:12px;font-weight:600;color:var(--gray-400);display:block;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px">Status Flow</label>
                    <div style="font-size:13px;color:var(--gray-500);line-height:1.8">
                        <span style="color:#b45309">Pending</span> → <span style="color:#065f46">Confirmed</span> → <span style="color:var(--accent-dark)">Completed</span><br>
                        <span style="color:#b45309">Pending</span> → <span style="color:#991b1b">Cancelled</span><br>
                        <span style="color:#065f46">Confirmed</span> → <span style="color:#991b1b">Cancelled</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete --}}
    @if(auth()->user()->isAdmin())
    <div class="card" style="margin-top:16px;border-color:#fca5a5">
        <div class="card-body" style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <strong style="color:#991b1b">Danger Zone</strong>
                <p style="font-size:13px;color:var(--gray-500);margin-top:4px">Permanently delete this appointment record.</p>
            </div>
            <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" onsubmit="return confirm('Permanently delete this appointment? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#fca5a5">Delete</button>
            </form>
        </div>
    </div>
    @endif
@endsection

@section('scripts')
<script>
    const dateInput = document.getElementById('appointment_date');
    const slotsContainer = document.getElementById('slots-container');
    const timeInput = document.getElementById('appointment_time');
    const currentTime = '{{ \Carbon\Carbon::parse($appointment->appointment_time)->format("H:i") }}';

    function loadSlots(date) {
        if (!date) return;
        slotsContainer.innerHTML = '<span style="color:var(--gray-400);font-size:13px">Loading slots…</span>';

        fetch(`{{ route('appointments.available-slots') }}?date=${date}`)
            .then(r => r.json())
            .then(data => {
                slotsContainer.innerHTML = '';
                let slots = data.slots;
                // Add back the current appointment's slot so it's selectable
                if (!slots.includes(currentTime) && date === '{{ $appointment->appointment_date->format("Y-m-d") }}') {
                    slots.push(currentTime);
                    slots.sort();
                }
                if (slots.length === 0) {
                    slotsContainer.innerHTML = '<span style="color:#ef4444;font-size:13px">No available slots.</span>';
                    return;
                }
                slots.forEach(slot => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.textContent = formatTime(slot);
                    btn.dataset.time = slot;
                    const isSelected = timeInput.value === slot;
                    btn.style.cssText = `padding:8px 16px;border:1px solid ${isSelected ? 'var(--accent)' : 'var(--gray-200)'};border-radius:6px;font-size:13px;cursor:pointer;background:${isSelected ? 'var(--accent)' : '#fff'};color:${isSelected ? '#fff' : 'inherit'};transition:all 0.15s`;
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
    }

    function formatTime(time) {
        const [h, m] = time.split(':');
        const hour = parseInt(h);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const h12 = hour % 12 || 12;
        return `${h12}:${m} ${ampm}`;
    }

    dateInput.addEventListener('change', function() {
        timeInput.value = '';
        loadSlots(this.value);
    });

    // Load slots on page load
    loadSlots(dateInput.value);
</script>
@endsection
