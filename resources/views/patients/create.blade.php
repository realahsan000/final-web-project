@extends('layouts.app')

@section('title', 'Register Patient')
@section('breadcrumb', 'Home / Patients / Register')

@section('content')
    {{-- Page Header with Gradient --}}
    <div style="background:linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);border-radius:6px;padding:8px 16px;margin-bottom:10px;position:relative;overflow:hidden;box-shadow:0 4px 12px -3px rgba(124,58,237,0.3)">
        <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,0.08)"></div>
        <div style="position:absolute;bottom:-20px;right:120px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.06)"></div>
        <h2 style="margin:0;color:#fff;font-size:16px;font-weight:800;position:relative;z-index:1;letter-spacing:-0.5px">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:10px;transform:translateY(-1px)"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
            {{ isset($labReport) ? 'Edit Lab Report #' . $labReport->report_number : 'Register New Patient' }}
        </h2>
    </div>



    {{-- Success Messages --}}
    @if (session('success'))
        <div class="alert alert-success" style="margin-bottom:12px;border-left:5px solid #10b981;background:#f0fdf4;border-radius:10px;padding:10px 14px">
            <svg viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;vertical-align:middle;margin-right:10px"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <strong style="color:#047857;font-size:15px">{{ session('success') }}</strong>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom:12px;border-left:5px solid #ef4444;background:#fef2f2;border-radius:10px;padding:10px 14px">
            <svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;vertical-align:middle;margin-right:10px"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <div style="display:flex;flex-direction:column">
                <strong style="color:#b91c1c;font-size:15px;margin-bottom:4px">Registration Incomplete: Please check the following fields</strong>
                <ul style="margin:0;padding-left:20px;color:#b91c1c;font-size:13px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ isset($labReport) ? route('lab-reports.update', $labReport) : route('patients.store') }}" class="user-form" style="width:100%;max-width:100%;display:block">
        @csrf
        @if(isset($labReport)) @method('PUT') @endif

        {{-- Patient Information Card --}}
        <div style="background:#fff;border-radius:6px;border:1px solid #e2e8f0;box-shadow:0 4px 12px rgba(0,0,0,0.04);margin-bottom:10px;overflow:hidden;width:100%">
            <div style="background:linear-gradient(135deg,#eef2ff,#e0e7ff);padding:8px 14px;border-bottom:2px solid #c7d2fe;display:flex;align-items:center;gap:6px">
                <div style="width:28px;height:28px;border-radius:6px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <h3 style="margin:0;font-size:15px;font-weight:800;color:#312e81;letter-spacing:-0.2px">Patient Information</h3>
            </div>
            
            {{-- Form Fields Full-Screen Grid --}}
            <div style="padding:10px 16px">
                <div style="display:grid;grid-template-columns:repeat(6, 1fr);gap:8px 12px;width:100%">
                    {{-- Sample No (Auto-filled, Read-only) --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#065f46;font-size:13px;margin-bottom:2px;display:block">🔬 Sample No</label>
                        <input type="text" value="{{ $nextSpecimenId ?? '—' }}" readonly
                               style="width:100%;height:34px;padding:0 10px;border:2px solid #86efac;border-radius:8px;font-size:14px;font-weight:800;color:#065f46;background:#ecfdf5;cursor:default;outline:none;letter-spacing:0.5px">
                    </div>

                    {{-- Patient Name --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Patient Name <span style="color:#ef4444">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               placeholder="Enter name" value="{{ old('name', isset($labReport) ? $labReport->patient->name : (isset($reusePatient) ? $reusePatient->name : '')) }}" required
                               style="width:100%;height:34px;padding:0 10px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('name')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Age --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Age <span style="color:#ef4444">*</span></label>
                        <input type="number" name="age" class="form-input @error('age') is-invalid @enderror"
                               placeholder="Age" value="{{ old('age', isset($labReport) ? $labReport->patient->age : (isset($reusePatient) ? $reusePatient->age : '')) }}" min="0" max="150" required
                               style="width:100%;height:34px;padding:0 10px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('age')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Gender --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Gender <span style="color:#ef4444">*</span></label>
                        <select name="gender" class="form-input form-select @error('gender') is-invalid @enderror" required
                                style="width:100%;height:34px;padding:0 8px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc;cursor:pointer">
                            <option value="">Gender</option>
                            <option value="Male" {{ old('gender', isset($labReport) ? $labReport->patient->gender : (isset($reusePatient) ? $reusePatient->gender : '')) === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', isset($labReport) ? $labReport->patient->gender : (isset($reusePatient) ? $reusePatient->gender : '')) === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender', isset($labReport) ? $labReport->patient->gender : (isset($reusePatient) ? $reusePatient->gender : '')) === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Blood Group --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Blood <span style="color:#94a3b8;font-weight:500;font-size:11px">(opt)</span></label>
                        <select name="blood_group" class="form-input form-select @error('blood_group') is-invalid @enderror"
                                style="width:100%;height:34px;padding:0 8px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc;cursor:pointer">
                            <option value="">Blood</option>
                            @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                <option value="{{ $bg }}" {{ old('blood_group', isset($labReport) ? $labReport->patient->blood_group : (isset($reusePatient) ? $reusePatient->blood_group : '')) === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                            @endforeach
                        </select>
                        @error('blood_group')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Marital Status --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Marital <span style="color:#94a3b8;font-weight:500;font-size:11px">(opt)</span></label>
                        <select name="marital_status" class="form-input form-select @error('marital_status') is-invalid @enderror"
                                style="width:100%;height:34px;padding:0 8px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc;cursor:pointer">
                            <option value="">Status</option>
                            @foreach(['Single', 'Married', 'Divorced', 'Widowed'] as $ms)
                                <option value="{{ $ms }}" {{ old('marital_status', isset($labReport) ? $labReport->patient->marital_status : (isset($reusePatient) ? $reusePatient->marital_status : '')) === $ms ? 'selected' : '' }}>{{ $ms }}</option>
                            @endforeach
                        </select>
                        @error('marital_status')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="form-group" style="grid-column: span 1; position:relative">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Phone <span style="color:#94a3b8;font-weight:500;font-size:11px">(opt)</span></label>
                        <input type="text" name="phone" id="patientPhone" class="form-input @error('phone') is-invalid @enderror"
                               placeholder="03xx-xxxxxxx" value="{{ old('phone', isset($labReport) ? $labReport->patient->phone : (isset($reusePatient) ? $reusePatient->phone : '')) }}" autocomplete="off"
                               style="width:100%;height:34px;padding:0 10px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        
                        {{-- Autocomplete Dropdown --}}
                        <div id="phoneAutocompleteList" style="display:none;position:absolute;top:100%;left:0;right:0;background:#fff;border:1px solid #cbd5e1;border-radius:8px;max-height:250px;overflow-y:auto;z-index:50;box-shadow:0 10px 15px -3px rgba(0,0,0,0.1);margin-top:4px"></div>

                        @error('phone')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- NIC --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">NIC <span style="color:#94a3b8;font-weight:500;font-size:11px">(opt)</span></label>
                        <input type="text" name="cnic" id="nicInput" class="form-input @error('cnic') is-invalid @enderror"
                               placeholder="XXXXX-XXXXXXX-X" value="{{ old('cnic', isset($labReport) ? $labReport->patient->cnic : (isset($reusePatient) ? $reusePatient->cnic : '')) }}"
                               maxlength="15"
                               style="width:100%;height:34px;padding:0 10px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('cnic')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    {{-- Email --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Email <span style="color:#94a3b8;font-weight:500;font-size:11px">(opt)</span></label>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                               placeholder="email@example.com" value="{{ old('email', isset($labReport) ? $labReport->patient->email : (isset($reusePatient) ? $reusePatient->email : '')) }}"
                               style="width:100%;height:34px;padding:0 10px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('email')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Referring Doctor --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Referring Doctor</label>
                        <select name="doctor_id" id="doctorSelect" class="form-input form-select @error('doctor_id') is-invalid @enderror"
                                style="width:100%;height:34px;padding:0 8px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc;cursor:pointer">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}" {{ old('doctor_id', isset($labReport) ? $labReport->patient->doctor_id : (isset($reusePatient) ? $reusePatient->doctor_id : '')) == $doc->id ? 'selected' : '' }}>
                                    {{ $doc->doctor_name }}
                                </option>
                            @endforeach
                            <option value="other" {{ old('doctor_id', (isset($labReport) && !$labReport->patient->doctor_id && $labReport->patient->referring_doctor) || (isset($reusePatient) && !$reusePatient->doctor_id && $reusePatient->referring_doctor) ? 'other' : '') === 'other' ? 'selected' : '' }}>— Manual —</option>
                        </select>
                        <input type="text" name="referring_doctor" id="referringDoctorManual"
                               class="form-input @error('referring_doctor') is-invalid @enderror"
                               placeholder="Enter manual name"
                               value="{{ old('referring_doctor', isset($labReport) ? $labReport->patient->referring_doctor : (isset($reusePatient) ? $reusePatient->referring_doctor : '')) }}"
                               style="margin-top:6px;display:none;width:100%;height:34px;padding:0 10px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none;background:#f8fafc">
                        @error('referring_doctor')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    {{-- Consultant Doctor --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Consultant</label>
                        <input type="text" name="consultant_doctor" class="form-input @error('consultant_doctor') is-invalid @enderror"
                               placeholder="Consultant name" value="{{ old('consultant_doctor', isset($labReport) ? $labReport->patient->consultant_doctor : (isset($reusePatient) ? $reusePatient->consultant_doctor : '')) }}"
                               style="width:100%;height:34px;padding:0 10px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('consultant_doctor')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Address (full width) --}}
                    <div class="form-group" style="grid-column: span 1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:2px;display:block">Address</label>
                        <input type="text" name="address" class="form-input @error('address') is-invalid @enderror"
                               placeholder="Full address" value="{{ old('address', isset($labReport) ? $labReport->patient->address : (isset($reusePatient) ? $reusePatient->address : '')) }}"
                               style="width:100%;height:34px;padding:0 10px;border:2px solid #cbd5e1;border-radius:8px;font-size:14px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('address')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Sample Source Radio Cards --}}
                    @php
                        $sampleSourceOptions = [
                            ['value' => 'Collected at Lab',          'label' => 'Collected at Lab',    'icon' => '🏥', 'desc' => 'Lab'],
                            ['value' => 'From Hospital',           'label' => 'From Hospital',       'icon' => '🏨', 'desc' => 'Hosp.'],
                            ['value' => 'Collected at Home',         'label' => 'Collected at Home',   'icon' => '🏠', 'desc' => 'Home'],
                            ['value' => 'Outside Referral Sample',   'label' => 'Outside Referral Sample', 'icon' => '📦', 'desc' => 'Ext.'],
                        ];
                        $currentSource = old('sample_source', isset($reusePatient) ? $reusePatient->sample_source : 'Collected at Lab');
                    @endphp
                    <div class="form-group" style="grid-column: span 6;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:13px;margin-bottom:3px;display:block;">
                            📋 Sample Source
                        </label>
                        <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:6px;">
                            @foreach($sampleSourceOptions as $i => $opt)
                            <label for="sample_source_{{ $i }}" style="cursor:pointer;display:block;">
                                <input type="radio" name="sample_source" id="sample_source_{{ $i }}"
                                       value="{{ $opt['value'] }}"
                                       {{ $currentSource === $opt['value'] ? 'checked' : '' }}
                                       style="display:none;"
                                       onchange="document.querySelectorAll('.ss-card').forEach(c=>{ c.style.borderColor='#e2e8f0'; c.style.background='#fff'; c.querySelector('.ss-dot').style.background='#cbd5e1'; }); let card=this.closest('label').querySelector('.ss-card'); card.style.borderColor='#6366f1'; card.style.background='#eef2ff'; card.querySelector('.ss-dot').style.background='#6366f1';">
                                <div class="ss-card" style="border:2px solid {{ $currentSource === $opt['value'] ? '#6366f1' : '#e2e8f0' }}; border-radius:8px; padding:6px 6px; text-align:center; background:{{ $currentSource === $opt['value'] ? '#eef2ff' : '#fff' }}; transition:all .2s ease; position:relative;">
                                    <div style="font-size:18px;margin-bottom:1px;">{{ $opt['icon'] }}</div>
                                    <div style="font-weight:700;font-size:11px;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $opt['label'] }}">{{ $opt['label'] }}</div>
                                    <div class="ss-dot" style="width:5px;height:5px;border-radius:50%;background:{{ $currentSource === $opt['value'] ? '#6366f1' : '#cbd5e1' }};position:absolute;top:4px;right:4px;transition:background .2s;"></div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Middle Section: Two Columns (Tests & Billing) --}}
        <div style="display:flex;gap:10px;width:100%;align-items:stretch;margin-bottom:10px">
            
            {{-- Tests to Perform (Left Column) --}}
            <div style="flex:2;background:#fff;border-radius:8px;border:1px solid #e2e8f0;box-shadow:0 4px 15px rgba(0,0,0,0.05);overflow:hidden">
                <div style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);padding:8px 14px;border-bottom:2px solid #a7f3d0;display:flex;align-items:center;justify-content:space-between">
                    <div style="display:flex;align-items:center;gap:6px">
                        <div style="width:28px;height:28px;border-radius:6px;background:linear-gradient(135deg,#10b981,#059669);display:flex;align-items:center;justify-content:center">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6v11l-3 3-3-3V3z"/><path d="M6 21h12"/></svg>
                        </div>
                        <div style="display:flex;flex-direction:column;">
                            <h3 style="margin:0;font-size:15px;font-weight:800;color:#065f46;line-height:1.2">Tests to Perform</h3>
                            <span style="font-size:11px;font-weight:700;color:#059669;"><span id="headerSelectedCount">0</span> Selected</span>
                        </div>
                    </div>
                </div>
                <div style="padding:10px 12px">
                    @if($tests->count() > 0)
                        {{-- Unified Search Box --}}
                        <div style="margin-bottom:6px;position:relative">
                            <svg viewBox="0 0 24 24" fill="none" class="search-icon-custom" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:14px;height:14px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" id="testSearchUnified" class="form-input" placeholder="Search by Test ID or Name (Press Enter to select)..."
                                   style="width:100%;height:34px;padding:0 10px 0 32px;border:2px solid #a7f3d0;border-radius:8px;font-size:14px;outline:none;background:#f0fdf4;transition:all 0.2s">
                        </div>

                    <div class="table-wrapper" id="testsTableWrapper" style="display:none;border-radius:6px;overflow:hidden;border:2px solid #e2e8f0;max-height:280px;overflow-y:auto">
                        <table class="data-table" id="testsTable" style="width:100%;border-collapse:collapse">
                            <thead style="position:sticky;top:0;z-index:10;background:#f8fafc">
                                <tr style="border-bottom:2px solid #cbd5e1">
                                    <th style="width:40px;padding:12px 6px;color:#334155;font-weight:700;font-size:12px;text-align:center">✓</th>
                                    <th style="width:60px;padding:12px 6px;color:#334155;font-weight:700;font-size:12px;text-align:left">ID</th>
                                    <th style="padding:12px 6px;color:#334155;font-weight:700;font-size:12px;text-align:left">Test Name</th>
                                    <th style="width:115px;padding:12px 6px;color:#334155;font-weight:800;font-size:12px;text-align:left">Sampling</th>
                                    <th style="width:115px;padding:12px 6px;color:#334155;font-weight:800;font-size:12px;text-align:left">Turnaround Time</th>
                                    <th style="width:85px;padding:12px 6px;text-align:right;color:#334155;font-weight:700;font-size:12px">Price (₨)</th>
                                </tr>
                            </thead>
                            <tbody id="testsTableBody">
                                @foreach($tests as $test)
                                    @php $selectedTestIds = isset($labReport) ? $labReport->results->pluck('test_id')->toArray() : []; @endphp
                                    <tr class="test-row" data-price="{{ $test->price }}" data-test-id="{{ $test->id }}" data-test-name="{{ strtolower($test->name) }}" style="border-bottom:1px solid #f1f5f9;transition:background 0.2s">
                                        <td style="padding:6px;text-align:center">
                                            <input type="checkbox"
                                                   name="test_ids[]"
                                                   value="{{ $test->id }}"
                                                   class="test-checkbox"
                                                   id="test_{{ $test->id }}"
                                                   {{ in_array($test->id, old('test_ids', $selectedTestIds)) ? 'checked' : '' }}
                                                   style="width:16px;height:16px;cursor:pointer;accent-color:#10b981">
                                        </td>
                                        <td style="padding:6px">
                                            <label for="test_{{ $test->id }}" style="cursor:pointer;font-weight:700;color:#6366f1;font-size:13px">
                                                #{{ $test->id }}
                                            </label>
                                        </td>
                                        <td style="padding:12px 6px;vertical-align:middle">
                                            <label for="test_{{ $test->id }}" style="cursor:pointer;font-weight:600;color:#1e293b;font-size:14px">
                                                {{ $test->name }}
                                            </label>
                                        </td>
                                        <td style="padding:12px 6px;vertical-align:middle">
                                            <div style="font-weight:600;color:#64748b;font-size:11px;white-space:nowrap" title="Sample Requirement">
                                                {{ $test->sample_required ?: '3-5cc EDTA Vial' }}
                                            </div>
                                        </td>
                                        <td style="padding:12px 6px;vertical-align:middle">
                                            <div style="display:inline-flex;align-items:center;padding:5px 8px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.25);border-radius:6px;color:#059669;font-weight:800;font-size:10.5px;text-transform:uppercase;letter-spacing:0.3px;white-space:nowrap" title="Report Turnaround">
                                                {{ $test->report_turnaround ?: 'SAME DAY' }}
                                            </div>
                                        </td>
                                        <td style="padding:6px;text-align:right;font-weight:700;color:#0f172a;font-size:13px">
                                            {{ number_format($test->price ?? 0, 0) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background:linear-gradient(135deg,#eef2ff,#e0e7ff)">
                                    <td colspan="5" style="text-align:right;font-weight:800;padding:8px 12px;color:#312e81;font-size:14px">
                                        Total (<span id="selectedCount">0</span>):
                                    </td>
                                    <td style="text-align:right;font-weight:800;font-size:14px;color:#6366f1;padding:8px 12px">
                                        ₨ <span id="totalPrice">0</span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                        <div id="noResultsMsg" style="display:none;text-align:center;padding:20px;color:#64748b;font-size:13px;font-weight:500">
                            No tests match search.
                        </div>
                        <div id="searchHintMsg" style="text-align:center;padding:30px 10px;color:#64748b;font-size:13px;font-weight:500">
                            Type ID or Name to search...
                        </div>
                    @else
                        <div style="text-align:center;padding:20px;color:#64748b">
                            <span style="font-size:14px;font-weight:500">No tests available.</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Billing Summary (Right Column) --}}
            <div style="flex:1;background:#fff;border-radius:8px;border:1px solid #e2e8f0;box-shadow:0 4px 15px rgba(0,0,0,0.05);overflow:hidden">
                <div style="background:linear-gradient(135deg,#fef3c7,#fde68a);padding:8px 14px;border-bottom:2px solid #fde047;display:flex;align-items:center;gap:6px">
                    <div style="width:28px;height:28px;border-radius:6px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <h3 style="margin:0;font-size:15px;font-weight:800;color:#92400e">Billing Summary</h3>
                </div>
                <div style="padding:10px 12px;display:flex;flex-direction:column;gap:8px">
                    
                    {{-- Subtotal --}}
                    <div style="background:#f8fafc;padding:8px 12px;border-radius:6px;border:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center">
                        <label style="font-weight:700;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:0.5px">Subtotal</label>
                        <div style="font-size:15px;font-weight:800;color:#0f172a">₨ <span id="calcSubtotal">0</span></div>
                    </div>

                    {{-- Discount --}}
                    <div style="background:#fff;padding:8px 10px;border-radius:6px;border:1px solid #e2e8f0">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
                            <label style="font-weight:700;color:#334155;font-size:12px">Discount</label>
                            <div style="display:flex;gap:8px;align-items:center">
                                <label style="display:flex;align-items:center;gap:4px;cursor:pointer;font-weight:600;color:#1e293b;font-size:11px">
                                    <input type="radio" name="discount_type" value="fixed" class="discount-radio" style="width:14px;height:14px;accent-color:#4f46e5" {{ old('discount_type', isset($invoice) ? $invoice->discount_type : 'fixed') === 'fixed' ? 'checked' : '' }}>
                                    ₨
                                </label>
                                <label style="display:flex;align-items:center;gap:4px;cursor:pointer;font-weight:600;color:#1e293b;font-size:11px">
                                    <input type="radio" name="discount_type" value="percentage" class="discount-radio" style="width:14px;height:14px;accent-color:#4f46e5" {{ old('discount_type', isset($invoice) ? $invoice->discount_type : '') === 'percentage' ? 'checked' : '' }}>
                                    %
                                </label>
                            </div>
                        </div>
                        <input type="number" name="discount_value" id="calcDiscountValue" class="form-input" min="0" step="0.01" value="{{ old('discount_value', isset($invoice) ? $invoice->discount_value : '') }}" placeholder="Value" style="width:100%;height:32px;padding:0 8px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;outline:none">
                    </div>

                    {{-- Net Total --}}
                    <div style="background:#eff6ff;padding:8px 12px;border-radius:6px;border:1px solid #bfdbfe;display:flex;justify-content:space-between;align-items:center">
                        <label style="font-weight:700;color:#3b82f6;font-size:11px;text-transform:uppercase">Net Total</label>
                        <div style="font-size:15px;font-weight:800;color:#1d4ed8">₨ <span id="calcNetTotal">0</span></div>
                    </div>

                    {{-- Paid Amount --}}
                    <div style="background:#f0fdf4;padding:8px 10px;border-radius:6px;border:1px solid #bbf7d0">
                        <label style="font-weight:700;color:#166534;font-size:12px;display:block;margin-bottom:3px">Paid (Advance)</label>
                        <input type="number" name="paid_amount" id="calcPaidAmount" class="form-input" min="0" step="0.01" value="{{ old('paid_amount', isset($invoice) ? $invoice->paid_amount : '') }}" placeholder="Amount" style="width:100%;height:32px;padding:0 8px;border:1px solid #86efac;border-radius:6px;font-size:14px;font-weight:700;color:#166534;outline:none">
                    </div>

                    {{-- Due Amount --}}
                    <div style="background:#fef2f2;padding:8px 12px;border-radius:6px;border:1px solid #fecaca;display:flex;justify-content:space-between;align-items:center">
                        <label style="font-weight:700;color:#ef4444;font-size:11px;text-transform:uppercase">Due</label>
                        <div style="font-size:15px;font-weight:800;color:#b91c1c">₨ <span id="calcDueAmount">0</span></div>
                    </div>

                    @if(isset($labReport) && $labReport->patient && $labReport->patient->outstanding_dues > 0)
                    <div style="background:#fff7ed;padding:8px 10px;border-radius:8px;border:1px solid #fed7aa">
                        <label style="font-weight:700;color:#c2410c;font-size:11px;text-transform:uppercase">Past Dues: ₨ {{ number_format($labReport->patient->outstanding_dues) }}</label>
                        <div style="display:flex;gap:6px;margin-top:4px;align-items:center">
                            <input type="checkbox" id="payOutstandingBtn" style="width:14px;height:14px" onchange="document.getElementById('outstandingPaymentDiv').style.display = this.checked ? 'block' : 'none';">
                            <span style="font-size:11px;font-weight:600;color:#9a3412">Pay?</span>
                            <div id="outstandingPaymentDiv" style="display:none;flex:1">
                                <input type="number" name="outstanding_payment" id="calcOutstandingPayment" min="0" step="0.01" max="{{ $labReport->patient->outstanding_dues }}" style="width:100%;height:26px;font-size:12px;border-radius:4px;border:1px solid #fdba74">
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Advanced Action Buttons Grid --}}
        <div style="display:flex; flex-direction:column; gap:8px; padding-bottom:10px; width:100%;">
            
            {{-- Top Row: Primary Actions --}}
            <div style="display:flex; gap:8px; align-items:stretch;">
                <button type="submit" name="action" value="save_and_result" style="display:inline-flex;align-items:center;gap:6px;padding:12px 14px;border-radius:8px;font-size:14px;font-weight:800;cursor:pointer;border:none;color:#fff;background:linear-gradient(135deg,#4f46e5,#7c3aed);flex:1.5;justify-content:center;transition:all 0.2s;box-shadow:0 4px 10px rgba(99,102,241,0.3)" class="action-btn-main">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    Register & Result Entry
                </button>

                <div style="flex:1; display:flex; flex-direction:column; gap:6px;">
                    <button type="submit" name="action" value="save_and_bill" style="display:inline-flex;align-items:center;gap:6px;padding:12px 12px;border-radius:8px;font-size:14px;font-weight:800;cursor:pointer;border:none;color:#fff;background:linear-gradient(135deg,#f59e0b,#ea580c);width:100%;height:100%;justify-content:center;transition:all 0.2s;box-shadow:0 4px 10px rgba(245,158,11,0.3)" class="action-btn-main">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3v18"/><path d="M3 15h18"/><path d="M3 9h18"/></svg>
                        Register & Bill
                    </button>
                </div>
            </div>

            {{-- Bottom Row: Secondary Actions & Report Time --}}
            <div style="display:flex; gap:8px; align-items:stretch;">
                
                {{-- Set Report Time Button (Colorful & Interactive) --}}
                <div style="flex:1.5; position:relative; display:flex; gap:6px; align-items:stretch;">
                    <input type="datetime-local" id="expected_report_date_input" name="expected_report_date" style="position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); border:0;" onchange="
                        if(this.value) { 
                            let d = new Date(this.value); 
                            document.getElementById('displayReportTimeText').innerText = d.toLocaleDateString() + ' ' + d.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                            document.getElementById('displayReportTimeText').style.color = '#047857';
                            document.getElementById('reportTimeBtn').style.background = '#d1fae5';
                            document.getElementById('reportTimeBtn').style.borderColor = '#10b981';
                        } else { 
                            document.getElementById('displayReportTimeText').innerText = 'Set Report Time (Optional)';
                            document.getElementById('displayReportTimeText').style.color = '#be185d';
                            document.getElementById('reportTimeBtn').style.background = '#fdf2f8';
                            document.getElementById('reportTimeBtn').style.borderColor = '#f43f5e';
                        }
                    ">
                    <button type="button" id="reportTimeBtn" onclick="try { document.getElementById('expected_report_date_input').showPicker(); } catch(e) { document.getElementById('expected_report_date_input').focus(); }" style="display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;font-size:14px;font-weight:800;cursor:pointer;border:2px dashed #f43f5e;color:#be185d;background:#fdf2f8;flex:1;justify-content:center;transition:all 0.3s;box-shadow:0 2px 5px rgba(244,63,94,0.1)" class="action-btn-sec">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        <span id="displayReportTimeText">Set Expected Report Time</span>
                    </button>
                    
                    {{-- Dual Slip Checkbox inline --}}
                    <label style="display:flex;align-items:center;justify-content:center;gap:6px;cursor:pointer;font-size:12px;font-weight:700;color:#64748b;background:#f8fafc;padding:0 12px;border-radius:8px;border:1px solid #cbd5e1;white-space:nowrap;transition:all 0.2s" class="action-btn-sec">
                        <input type="checkbox" name="print_dual_slip" value="1" style="width:16px;height:16px;accent-color:#f59e0b;cursor:pointer">
                        Dual Slip
                    </label>
                </div>

                <button type="submit" name="action" value="save" style="display:inline-flex;align-items:center;gap:6px;padding:0 14px;border-radius:8px;font-size:13px;font-weight:800;cursor:pointer;border:1px solid #10b981;color:#059669;background:#fff;flex:0.8;justify-content:center;transition:all 0.2s" class="action-btn-sec">
                    Register Only
                </button>

                <a href="{{ route('patients.index') }}" style="display:inline-flex;align-items:center;gap:6px;padding:0 14px;border-radius:8px;font-size:13px;font-weight:800;background:#f1f5f9;color:#475569;text-decoration:none;transition:all 0.2s;flex:0.5;justify-content:center" class="action-btn-sec">Cancel</a>
            </div>
        </div>
    </form>
    

    <style>
        .test-row:hover {
            background: #f8fafc !important;
        }
        .test-row:has(input:checked) {
            background: rgba(16, 185, 129, 0.08) !important;
            border-left: 3px solid #10b981;
        }
        .test-row.hidden-row {
            display: none;
        }
        /* Custom glowing inputs */
        .user-form input:focus,
        .user-form select:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15) !important;
            background: #fff !important;
        }
        .search-icon-custom {
            transition: all 0.2s;
        }
        /* Input focus animates search icon */
        .user-form input:focus + .search-icon-custom {
            stroke: #6366f1 !important;
        }
        /* Button Hover Effects */
        .action-btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99,102,241,0.5) !important;
        }
        .action-btn-sec:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            background: #f8fafc !important;
        }
        .quick-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.08) !important;
            border-color: #cbd5e1 !important;
        }
    </style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ── NIC Auto-formatter ──
    const nicInput = document.getElementById('nicInput');
    if (nicInput) {
        nicInput.addEventListener('input', function (e) {
            let val = e.target.value.replace(/\D/g, ''); // keep only digits
            let formatted = '';
            if (val.length > 0) {
                formatted = val.substring(0, 5);
            }
            if (val.length > 5) {
                formatted += '-' + val.substring(5, 12);
            }
            if (val.length > 12) {
                formatted += '-' + val.substring(12, 13);
            }
            e.target.value = formatted;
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
        toggleManualDoctor();
    }

    // ── Keyboard Navigation: Enter / Arrow Keys ──
    const formInputs = Array.from(document.querySelectorAll('.user-form input:not([type="hidden"]):not(.test-checkbox), .user-form select'));
    formInputs.forEach(function(input, index) {
        input.addEventListener('keydown', function(e) {
            // Ignore for search/filter inputs unless specialized handling needed
            if (input.id === 'testSearchUnified') return;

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
                        // Forward on ArrowRight if it's not a text field or cursor is at the end
                        if (isSelect || isRadio) {
                            shouldNavigate = true;
                        } else if (isText) {
                            shouldNavigate = (input.selectionEnd === input.value.length);
                        }
                    }
                } else if (isBack) {
                    // Backward on ArrowLeft if it's not a text field or cursor is at the start
                    if (isSelect || isRadio) {
                        shouldNavigate = true;
                    } else if (isText) {
                        shouldNavigate = (input.selectionStart === 0);
                    }
                }

                if (shouldNavigate) {
                    e.preventDefault();
                    let nextIndex = index + (isForward ? 1 : -1);
                    
                    // Special handling for Radio Groups: skip other radios in same group when moving forward/backward globally?
                    // For now, simple indexing works since they are separate stops.
                    
                    while (nextIndex >= 0 && nextIndex < formInputs.length) {
                        const next = formInputs[nextIndex];
                        // Skip hidden, disabled, or readonly
                        if (next.offsetParent !== null && !next.disabled && !next.readOnly) {
                            next.focus();
                            if (next.tagName === 'INPUT' && ['text', 'number', 'email', 'tel'].includes(next.type)) {
                                next.select(); // Highlight content for quick edits
                            }
                            break;
                        }
                        nextIndex += (isForward ? 1 : -1);
                    }
                }
            }
        });
    });

    const checkboxes   = document.querySelectorAll('.test-checkbox');
    const totalEl      = document.getElementById('totalPrice');
    const countEl      = document.getElementById('selectedCount');
    const searchUnifiedInput = document.getElementById('testSearchUnified');
    const rows           = document.querySelectorAll('.test-row');
    const noResultsMsg   = document.getElementById('noResultsMsg');

    // ── Total price calculation ──
    const calcSubtotal   = document.getElementById('calcSubtotal');
    const calcNetTotal   = document.getElementById('calcNetTotal');
    const calcDueAmount  = document.getElementById('calcDueAmount');
    const discountRadios = document.querySelectorAll('.discount-radio');
    const discountValEl  = document.getElementById('calcDiscountValue');
    const paidAmountEl   = document.getElementById('calcPaidAmount');

    function updateTotal() {
        let subtotal = 0, count = 0;
        checkboxes.forEach(function (cb) {
            if (cb.checked) {
                const row = cb.closest('.test-row');
                subtotal += parseFloat(row.dataset.price) || 0;
                count++;
            }
        });
        
        // Tests table summary
        totalEl.textContent = subtotal.toLocaleString();
        countEl.textContent = count;
        const headerCountEl = document.getElementById('headerSelectedCount');
        if (headerCountEl) headerCountEl.textContent = count;

        // Billing Summary
        if (calcSubtotal) {
            calcSubtotal.textContent = subtotal.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 });
            
            let discVal = parseFloat(discountValEl.value) || 0;
            let discAmount = 0;
            const checkedRadio = document.querySelector('input[name="discount_type"]:checked');
            const discountType = checkedRadio ? checkedRadio.value : 'fixed';

            if (discountType === 'percentage') {
                discAmount = (subtotal * discVal) / 100;
            } else {
                discAmount = discVal;
            }

            let net = Math.max(0, subtotal - discAmount);
            calcNetTotal.textContent = Math.round(net).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 });

            let paid = parseFloat(paidAmountEl.value) || 0;
            let due = Math.max(0, Math.round(net) - paid);
            calcDueAmount.textContent = Math.round(due).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        }
    }

    discountRadios.forEach(function(radio) {
        radio.addEventListener('change', updateTotal);
    });
    if (discountValEl) discountValEl.addEventListener('input', updateTotal);
    if (paidAmountEl) paidAmountEl.addEventListener('input', updateTotal);

    checkboxes.forEach(function (cb) {
        cb.addEventListener('change', updateTotal);
    });
    updateTotal();

    // ── Dual Live search/filter by ID and Name ──
    var tableWrapper = document.getElementById('testsTableWrapper');
    var searchHintMsg = document.getElementById('searchHintMsg');

    function filterTests() {
        var query = searchUnifiedInput ? searchUnifiedInput.value.trim().toLowerCase() : '';
        var hasQuery  = query.length > 0;
        var visibleCount = 0;

        var hasChecked = Array.from(checkboxes).some(function(cb) { return cb.checked; });

        if (hasQuery || hasChecked) {
            tableWrapper.style.display = 'block';
            if (searchHintMsg) searchHintMsg.style.display = 'none';
        } else {
            tableWrapper.style.display = 'none';
            if (searchHintMsg) searchHintMsg.style.display = '';
            if (noResultsMsg) noResultsMsg.style.display = 'none';
            return;
        }

        var tbody = document.getElementById('testsTableBody');
        var rowsArray = Array.from(rows);

        rowsArray.forEach(function(row, index) {
            var testId   = row.dataset.testId ? row.dataset.testId.toLowerCase() : '';
            var testName = row.dataset.testName ? row.dataset.testName.toLowerCase() : '';
            var cb = row.querySelector('.test-checkbox');
            var isChecked = cb && cb.checked;
            
            var score = 0;
            
            if (hasQuery) {
                // Exact Match
                if (testName === query) {
                    score = 100;
                } 
                // ID Match
                else if (testId === query || ('#' + testId) === query) {
                    score = 90;
                } 
                // Starts With Match
                else if (testName.startsWith(query)) {
                    score = 80;
                } 
                // Word Boundary Match (e.g., "17-OH CBC" includes "-cbc" or " cbc")
                else if (testName.indexOf(' ' + query) !== -1 || testName.indexOf('-' + query) !== -1 || testName.indexOf('(' + query) !== -1) {
                    score = 60;
                } 
                // Substring Match
                else if (testName.indexOf(query) !== -1 || testId.indexOf(query) !== -1) {
                    score = 40;
                } 
                else {
                    score = 0; // Hide it if it doesn't match query, EVEN if checked.
                }

                if (score > 0 && isChecked) {
                    score = score / 1000; // Push selected items to the bottom of the list
                }
            } else {
                // No query: purely group checked items at the top.
                if (isChecked) {
                    score = 10;
                } else {
                    score = 0; // Hide unselected tests when there is no query
                }
            }
            
            row._score = score;
            row._originalIndex = index;

            if (score > 0) {
                row.classList.remove('hidden-row');
                visibleCount++;
            } else {
                row.classList.add('hidden-row');
            }
        });

        // Sort rows: higher score first. If tied, original order.
        rowsArray.sort(function(a, b) {
            if (b._score !== a._score) {
                return b._score - a._score;
            }
            return a._originalIndex - b._originalIndex;
        });

        // Detach and re-append in sorting order
        rowsArray.forEach(function(row) {
            tbody.appendChild(row);
        });

        if (noResultsMsg) {
            noResultsMsg.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    checkboxes.forEach(function (cb) {
        cb.addEventListener('change', function() {
            updateTotal();
            filterTests();
        });
    });

    // Helper to select the first visible unselected test
    function selectFirstVisibleTest() {
        var currentDomRows = document.getElementById('testsTableBody').querySelectorAll('.test-row');
        var visibleRows = Array.from(currentDomRows).filter(r => !r.classList.contains('hidden-row'));
        for (var i = 0; i < visibleRows.length; i++) {
            var cb = visibleRows[i].querySelector('.test-checkbox');
            if (cb && !cb.checked) {
                cb.checked = true;
                updateTotal();
                return true; 
            }
        }
        return false;
    }

    if (searchUnifiedInput) {
        searchUnifiedInput.addEventListener('input', filterTests);
        
        searchUnifiedInput.addEventListener('dblclick', function() {
            if (discountValEl) {
                discountValEl.focus();
                discountValEl.select();
                discountValEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        searchUnifiedInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.stopImmediatePropagation();
                e.preventDefault();
                const query = this.value.trim();
                if (query !== '') {
                    if (selectFirstVisibleTest()) {
                        this.value = ''; // Clear text to allow a fresh search immediately
                        filterTests();
                    }
                } else {
                    if (discountValEl) {
                        discountValEl.focus();
                        discountValEl.select();
                    }
                }
            }
        });
    }

    filterTests();
});

