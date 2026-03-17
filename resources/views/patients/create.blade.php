@extends('layouts.app')

@section('title', 'Register Patient')
@section('breadcrumb', 'Home / Patients / Register')

@section('content')
    {{-- Page Header with Gradient --}}
    <div style="background:linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);border-radius:16px;padding:32px 40px;margin-bottom:24px;position:relative;overflow:hidden;box-shadow:0 10px 25px -5px rgba(124,58,237,0.3)">
        <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,0.08)"></div>
        <div style="position:absolute;bottom:-20px;right:120px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.06)"></div>
        <h2 style="margin:0;color:#fff;font-size:28px;font-weight:800;position:relative;z-index:1;letter-spacing:-0.5px">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:12px;transform:translateY(-2px)"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
            {{ isset($labReport) ? 'Edit Lab Report #' . $labReport->report_number : 'Register New Patient' }}
        </h2>
        <p style="margin:8px 0 0 0;color:rgba(255,255,255,0.9);font-size:15px;position:relative;z-index:1;font-weight:500">
            {{ isset($labReport) ? 'Update patient and test details. Modifications will alter the patient record and invoice.' : 'Fill in the patient details to generate an MR Number. Complete the form to proceed.' }}
        </p>
    </div>



    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom:24px;border-left:5px solid #ef4444;background:#fef2f2;border-radius:10px;padding:18px 24px">
            <svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px;vertical-align:middle;margin-right:10px"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            <strong style="color:#b91c1c;font-size:15px">Please fix the errors below and try again.</strong>
        </div>
    @endif

    <form method="POST" action="{{ isset($labReport) ? route('lab-reports.update', $labReport) : route('patients.store') }}" class="user-form" style="width:100%;max-width:100%;display:block">
        @csrf
        @if(isset($labReport)) @method('PUT') @endif

        {{-- Patient Information Card --}}
        <div style="background:#fff;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 6px 20px rgba(0,0,0,0.05);margin-bottom:32px;overflow:hidden;width:100%">
            <div style="background:linear-gradient(135deg,#eef2ff,#e0e7ff);padding:24px 36px;border-bottom:2px solid #c7d2fe;display:flex;align-items:center;gap:14px">
                <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(99,102,241,0.3)">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <h3 style="margin:0;font-size:18px;font-weight:800;color:#312e81;letter-spacing:-0.2px">Patient Information</h3>
            </div>
            
            {{-- Form Fields Full-Screen Grid --}}
            <div style="padding:40px 36px">
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(350px, 1fr));gap:32px;width:100%">
                    {{-- Patient Name --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Patient Name <span style="color:#ef4444">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               placeholder="Enter patient full name" value="{{ old('name', isset($labReport) ? $labReport->patient->name : '') }}" required
                               style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('name')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Age --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Age <span style="color:#ef4444">*</span></label>
                        <input type="number" name="age" class="form-input @error('age') is-invalid @enderror"
                               placeholder="e.g. 34" value="{{ old('age', isset($labReport) ? $labReport->patient->age : '') }}" min="0" max="150" required
                               style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('age')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Gender --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Gender <span style="color:#ef4444">*</span></label>
                        <select name="gender" class="form-input form-select @error('gender') is-invalid @enderror" required
                                style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc;cursor:pointer">
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender', isset($labReport) ? $labReport->patient->gender : '') === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', isset($labReport) ? $labReport->patient->gender : '') === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender', isset($labReport) ? $labReport->patient->gender : '') === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Blood Group --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Blood Group <span style="color:#94a3b8;font-weight:500;font-size:13px">(optional)</span></label>
                        <select name="blood_group" class="form-input form-select @error('blood_group') is-invalid @enderror"
                                style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc;cursor:pointer">
                            <option value="">Select Blood Group</option>
                            @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                <option value="{{ $bg }}" {{ old('blood_group', isset($labReport) ? $labReport->patient->blood_group : '') === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                            @endforeach
                        </select>
                        @error('blood_group')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Marital Status --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Marital Status <span style="color:#94a3b8;font-weight:500;font-size:13px">(optional)</span></label>
                        <select name="marital_status" class="form-input form-select @error('marital_status') is-invalid @enderror"
                                style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc;cursor:pointer">
                            <option value="">Select Status</option>
                            @foreach(['Single', 'Married', 'Divorced', 'Widowed'] as $ms)
                                <option value="{{ $ms }}" {{ old('marital_status', isset($labReport) ? $labReport->patient->marital_status : '') === $ms ? 'selected' : '' }}>{{ $ms }}</option>
                            @endforeach
                        </select>
                        @error('marital_status')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Phone Number <span style="color:#ef4444">*</span></label>
                        <input type="text" name="phone" class="form-input @error('phone') is-invalid @enderror"
                               placeholder="e.g. 0300-1234567" value="{{ old('phone', isset($labReport) ? $labReport->patient->phone : '') }}" required
                               style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('phone')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- CNIC --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">CNIC <span style="color:#94a3b8;font-weight:500;font-size:13px">(optional)</span></label>
                        <input type="text" name="cnic" class="form-input @error('cnic') is-invalid @enderror"
                               placeholder="e.g. 35202-1234567-1" value="{{ old('cnic', isset($labReport) ? $labReport->patient->cnic : '') }}"
                               style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('cnic')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    {{-- Email --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Email <span style="color:#94a3b8;font-weight:500;font-size:13px">(optional)</span></label>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                               placeholder="patient@example.com" value="{{ old('email', isset($labReport) ? $labReport->patient->email : '') }}"
                               style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('email')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Referring Doctor --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Referring Doctor <span style="color:#94a3b8;font-weight:500;font-size:13px">(optional)</span></label>
                        <select name="doctor_id" id="doctorSelect" class="form-input form-select @error('doctor_id') is-invalid @enderror"
                                style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc;cursor:pointer">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}" {{ old('doctor_id', isset($labReport) ? $labReport->patient->doctor_id : '') == $doc->id ? 'selected' : '' }}>
                                    {{ $doc->doctor_name }}
                                </option>
                            @endforeach
                            <option value="other" {{ old('doctor_id', (isset($labReport) && !$labReport->patient->doctor_id && $labReport->patient->referring_doctor) ? 'other' : '') === 'other' ? 'selected' : '' }}>— Not Listed (type manually) —</option>
                        </select>
                        @error('doctor_id')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                        <input type="text" name="referring_doctor" id="referringDoctorManual"
                               class="form-input @error('referring_doctor') is-invalid @enderror"
                               placeholder="Enter doctor name manually"
                               value="{{ old('referring_doctor', isset($labReport) ? $labReport->patient->referring_doctor : '') }}"
                               style="margin-top:12px;display:none;width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;outline:none;background:#f8fafc">
                        @error('referring_doctor')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    {{-- Consultant Doctor --}}
                    <div class="form-group">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Consultant Doctor <span style="color:#94a3b8;font-weight:500;font-size:13px">(optional)</span></label>
                        <input type="text" name="consultant_doctor" class="form-input @error('consultant_doctor') is-invalid @enderror"
                               placeholder="Enter consultant doctor" value="{{ old('consultant_doctor', isset($labReport) ? $labReport->patient->consultant_doctor : '') }}"
                               style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('consultant_doctor')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Address (full width) --}}
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Full Address <span style="color:#94a3b8;font-weight:500;font-size:13px">(optional)</span></label>
                        <input type="text" name="address" class="form-input @error('address') is-invalid @enderror"
                               placeholder="Enter complete address" value="{{ old('address', isset($labReport) ? $labReport->patient->address : '') }}"
                               style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;transition:all 0.2s;outline:none;background:#f8fafc">
                        @error('address')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Tests to Perform Card --}}
        <div style="background:#fff;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 6px 20px rgba(0,0,0,0.05);margin-bottom:36px;overflow:hidden;width:100%">
            <div style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);padding:24px 36px;border-bottom:2px solid #a7f3d0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px">
                <div style="display:flex;align-items:center;gap:14px">
                    <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#10b981,#059669);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(16,185,129,0.3)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6v11l-3 3-3-3V3z"/><path d="M6 21h12"/></svg>
                    </div>
                    <h3 style="margin:0;font-size:18px;font-weight:800;color:#065f46;letter-spacing:-0.2px">Tests to Perform</h3>
                </div>
                <span style="color:#047857;font-size:14px;font-weight:600">Select the lab tests for this patient</span>
            </div>
            <div style="padding:40px 36px">
                @if($tests->count() > 0)
                    {{-- Search Box --}}
                    <div style="margin-bottom:28px;display:flex;gap:20px;flex-wrap:wrap">
                        <div style="flex:1;min-width:300px;position:relative">
                            <svg viewBox="0 0 24 24" fill="none" class="search-icon-custom" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position:absolute;left:18px;top:50%;transform:translateY(-50%);width:20px;height:20px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" id="testSearchId" class="form-input" placeholder="Search by Test ID (Press Enter to jump)..."
                                   style="width:100%;height:52px;padding:0 20px 0 52px;border:2px solid #a7f3d0;border-radius:12px;font-size:15px;outline:none;background:#f0fdf4;transition:all 0.2s">
                        </div>
                        <div style="flex:2;min-width:300px;position:relative">
                            <svg viewBox="0 0 24 24" fill="none" class="search-icon-custom" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position:absolute;left:18px;top:50%;transform:translateY(-50%);width:20px;height:20px"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                            <input type="text" id="testSearchName" class="form-input" placeholder="Search by Test Name or Category..."
                                   style="width:100%;height:52px;padding:0 20px 0 52px;border:2px solid #a7f3d0;border-radius:12px;font-size:15px;outline:none;background:#f0fdf4;transition:all 0.2s">
                        </div>
                    </div>

                    <div class="table-wrapper" id="testsTableWrapper" style="display:none;border-radius:12px;overflow:hidden;border:2px solid #e2e8f0">
                        <table class="data-table" id="testsTable" style="width:100%;border-collapse:collapse">
                            <thead>
                                <tr style="background:linear-gradient(135deg,#10b981,#059669)">
                                    <th style="width:60px;padding:16px;color:#fff;font-weight:700;letter-spacing:0.5px;text-align:center">Select</th>
                                    <th style="width:90px;padding:16px;color:#fff;font-weight:700;letter-spacing:0.5px;text-align:left">Test ID</th>
                                    <th style="padding:16px;color:#fff;font-weight:700;letter-spacing:0.5px;text-align:left">Test Name</th>
                                    <th style="padding:16px;color:#fff;font-weight:700;letter-spacing:0.5px;text-align:left">Category</th>
                                    <th style="padding:16px;text-align:right;color:#fff;font-weight:700;letter-spacing:0.5px">Price (₨)</th>
                                </tr>
                            </thead>
                            <tbody id="testsTableBody">
                                @foreach($tests as $test)
                                    @php $selectedTestIds = isset($labReport) ? $labReport->results->pluck('test_id')->toArray() : []; @endphp
                                    <tr class="test-row" data-price="{{ $test->price }}" data-test-id="{{ $test->id }}" data-test-name="{{ strtolower($test->name) }}" style="border-bottom:1px solid #f1f5f9;transition:background 0.2s">
                                        <td style="padding:16px;text-align:center">
                                            <input type="checkbox"
                                                   name="test_ids[]"
                                                   value="{{ $test->id }}"
                                                   class="test-checkbox"
                                                   id="test_{{ $test->id }}"
                                                   {{ in_array($test->id, old('test_ids', $selectedTestIds)) ? 'checked' : '' }}
                                                   style="width:22px;height:22px;cursor:pointer;accent-color:#10b981">
                                        </td>
                                        <td style="padding:16px">
                                            <label for="test_{{ $test->id }}" style="cursor:pointer;font-weight:700;color:#6366f1;font-size:15px">
                                                #{{ $test->id }}
                                            </label>
                                        </td>
                                        <td style="padding:16px">
                                            <label for="test_{{ $test->id }}" style="cursor:pointer;font-weight:600;color:#1e293b;font-size:15px">
                                                {{ $test->name }}
                                                @if($test->short_name)
                                                    <span style="color:#64748b;font-weight:500;margin-left:6px">({{ $test->short_name }})</span>
                                                @endif
                                            </label>
                                        </td>
                                        <td style="padding:16px">
                                            <span style="color:#64748b;font-size:14px;background:#f1f5f9;padding:6px 12px;border-radius:20px;font-weight:500">{{ $test->category?->name ?? '—' }}</span>
                                        </td>
                                        <td style="padding:16px;text-align:right;font-weight:700;color:#0f172a;font-size:15px">
                                            ₨ {{ number_format($test->price, 0) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background:linear-gradient(135deg,#eef2ff,#e0e7ff)">
                                    <td colspan="4" style="text-align:right;font-weight:800;padding:20px 24px;color:#312e81;font-size:16px">
                                        Total (<span id="selectedCount">0</span> selected):
                                    </td>
                                    <td style="text-align:right;font-weight:800;font-size:22px;color:#6366f1;padding:20px 24px">
                                        ₨ <span id="totalPrice">0</span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div id="noResultsMsg" style="display:none;text-align:center;padding:32px;color:#64748b;font-size:15px;font-weight:500">
                        No tests match your search criteria.
                    </div>
                    <div id="searchHintMsg" style="text-align:center;padding:50px 20px;color:#64748b;font-size:15px;font-weight:500">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:10px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Type a Test ID or Name above to instantly search and select tests.
                    </div>
                @else
                    <div style="text-align:center;padding:50px;color:#64748b">
                        <span style="font-size:16px;font-weight:500">No tests available in the system.</span><br><br>
                        <a href="{{ route('test-management.tests.create') }}" style="display:inline-block;padding:12px 24px;background:#6366f1;color:#fff;border-radius:10px;text-decoration:none;font-weight:600;box-shadow:0 4px 10px rgba(99,102,241,0.3)">Add Tests Now</a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Billing Summary Card --}}
        <div style="background:#fff;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 6px 20px rgba(0,0,0,0.05);margin-bottom:36px;overflow:hidden;width:100%">
            <div style="background:linear-gradient(135deg,#fef3c7,#fde68a);padding:20px 36px;border-bottom:2px solid #fde047;display:flex;align-items:center;gap:14px">
                <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(245,158,11,0.3)">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <h3 style="margin:0;font-size:18px;font-weight:800;color:#92400e;letter-spacing:-0.2px">Billing Summary</h3>
            </div>
            <div style="padding:40px 36px">
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:32px;width:100%">
                    
                    {{-- Subtotal --}}
                    <div style="background:#f8fafc;padding:20px;border-radius:12px;border:1px solid #e2e8f0">
                        <label style="font-weight:700;color:#64748b;font-size:13px;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:8px">Subtotal</label>
                        <div style="font-size:24px;font-weight:800;color:#0f172a">₨ <span id="calcSubtotal">0</span></div>
                    </div>

                    {{-- Discount --}}
                    <div>
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Discount</label>
                        <div style="display:flex;gap:15px;margin-bottom:12px;align-items:center;background:#f8fafc;padding:8px 16px;border-radius:12px;border:1px solid #e2e8f0;width:fit-content">
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;color:#1e293b;font-size:14px">
                                <input type="radio" name="discount_type" value="fixed" class="discount-radio" style="width:16px;height:16px;accent-color:#4f46e5" {{ old('discount_type', isset($invoice) ? $invoice->discount_type : 'fixed') === 'fixed' ? 'checked' : '' }}>
                                Fixed (₨)
                            </label>
                            <div style="width:1px;height:20px;background:#cbd5e1"></div>
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;color:#1e293b;font-size:14px">
                                <input type="radio" name="discount_type" value="percentage" class="discount-radio" style="width:16px;height:16px;accent-color:#4f46e5" {{ old('discount_type', isset($invoice) ? $invoice->discount_type : '') === 'percentage' ? 'checked' : '' }}>
                                Percent (%)
                            </label>
                        </div>
                        <input type="number" name="discount_value" id="calcDiscountValue" class="form-input @error('discount_value') is-invalid @enderror" min="0" step="0.01" value="{{ old('discount_value', isset($invoice) ? $invoice->discount_value : '') }}" placeholder="Enter discount amount" style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:15px;color:#1e293b;outline:none;background:#f8fafc;transition:border-color 0.2s">
                        @error('discount_value')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Net Total --}}
                    <div style="background:#eff6ff;padding:20px;border-radius:12px;border:1px solid #bfdbfe;position:relative;overflow:hidden">
                        <div style="position:absolute;top:-10px;right:-10px;width:60px;height:60px;background:#dbeafe;border-radius:50%;opacity:0.6"></div>
                        <label style="font-weight:700;color:#3b82f6;font-size:13px;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:8px;position:relative;z-index:1">Net Total</label>
                        <div style="font-size:28px;font-weight:800;color:#1d4ed8;position:relative;z-index:1">₨ <span id="calcNetTotal">0</span></div>
                    </div>

                    {{-- Paid Amount --}}
                    <div>
                        <label class="form-label" style="font-weight:700;color:#334155;font-size:14px;margin-bottom:10px;display:block">Paid Amount <span style="color:#10b981;font-weight:500;font-size:13px">(Advance)</span></label>
                        <input type="number" name="paid_amount" id="calcPaidAmount" class="form-input @error('paid_amount') is-invalid @enderror" min="0" step="0.01" value="{{ old('paid_amount', isset($invoice) ? $invoice->paid_amount : '') }}" placeholder="0" style="width:100%;height:52px;padding:0 18px;border:2px solid #cbd5e1;border-radius:12px;font-size:18px;font-weight:700;color:#059669;outline:none;background:#f0fdf4">
                        @error('paid_amount')
                            <span class="form-error" style="color:#ef4444;font-size:13px;margin-top:6px;display:block;font-weight:500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Due Amount --}}
                    <div style="background:#fef2f2;padding:20px;border-radius:12px;border:1px solid #fecaca">
                        <label style="font-weight:700;color:#ef4444;font-size:13px;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:8px">Due Amount</label>
                        <div style="font-size:24px;font-weight:800;color:#b91c1c">₨ <span id="calcDueAmount">0</span></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Huge Action Buttons Stack --}}
        <div style="display:flex;gap:16px;flex-wrap:wrap;padding-bottom:40px;width:100%">
            {{-- Big Primary Button --}}
            <button type="submit" name="action" value="save_and_result" style="display:inline-flex;align-items:center;gap:12px;padding:20px 32px;border-radius:14px;font-size:17px;font-weight:700;cursor:pointer;border:none;color:#fff;background:linear-gradient(135deg,#4f46e5,#7c3aed);flex:2;min-width:300px;justify-content:center;transition:all 0.2s;box-shadow:0 6px 20px rgba(99,102,241,0.4)" class="action-btn-main">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                {{ isset($labReport) ? 'Update Report & View' : 'Register & Go to Result Entry' }}
            </button>
            
            {{-- Secondary Buttons --}}
            <button type="submit" name="action" value="save_and_bill" style="display:inline-flex;align-items:center;gap:10px;padding:20px 32px;border-radius:14px;font-size:16px;font-weight:700;cursor:pointer;border:2px solid #f59e0b;color:#d97706;background:#fff;flex:1;min-width:260px;justify-content:center;transition:all 0.2s" class="action-btn-sec">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/>
                </svg>
                {{ isset($labReport) ? 'Update & Refresh Bill' : 'Register & Generate Bill' }}
            </button>

            <button type="submit" name="action" value="save" style="display:inline-flex;align-items:center;gap:10px;padding:20px 32px;border-radius:14px;font-size:16px;font-weight:700;cursor:pointer;border:2px solid #10b981;color:#059669;background:#fff;flex:1;min-width:250px;justify-content:center;transition:all 0.2s" class="action-btn-sec">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
                </svg>
                {{ isset($labReport) ? 'Update Record Only' : 'Register Only' }}
            </button>

            <a href="{{ route('patients.index') }}" style="display:inline-flex;align-items:center;gap:10px;padding:20px 32px;border-radius:14px;font-size:16px;font-weight:700;background:#f1f5f9;color:#475569;text-decoration:none;transition:all 0.2s;flex:0.5;min-width:150px;justify-content:center" class="action-btn-sec">Cancel</a>
        </div>
    </form>

    @if(auth()->check() && auth()->user()->isAdmin())
    {{-- Quick Edit Report Section (Admin Only) --}}
    <div style="background:#fff;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 6px 20px rgba(0,0,0,0.05);margin-bottom:36px;overflow:hidden;width:100%;text-align:center;padding:30px">
        <h3 style="margin:0 0 10px 0;font-size:20px;font-weight:800;color:#92400e;letter-spacing:-0.2px">Quick Edit Report</h3>
        <p style="color:#b45309;font-size:15px;font-weight:500;margin:0 0 20px 0">Instantly search and edit an existing lab report.</p>
        <button type="button" onclick="openQuickEditModal()" style="display:inline-flex;align-items:center;gap:10px;height:52px;padding:0 32px;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;border:none;color:#fff;background:linear-gradient(135deg,#f59e0b,#d97706);transition:all 0.2s;box-shadow:0 6px 15px rgba(245,158,11,0.3)" class="action-btn-main">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            Open Quick Edit
        </button>
    </div>

    {{-- Quick Edit Modal --}}
    <div id="quickEditModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s">
        <div style="background:#fff;border-radius:20px;width:90%;max-width:600px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);transform:scale(0.95) translateY(20px);transition:all 0.3s cubic-bezier(0.175,0.885,0.32,1.275);overflow:hidden" id="quickEditModalContent">
            {{-- Modal Header --}}
            <div style="background:linear-gradient(135deg,#fef3c7,#fde68a);padding:24px 32px;border-bottom:2px solid #fde047;display:flex;align-items:center;justify-content:space-between">
                <div style="display:flex;align-items:center;gap:14px">
                    <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(245,158,11,0.3)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </div>
                    <div>
                        <h3 style="margin:0;font-size:20px;font-weight:800;color:#92400e;letter-spacing:-0.2px">Quick Edit Report</h3>
                        <p style="margin:2px 0 0 0;color:#b45309;font-size:13px;font-weight:600">Search and edit an existing report</p>
                    </div>
                </div>
                <button type="button" onclick="closeQuickEditModal()" style="background:none;border:none;color:#d97706;cursor:pointer;padding:8px;border-radius:8px;display:flex;align-items:center;justify-content:center;transition:background 0.2s" onmouseover="this.style.background='rgba(217,119,6,0.1)'" onmouseout="this.style.background='none'">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            {{-- Modal Body --}}
            <div style="padding:32px">
                <label style="font-weight:700;color:#334155;font-size:15px;margin-bottom:12px;display:block">Search by MR Number or Report Number</label>
                <input type="text" id="editReportSearch" placeholder="e.g. LAB-2026-00001 or REP-2026-00001" style="width:100%;height:56px;padding:0 20px;border:2px solid #fde68a;border-radius:14px;font-size:16px;color:#1e293b;outline:none;background:#fffbeb;transition:all 0.2s">
                <div id="editReportResult" style="margin-top:16px;display:none"></div>
                
                <div style="margin-top:28px;display:flex;gap:12px;justify-content:flex-end">
                    <a href="{{ route('lab-reports.index') }}" style="height:48px;padding:0 24px;border-radius:12px;font-size:15px;font-weight:700;border:2px solid #e2e8f0;color:#64748b;background:#f8fafc;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:all 0.2s;white-space:nowrap" class="action-btn-sec">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        View All
                    </a>
                    <button type="button" onclick="searchReport()" style="height:48px;padding:0 28px;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;border:none;color:#fff;background:linear-gradient(135deg,#f59e0b,#d97706);transition:all 0.2s;box-shadow:0 4px 10px rgba(245,158,11,0.3)" class="action-btn-main">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:8px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Search & Edit
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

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

    // ── Enter key moves to next field in the form ──
    const formInputs = Array.from(document.querySelectorAll('.user-form input:not([type="hidden"]):not(.test-checkbox), .user-form select'));
    formInputs.forEach(function(input, index) {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                if (input.id === 'testSearchId' || input.id === 'testSearchName') {
                    // Let specific listeners handle Enter for search inputs
                    return;
                }
                e.preventDefault();
                var nextIndex = index + 1;
                while (nextIndex < formInputs.length) {
                    var next = formInputs[nextIndex];
                    if (next.offsetParent !== null) { // Skip hidden elements
                        next.focus();
                        break;
                    }
                    nextIndex++;
                }
            }
        });
    });

    const checkboxes   = document.querySelectorAll('.test-checkbox');
    const totalEl      = document.getElementById('totalPrice');
    const countEl      = document.getElementById('selectedCount');
    const searchIdInput  = document.getElementById('testSearchId');
    const searchNameInput= document.getElementById('testSearchName');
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
        var idQuery   = searchIdInput ? searchIdInput.value.trim().toLowerCase() : '';
        var nameQuery = searchNameInput ? searchNameInput.value.trim().toLowerCase() : '';
        var hasQuery  = idQuery.length > 0 || nameQuery.length > 0;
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

        rows.forEach(function (row) {
            var testId   = row.dataset.testId;
            var testName = row.dataset.testName;
            var cb = row.querySelector('.test-checkbox');
            var isChecked = cb && cb.checked;
            
            if (isChecked) {
                row.classList.remove('hidden-row');
                visibleCount++;
                return;
            }

            if (!hasQuery) {
                row.classList.add('hidden-row');
                return;
            }

            var idMatches   = !idQuery || testId.indexOf(idQuery) !== -1 || ('#' + testId).indexOf(idQuery) !== -1;
            var nameMatches = !nameQuery || testName.indexOf(nameQuery) !== -1;

            if (idMatches && nameMatches) {
                row.classList.remove('hidden-row');
                visibleCount++;
            } else {
                row.classList.add('hidden-row');
            }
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
        var visibleRows = Array.from(rows).filter(r => !r.classList.contains('hidden-row'));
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

    if (searchIdInput) {
        // Change border color on focus
        searchIdInput.addEventListener('focus', function() {
            this.style.borderColor = '#6366f1';
        });
        searchIdInput.addEventListener('blur', function() {
            this.style.borderColor = '#a7f3d0';
        });
        
        searchIdInput.addEventListener('input', filterTests);
        
        // Double Click to jump to Billing Summary
        searchIdInput.addEventListener('dblclick', function() {
            if (discountValEl) {
                discountValEl.focus();
                discountValEl.select();
                discountValEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        searchIdInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const query = this.value.trim();
                
                if (query !== '') {
                    // Try to select test
                    if (selectFirstVisibleTest()) {
                        this.value = '';
                        filterTests();
                    }
                } else {
                    // Empty Enter => Jump to Billing Summary (satisfies "Enter Press Twice" logic)
                    if (discountValEl) {
                        discountValEl.focus();
                        discountValEl.select();
                        discountValEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            }
        });
    }
    
    if (searchNameInput) {
        searchNameInput.addEventListener('focus', function() {
            this.style.borderColor = '#6366f1';
        });
        searchNameInput.addEventListener('blur', function() {
            this.style.borderColor = '#a7f3d0';
        });
        
        searchNameInput.addEventListener('input', filterTests);
        searchNameInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (this.value.trim() !== '') {
                    selectFirstVisibleTest();
                    this.value = '';
                    filterTests();
                }
            }
        });
    }

    filterTests();
});

