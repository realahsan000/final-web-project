@extends('layouts.app')

@section('title', 'Create Lab Report')
@section('breadcrumb', 'Home / Result Entry / Create')

@section('content')
    <div class="page-header">
        <h2>Create Lab Report</h2>
        <p>Select a patient, visit, and tests to generate a new report</p>
    </div>

    {{-- Flash Messages --}}
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>New Report</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('lab-reports.store') }}" id="createReportForm">
                @csrf

                {{-- PATIENT ENTRY SECTION --}}
                <div style="background:linear-gradient(135deg,#f8fafc,#f1f5f9);padding:24px;border-radius:12px;border:1px solid #e2e8f0;margin-bottom:2rem">
                    <h4 style="margin:0 0 1rem 0;color:#334155;font-weight:800;font-size:16px;display:flex;align-items:center;gap:8px">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Patient Entry Section
                    </h4>
                    
                    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:20px">
                        {{-- Select Patient --}}
                        <div class="form-group">
                            <label class="form-label" for="patient_id">Search & Select Patient <span style="color:var(--danger)">*</span></label>
                            <select name="patient_id" id="patient_id" class="form-control @error('patient_id') is-invalid @enderror" required>
                                <option value="">— Search Patient —</option>
                                @foreach ($patients as $patient)
                                    <option value="{{ $patient->id }}" 
                                            data-name="{{ $patient->name }}"
                                            data-age="{{ $patient->age }}"
                                            data-gender="{{ $patient->gender }}"
                                            {{ (old('patient_id', $selectedPatientId) == $patient->id) ? 'selected' : '' }}>
                                        {{ $patient->mr_number }} — {{ $patient->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Display Only Patient Fields (populated via JS) --}}
                        <div class="form-group">
                            <label class="form-label">Patient Name</label>
                            <input type="text" id="display_patient_name" class="form-control" readonly style="background:#eef2ff;font-weight:600">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Age / Gender</label>
                            <input type="text" id="display_age_gender" class="form-control" readonly style="background:#eef2ff;font-weight:600">
                        </div>
                    </div>
                </div>

                {{-- REPORT HEADER DETAILS --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:24px;margin-bottom:2rem">
                    {{-- Left Column --}}
                    <div>
                        <div class="form-group" style="margin-bottom:1.5rem">
                            <label class="form-label" for="visit_id">Patient Visit <span style="color:var(--danger)">*</span></label>
                            <select name="visit_id" id="visit_id" class="form-control @error('visit_id') is-invalid @enderror" required>
                                <option value="">— Select a patient first —</option>
                                @foreach ($visits as $visit)
                                    <option value="{{ $visit->id }}" {{ old('visit_id') == $visit->id ? 'selected' : '' }}>
                                        {{ $visit->visit_date?->format('d M Y') }} — {{ $visit->notes ?? 'No notes' }}
                                    </option>
                                @endforeach
                            </select>
                            <small id="visitLoading" style="display:none;color:var(--text-secondary)">Loading visits…</small>
                        </div>

                        <div class="form-group" style="margin-bottom:1.5rem">
                            <label class="form-label" for="location">Location</label>
                            <input type="text" name="location" id="location" class="form-control" value="{{ old('location', 'LAHORE') }}" placeholder="e.g. LAHORE, MAIN BRANCH">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="account_number">Account #</label>
                            <input type="text" name="account_number" id="account_number" class="form-control" value="{{ old('account_number') }}" placeholder="e.g. C41924705 - OSR">
                        </div>
                    </div>

                    {{-- Right Column --}}
                    <div>
                        <div class="form-group" style="margin-bottom:1.5rem">
                            <label class="form-label" for="report_date">Report Date <span style="color:var(--danger)">*</span></label>
                            <input type="date" name="report_date" id="report_date"
                                class="form-control @error('report_date') is-invalid @enderror"
                                value="{{ old('report_date', now()->toDateString()) }}" required max="{{ now()->toDateString() }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="clinical_info">Clinical Information / Comments</label>
                            <textarea name="clinical_info" id="clinical_info" class="form-control" rows="4" style="resize:none" placeholder="Enter clinical notes or findings...">{{ old('clinical_info', "No abnormal findings noted. Please correlate clinically.") }}</textarea>
                            <small style="color:#64748b">This default template will appear in the report but can be edited.</small>
                        </div>
                    </div>
                </div>

                {{-- Step 3: Select Tests --}}
                <div class="form-group" style="margin-bottom:1.5rem">
                    <label class="form-label" style="font-weight:700">Select Lab Tests <span style="color:var(--danger)">*</span></label>
                    <div class="tests-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:10px;margin-top:8px">
                        @foreach ($tests as $test)
                            <label class="test-checkbox-card" style="display:flex;align-items:center;gap:10px;padding:12px 16px;border:1px solid var(--border-color);border-radius:8px;cursor:pointer;transition:all 0.15s">
                                <input type="checkbox" name="test_ids[]" value="{{ $test->id }}"
                                    {{ in_array($test->id, old('test_ids', [])) ? 'checked' : '' }}
                                    style="width:18px;height:18px;accent-color:var(--primary)">
                                <div>
                                    <strong style="display:block">{{ $test->name }}</strong>
                                    <small style="color:var(--text-secondary)">
                                        {{ $test->category?->name ?? '—' }}
                                        @if ($test->short_name) · {{ $test->short_name }} @endif
                                    </small>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Submit --}}
                <div style="display:flex;gap:12px;margin-top:2rem;padding-top:1.5rem;border-top:1px solid #e2e8f0">
                    <button type="submit" class="btn btn-primary" style="padding:12px 32px;font-weight:700">Generate Report & Proceed</button>
                    <a href="{{ route('lab-reports.index') }}" class="btn btn-outline" style="padding:12px 24px">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <style>
        .test-checkbox-card:hover {
            border-color: var(--primary) !important;
            background: rgba(var(--primary-rgb, 99,102,241), 0.04);
        }
        .test-checkbox-card:has(input:checked) {
            border-color: var(--primary) !important;
            background: rgba(var(--primary-rgb, 99,102,241), 0.08);
        }
    </style>
