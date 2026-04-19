@extends('layouts.app')

@section('title', 'Edit Patient')
@section('breadcrumb', 'Home / Patients / ' . $patient->mr_number . ' / Edit')

@section('content')
    <div class="page-header">
        <h2>Edit Patient</h2>
        <p>MR Number: <strong>{{ $patient->mr_number }}</strong> — Update patient details below.</p>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <div style="display:flex;flex-direction:column;margin-left:10px">
                <strong style="color:#b91c1c;font-size:15px;margin-bottom:4px">Update Incomplete: Please check the following fields</strong>
                <ul style="margin:0;padding-left:20px;color:#b91c1c;font-size:13px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>Patient Information</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('patients.update', $patient->id) }}" method="POST" class="user-form">

                @csrf
                @method('PUT')

                <div class="form-grid">
                    {{-- MR Number (Read Only) --}}
                    <div class="form-group">
                        <label class="form-label">MR Number</label>
                        <input type="text" class="form-input" value="{{ $patient->mr_number }}" disabled
                               style="background:var(--gray-700);color:var(--gray-300);cursor:not-allowed">
                    </div>

                    {{-- Patient Name --}}
                    <div class="form-group">
                        <label class="form-label">Patient Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               placeholder="Enter patient full name" value="{{ old('name', $patient->name) }}" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        {{-- Visit Count Indicator --}}
                        <div id="visitCountLabel" style="display:none;margin-top:4px;">
                            <span style="background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700;border:1px solid #bae6fd;display:inline-flex;align-items:center;gap:4px">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 11v6m-3-3h6"/></svg>
                                <span id="visitCountText">Visit #1</span>
                            </span>
                        </div>
                    </div>

                    {{-- Age --}}
                    <div class="form-group">
                        <label class="form-label">Age <span class="required">*</span></label>
                        <input type="number" name="age" class="form-input @error('age') is-invalid @enderror"
                               placeholder="e.g. 34" value="{{ old('age', $patient->age) }}" min="0" max="150" required>
                        @error('age')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Gender --}}
                    <div class="form-group">
                        <label class="form-label">Gender <span class="required">*</span></label>
                        <select name="gender" class="form-input form-select @error('gender') is-invalid @enderror" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender', $patient->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $patient->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender', $patient->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="optional">(optional)</span></label>
                        <input type="text" name="phone" class="form-input @error('phone') is-invalid @enderror"
                               placeholder="e.g. 0300-1234567" value="{{ old('phone', $patient->phone) }}">
                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Referring Doctor --}}
                    <div class="form-group">
                        <label class="form-label">Referring Doctor <span class="optional">(optional)</span></label>
                        <select name="doctor_id" id="doctorSelect" class="form-input form-select @error('doctor_id') is-invalid @enderror">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}" {{ old('doctor_id', $patient->doctor_id) == $doc->id ? 'selected' : '' }}>
                                    {{ $doc->doctor_name }}
                                </option>
                            @endforeach
                            <option value="other" {{ old('doctor_id', $patient->doctor_id ? '' : ($patient->referring_doctor ? 'other' : '')) === 'other' ? 'selected' : '' }}>— Not Listed (type manually) —</option>
                        </select>
                        @error('doctor_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <input type="text" name="referring_doctor" id="referringDoctorManual"
                               class="form-input @error('referring_doctor') is-invalid @enderror"
                               placeholder="Enter doctor name manually"
                               value="{{ old('referring_doctor', $patient->referring_doctor) }}"

                               style="margin-top:0.5rem;display:none">
                        @error('referring_doctor')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div class="form-group">
                        <label class="form-label">Address <span class="optional">(optional)</span></label>
                        <input type="text" name="address" class="form-input @error('address') is-invalid @enderror"
                               placeholder="Enter address" value="{{ old('address', $patient->address) }}">
                        @error('address')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- CNIC --}}
                    <div class="form-group">
                        <label class="form-label">CNIC <span class="optional">(optional)</span></label>
                        <input type="text" name="cnic" class="form-input @error('cnic') is-invalid @enderror"
                               placeholder="e.g. 35202-1234567-1" value="{{ old('cnic', $patient->cnic) }}">
                        @error('cnic')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Marital Status --}}
                    <div class="form-group">
                        <label class="form-label">Marital Status <span class="optional">(optional)</span></label>
                        <select name="marital_status" class="form-input form-select @error('marital_status') is-invalid @enderror">
                            <option value="">Select Status</option>
                            @foreach(['Single', 'Married', 'Divorced', 'Widowed'] as $ms)
                                <option value="{{ $ms }}" {{ old('marital_status', $patient->marital_status) === $ms ? 'selected' : '' }}>{{ $ms }}</option>
                            @endforeach
                        </select>
                        @error('marital_status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Sample Source Radio Cards --}}
                    @php
                        $sampleSourceOptions = [
                            ['value' => 'Collected at Lab',          'label' => 'Collected at Lab',    'icon' => '🏥', 'desc' => 'Collected at the lab'],
                            ['value' => 'From Hospital',           'label' => 'From Hospital',       'icon' => '🏨', 'desc' => 'Hospital collection'],
                            ['value' => 'Collected at Home',         'label' => 'Collected at Home',   'icon' => '🏠', 'desc' => 'Home sample pickup'],
                            ['value' => 'Outside Referral Sample',   'label' => 'Outside Referral Sample', 'icon' => '📦', 'desc' => 'External source'],
                        ];
                        $currentSource = old('sample_source', $patient->sample_source ?? 'Collected at Lab');
                    @endphp
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block;">
                            📋 Sample Source
                        </label>
                        <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:10px;">
                            @foreach($sampleSourceOptions as $i => $opt)
                            <label for="edit_sample_source_{{ $i }}" style="cursor:pointer;display:block;">
                                <input type="radio" name="sample_source" id="edit_sample_source_{{ $i }}"
                                       value="{{ $opt['value'] }}"
                                       {{ $currentSource === $opt['value'] ? 'checked' : '' }}

                                       style="display:none;"
                                       onchange="document.querySelectorAll('.ss-card').forEach(c=>{ c.style.borderColor='#e2e8f0'; c.style.background='#fff'; c.querySelector('.ss-dot').style.background='#cbd5e1'; }); let card=this.closest('label').querySelector('.ss-card'); card.style.borderColor='#0d9488'; card.style.background='#f0fdfa'; card.querySelector('.ss-dot').style.background='#0d9488';">
                                <div class="ss-card" style="border:2px solid {{ $currentSource === $opt['value'] ? '#0d9488' : '#e2e8f0' }}; border-radius:12px; padding:14px 10px; text-align:center; background:{{ $currentSource === $opt['value'] ? '#f0fdfa' : '#fff' }}; transition:all .2s ease; position:relative;">
                                    <div style="font-size:26px;margin-bottom:6px;">{{ $opt['icon'] }}</div>
                                    <div style="font-weight:700;font-size:13px;color:#1e293b;margin-bottom:2px;">{{ $opt['label'] }}</div>
                                    <div style="font-size:11px;color:#94a3b8;">{{ $opt['desc'] }}</div>
                                    <div class="ss-dot" style="width:10px;height:10px;border-radius:50%;background:{{ $currentSource === $opt['value'] ? '#0d9488' : '#cbd5e1' }};position:absolute;top:8px;right:8px;transition:background .2s;"></div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                        </svg>
                        Save Changes
                    </button>
                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const visitCountLabel = document.getElementById('visitCountLabel');
    const visitCountText = document.getElementById('visitCountText');

    function updateVisitCount(phone) {
        if (!phone || phone.length < 5) {
            if (visitCountLabel) visitCountLabel.style.display = 'none';
            return;
        }

        fetch(`{{ route('api.reports.check-visit-count') }}?phone=${encodeURIComponent(phone)}`)
            .then(response => response.json())
            .then(data => {
                if (data.count > 0 && visitCountLabel && visitCountText) {
                    visitCountLabel.style.display = 'block';
                    visitCountText.textContent = `Visit #${data.next_visit}`;
                } else if (visitCountLabel) {
                    visitCountLabel.style.display = 'none';
                }
            })
            .catch(err => console.error('Error checking visit count:', err));
    }

    const phoneInput = document.querySelector('input[name="phone"]');
    if (phoneInput) {
        if (phoneInput.value) updateVisitCount(phoneInput.value);
        phoneInput.addEventListener('input', function() {
            updateVisitCount(this.value);
        });
    }


    // ── Doctor select toggle ──
    const doctorSelect = document.getElementById('doctorSelect');
    const manualInput = document.getElementById('referringDoctorManual');
    if (doctorSelect && manualInput) {
        function toggleManualDoctor() {
            if (doctorSelect.value === 'other') {
                manualInput.style.display = '';
                manualInput.focus();
                doctorSelect.name = '';
            } else {
                manualInput.style.display = 'none';
                manualInput.value = '';
                doctorSelect.name = 'doctor_id';
            }
        }
        doctorSelect.addEventListener('change', toggleManualDoctor);
        toggleManualDoctor(); // Init on load
    }

    // ── Keyboard Navigation: Enter / Arrow Keys ──
    const formInputs = Array.from(document.querySelectorAll('.user-form input:not([type="hidden"]):not(.test-checkbox), .user-form select'));
    formInputs.forEach(function(input, index) {
        input.addEventListener('keydown', function(e) {
            const isBack = e.key === 'ArrowLeft';
            const isForward = e.key === 'ArrowRight' || e.key === 'Enter';

            if (isBack || isForward) {
                const isText = ['text', 'number', 'email', 'tel', 'password'].includes(input.type) || input.tagName === 'INPUT' && !input.type;
                const isSelect = input.tagName === 'SELECT';
                const isRadio = input.type === 'radio';
                
                let shouldNavigate = false;

                if (isForward) {
                    if (e.key === 'Enter') {
                        shouldNavigate = true;
                    } else if (e.key === 'ArrowRight') {
                        if (isSelect || isRadio) {
                            shouldNavigate = true;
                        } else if (isText) {
                            shouldNavigate = (input.selectionEnd === input.value.length);
                        }
                    }
                } else if (isBack) {
                    if (isSelect || isRadio) {
                        shouldNavigate = true;
                    } else if (isText) {
                        shouldNavigate = (input.selectionStart === 0);
                    }
                }

                if (shouldNavigate) {
                    e.preventDefault();
                    let nextIndex = index + (isForward ? 1 : -1);
                    
                    while (nextIndex >= 0 && nextIndex < formInputs.length) {
                        const next = formInputs[nextIndex];
                        if (next.offsetParent !== null && !next.disabled && !next.readOnly) {
                            next.focus();
                            if (next.tagName === 'INPUT' && ['text', 'number', 'email', 'tel'].includes(next.type)) {
                                next.select();
                            }
                            break;
                        }
                        nextIndex += (isForward ? 1 : -1);
                    }
                }
            }
        });
    });
});
</script>
@endsection