// ── Quick Edit Report Live Search ──
function searchReport() {
    var editInput = document.getElementById('editReportSearch');
    if (!editInput) return;
    
    var query = editInput.value.trim();
    var resultDiv = document.getElementById('editReportResult');
    
    if (query === '') {
        if (resultDiv) {
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = '<div style="padding:16px 20px;background:#fef2f2;border-radius:12px;border:1px solid #fecaca;color:#b91c1c;font-weight:600;font-size:15px;display:flex;align-items:center;gap:10px"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Please enter a report number or MR number to search.</div>';
        }
        return;
    }
    
    // Show Searching indicator
    if (resultDiv) {
        resultDiv.style.display = 'block';
        resultDiv.innerHTML = '<div style="padding:16px;text-align:center;color:#64748b;font-weight:500;">Searching...</div>';
    }
    
    fetch('/api/search-reports?q=' + encodeURIComponent(query))
        .then(res => res.json())
        .then(data => {
            if (!resultDiv) return;
            if (data.length === 0) {
                resultDiv.innerHTML = '<div style="padding:16px 20px;background:#fef2f2;border-radius:12px;border:1px solid #fecaca;color:#b91c1c;font-weight:500;">No reports found for "'+query+'".</div>';
                return;
            }
            
            let html = '<div style="display:flex;flex-direction:column;gap:8px;max-height:300px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:12px;padding:8px;background:#f8fafc;">';
            data.forEach(report => {
                html += `
                    <a href="/lab-reports/${report.id}/edit" style="display:block;padding:12px 16px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;text-decoration:none;color:#1e293b;transition:all 0.2s" onmouseover="this.style.borderColor='#fbbf24';this.style.boxShadow='0 4px 6px rgba(251,191,36,0.1)'" onmouseout="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        <div style="font-weight:800;color:#92400e;margin-bottom:6px;font-size:16px">${report.report_number}</div>
                        <div style="font-size:14px;color:#475569;display:flex;flex-wrap:wrap;gap:12px">
                            <span><strong style="color:#334155">MR:</strong> ${report.mr_number || 'N/A'}</span>
                            <span><strong style="color:#334155">Name:</strong> ${report.patient_name || 'N/A'}</span>
                            <span><strong style="color:#334155">Date:</strong> ${report.date || 'N/A'}</span>
                        </div>
                    </a>
                `;
            });
            html += '</div>';
            resultDiv.innerHTML = html;
        })
        .catch(err => {
            if (resultDiv) resultDiv.innerHTML = '<div style="padding:16px;color:#ef4444;font-weight:600;">Error searching reports. Please try again.</div>';
        });
}