// Enter key triggers search
document.addEventListener('DOMContentLoaded', function() {
    var editInput = document.getElementById('editReportSearch');
    if (editInput) {
        let timeout = null;
        editInput.addEventListener('keyup', function(e) {
            clearTimeout(timeout);
            timeout = setTimeout(searchReport, 400); // 400ms debounce
        });
        
        editInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(timeout);
                searchReport();
            }
        });
        
        editInput.addEventListener('focus', function() {
            this.style.borderColor = '#f59e0b';
            this.style.boxShadow = '0 0 0 4px rgba(245,158,11,0.15)';
        });
        editInput.addEventListener('blur', function() {
            this.style.borderColor = '#fde68a';
            this.style.boxShadow = 'none';
        });
    }
});

// ── Patient Phone Autocomplete & Auto-Fill ──
document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('patientPhone');
    const autocompleteList = document.getElementById('phoneAutocompleteList');
    
    if (!phoneInput || !autocompleteList) return;

    let debounceTimer;

    phoneInput.addEventListener('input', function() {
        const query = this.value.trim();
        autocompleteList.innerHTML = '';
        
        if (query.length < 4) {
            autocompleteList.style.display = 'none';
            return;
        }

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            fetch(`/patient-search/autocomplete?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    autocompleteList.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(patient => {
                            const item = document.createElement('div');
                            item.style.padding = '10px 12px';
                            item.style.borderBottom = '1px solid #f1f5f9';
                            item.style.cursor = 'pointer';
                            item.style.transition = 'background 0.2s';
                            
                            // Highlight match pattern
                            // Regex to bold only matched sequence
                            const regex = new RegExp(`(${query})`, "gi");
                            const matchedPhone = patient.phone.replace(regex, "<strong>$1</strong>");

                            let lastVisitHtml = '';
                            if (patient.recent_test_name && patient.recent_test_date_formatted) {
                                lastVisitHtml = `
                                    <div style="font-size:11px;color:#10b981;margin-top:5px;display:flex;align-items:center;gap:4px">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:12px;height:12px"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        Last Test: <strong>${patient.recent_test_name}</strong> on ${patient.recent_test_date_formatted}
                                    </div>
                                `;
                            }

                            item.innerHTML = `
                                <div style="display:flex;justify-content:space-between;align-items:center">
                                    <div style="font-weight:700;color:#1e293b">${patient.name} <span style="font-weight:500;color:#64748b;font-size:12px;margin-left:4px">(${patient.mr_number})</span></div>
                                    <div style="font-size:13px;color:#6366f1;font-weight:600">${matchedPhone}</div>
                                </div>
                                <div style="font-size:12px;color:#64748b;margin-top:2px">
                                    ${patient.age}Y / ${patient.gender}
                                </div>
                                ${lastVisitHtml}
                            `;

                            item.addEventListener('mouseenter', () => item.style.backgroundColor = '#f8fafc');
                            item.addEventListener('mouseleave', () => item.style.backgroundColor = 'transparent');

                            // Handle Auto-fill
                            item.addEventListener('click', () => {
                                // Auto-fill standard fields
                                if (patient.name) document.querySelector('input[name="name"]').value = patient.name;
                                if (patient.phone) document.querySelector('input[name="phone"]').value = patient.phone;
                                if (patient.age) document.querySelector('input[name="age"]').value = patient.age;
                                if (patient.cnic) document.querySelector('input[name="cnic"]').value = patient.cnic;
                                if (patient.email) document.querySelector('input[name="email"]').value = patient.email;
                                if (patient.address) document.querySelector('input[name="address"]').value = patient.address;
                                if (patient.consultant_doctor) document.querySelector('input[name="consultant_doctor"]').value = patient.consultant_doctor;
                                
                                // Auto-fill dropdowns
                                if (patient.gender) {
                                    const genderSelect = document.querySelector('select[name="gender"]');
                                    if (genderSelect) genderSelect.value = patient.gender;
                                }
                                if (patient.blood_group) {
                                    const bloodSelect = document.querySelector('select[name="blood_group"]');
                                    if (bloodSelect) bloodSelect.value = patient.blood_group;
                                }
                                if (patient.marital_status) {
                                    const maritalSelect = document.querySelector('select[name="marital_status"]');
                                    if (maritalSelect) maritalSelect.value = patient.marital_status;
                                }
                                
                                // Auto-fill Doctor
                                const docSelect = document.getElementById('doctorSelect');
                                const docManual = document.getElementById('referringDoctorManual');
                                if (patient.doctor_id && docSelect) {
                                    docSelect.value = patient.doctor_id;
                                    docSelect.dispatchEvent(new Event('change'));
                                } else if (patient.referring_doctor && docSelect && docManual) {
                                    docSelect.value = 'other';
                                    docSelect.dispatchEvent(new Event('change'));
                                    docManual.value = patient.referring_doctor;
                                }

                                autocompleteList.style.display = 'none';
                            });

                            autocompleteList.appendChild(item);
                        });
                        autocompleteList.style.display = 'block';
                    } else {
                        autocompleteList.style.display = 'none';
                    }
                })
                .catch(err => console.error('Error fetching autocomplete:', err));
        }, 300);
    });

    // Hide dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!phoneInput.contains(e.target) && !autocompleteList.contains(e.target)) {
            autocompleteList.style.display = 'none';
        }
    });
});
</script>
@endsection