@endsection

@section('scripts')
<!-- jQuery (required by Select2) -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Select2 on Patient Dropdown
        $('#patient_id').select2({
            placeholder: "— Search Patient by Name, MR or Phone —",
            allowClear: true,
            width: '100%'
        });

        // Trigger native change event when Select2 changes
        $('#patient_id').on('change', function() {
            this.dispatchEvent(new Event('change'));
        });

        const patientSelect = document.getElementById('patient_id');
        const visitSelect   = document.getElementById('visit_id');
        const visitLoading  = document.getElementById('visitLoading');
        
        const displayPatientName = document.getElementById('display_patient_name');
        const displayAgeGender   = document.getElementById('display_age_gender');

        patientSelect.addEventListener('change', function () {
            const patientId = this.value;
            
            // Populate Patient Entry Section
            if (patientId) {
                const option = this.options[this.selectedIndex];
                displayPatientName.value = option.dataset.name || '';
                displayAgeGender.value   = (option.dataset.age || '') + ' / ' + (option.dataset.gender || '');
            } else {
                displayPatientName.value = '';
                displayAgeGender.value   = '';
            }

            visitSelect.innerHTML = '<option value="">— Loading… —</option>';

            if (!patientId) {
                visitSelect.innerHTML = '<option value="">— Select a patient first —</option>';
                return;
            }

            visitLoading.style.display = 'inline';

            fetch(`/api/patients/${patientId}/visits`, {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(res => res.json())
            .then(data => {
                visitLoading.style.display = 'none';
                visitSelect.innerHTML = '<option value="">— Select Visit —</option>';

                if (data.visits && data.visits.length > 0) {
                    data.visits.forEach(v => {
                        const opt = document.createElement('option');
                        opt.value = v.id;
                        opt.textContent = `${v.visit_date} — ${v.notes || 'No notes'}`;
                        visitSelect.appendChild(opt);
                    });
                } else {
                    visitSelect.innerHTML = '<option value="">No visits found for this patient</option>';
                }
            })
            .catch(() => {
                visitLoading.style.display = 'none';
                visitSelect.innerHTML = '<option value="">Error loading visits</option>';
            });
        });

        // Trigger change initially if patient is pre-selected
        if (patientSelect.value) {
            patientSelect.dispatchEvent(new Event('change'));
        }
    });
</script>
@endsection