// ── Quick Edit Modal Controls ──
function openQuickEditModal() {
    var modal = document.getElementById('quickEditModal');
    var content = document.getElementById('quickEditModalContent');
    var searchInput = document.getElementById('editReportSearch');
    var resultDiv = document.getElementById('editReportResult');
    
    if (modal && content) {
        modal.style.display = 'flex';
        // Reset any previous errors/inputs
        if (searchInput) {
            searchInput.value = '';
            searchInput.style.borderColor = '#fde68a';
            searchInput.style.boxShadow = 'none';
        }
        if (resultDiv) {
            resultDiv.style.display = 'none';
        }
        
        // Trigger animation
        setTimeout(function() {
            modal.style.opacity = '1';
            content.style.transform = 'scale(1) translateY(0)';
            if (searchInput) searchInput.focus();
        }, 10);
    }
}

function closeQuickEditModal() {
    var modal = document.getElementById('quickEditModal');
    var content = document.getElementById('quickEditModalContent');
    
    if (modal && content) {
        modal.style.opacity = '0';
        content.style.transform = 'scale(0.95) translateY(20px)';
        
        setTimeout(function() {
            modal.style.display = 'none';
        }, 300); // Wait for transition to finish
    }
}

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    var modal = document.getElementById('quickEditModal');
    if (event.target === modal) {
        closeQuickEditModal();
    }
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
</script>
@endsection
