@extends('layouts.app')

@section('title', 'Register Patient')
@section('breadcrumb', 'Home / Patients / Register')

@section('content')
    <div class="page-header">
        <h2>Register New Patient</h2>
        <p>Fill in the patient details below. MR Number will be generated automatically.</p>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            Please fix the errors below and try again.
        </div>
    @endif

    <form method="POST" action="{{ route('patients.store') }}" class="user-form">
        @csrf

        {{-- Patient Information Card --}}
        <div class="card" style="margin-bottom:1.5rem">
            <div class="card-header">
                <h3>Patient Information</h3>
            </div>
            <div class="card-body">
                <div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
                    {{-- Patient Name --}}
                    <div class="form-group">
                        <label class="form-label">Patient Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                               placeholder="Enter patient full name" value="{{ old('name') }}" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Age --}}
                    <div class="form-group">
                        <label class="form-label">Age <span class="required">*</span></label>
                        <input type="number" name="age" class="form-input @error('age') is-invalid @enderror"
                               placeholder="e.g. 34" value="{{ old('age') }}" min="0" max="150" required>
                        @error('age')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Gender --}}
                    <div class="form-group">
                        <label class="form-label">Gender <span class="required">*</span></label>
                        <select name="gender" class="form-input form-select @error('gender') is-invalid @enderror" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Blood Group --}}
                    <div class="form-group">
                        <label class="form-label">Blood Group <span class="optional">(optional)</span></label>
                        <select name="blood_group" class="form-input form-select @error('blood_group') is-invalid @enderror">
                            <option value="">Select Blood Group</option>
                            @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                <option value="{{ $bg }}" {{ old('blood_group') === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                            @endforeach
                        </select>
                        @error('blood_group')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Marital Status --}}
                    <div class="form-group">
                        <label class="form-label">Marital Status <span class="optional">(optional)</span></label>
                        <select name="marital_status" class="form-input form-select @error('marital_status') is-invalid @enderror">
                            <option value="">Select Status</option>
                            @foreach(['Single', 'Married', 'Divorced', 'Widowed'] as $ms)
                                <option value="{{ $ms }}" {{ old('marital_status') === $ms ? 'selected' : '' }}>{{ $ms }}</option>
                            @endforeach
                        </select>
                        @error('marital_status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="text" name="phone" class="form-input @error('phone') is-invalid @enderror"
                               placeholder="e.g. 0300-1234567" value="{{ old('phone') }}" required>
                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- CNIC --}}
                    <div class="form-group">
                        <label class="form-label">CNIC <span class="optional">(optional)</span></label>
                        <input type="text" name="cnic" class="form-input @error('cnic') is-invalid @enderror"
                               placeholder="e.g. 35202-1234567-1" value="{{ old('cnic') }}">
                        @error('cnic')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    {{-- Email --}}
                    <div class="form-group">
                        <label class="form-label">Email <span class="optional">(optional)</span></label>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                               placeholder="patient@example.com" value="{{ old('email') }}">
                        @error('email')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Referring Doctor --}}
                    <div class="form-group">
                        <label class="form-label">Referring Doctor <span class="optional">(optional)</span></label>
                        <select name="doctor_id" id="doctorSelect" class="form-input form-select @error('doctor_id') is-invalid @enderror">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}" {{ old('doctor_id') == $doc->id ? 'selected' : '' }}>
                                    {{ $doc->doctor_name }}
                                </option>
                            @endforeach
                            <option value="other" {{ old('doctor_id') === 'other' ? 'selected' : '' }}>— Not Listed (type manually) —</option>
                        </select>
                        @error('doctor_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <input type="text" name="referring_doctor" id="referringDoctorManual"
                               class="form-input @error('referring_doctor') is-invalid @enderror"
                               placeholder="Enter doctor name manually"
                               value="{{ old('referring_doctor') }}"
                               style="margin-top:0.5rem;display:none">
                        @error('referring_doctor')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    {{-- Consultant Doctor --}}
                    <div class="form-group">
                        <label class="form-label">Consultant Doctor <span class="optional">(optional)</span></label>
                        <input type="text" name="consultant_doctor" class="form-input @error('consultant_doctor') is-invalid @enderror"
                               placeholder="Enter consultant doctor" value="{{ old('consultant_doctor') }}">
                        @error('consultant_doctor')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label">Address <span class="optional">(optional)</span></label>
                        <input type="text" name="address" class="form-input @error('address') is-invalid @enderror"
                               placeholder="Enter address" value="{{ old('address') }}">
                        @error('address')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Tests to Perform Card --}}
        <div class="card" style="margin-bottom:1.5rem">
            <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                <h3>Tests to Perform</h3>
                <span style="color:var(--text-secondary);font-size:0.85rem">Select the lab tests for this patient</span>
            </div>
            <div class="card-body">
                @if($tests->count() > 0)
                    {{-- Split Search Box --}}
                    <div style="margin-bottom:1rem; display: flex; gap: 1rem; flex-wrap: wrap;">
                        <input type="text" id="testSearchId" class="form-input" placeholder="Search by Test ID (Press Enter to jump)..." style="max-width:250px">
                        <input type="text" id="testSearchName" class="form-input" placeholder="Search by Test Name..." style="flex: 1; max-width:400px">
                    </div>

                    <div class="table-wrapper" id="testsTableWrapper" style="display:none">
                        <table class="data-table" id="testsTable">
                            <thead>
                                <tr>
                                    <th style="width:50px">Select</th>
                                    <th style="width:70px">ID</th>
                                    <th>Test Name</th>
                                    <th>Category</th>
                                    <th style="text-align:right">Price (₨)</th>
                                </tr>
                            </thead>
                            <tbody id="testsTableBody">
                                @foreach($tests as $test)
                                    <tr class="test-row" data-price="{{ $test->price }}" data-test-id="{{ $test->id }}" data-test-name="{{ strtolower($test->name) }}">
                                        <td style="text-align:center">
                                            <input type="checkbox"
                                                   name="test_ids[]"
                                                   value="{{ $test->id }}"
                                                   class="test-checkbox"
                                                   id="test_{{ $test->id }}"
                                                   {{ in_array($test->id, old('test_ids', [])) ? 'checked' : '' }}>
                                        </td>
                                        <td>
                                            <label for="test_{{ $test->id }}" style="cursor:pointer;font-weight:600;color:var(--primary,#6366f1)">
                                                #{{ $test->id }}
                                            </label>
                                        </td>
                                        <td>
                                            <label for="test_{{ $test->id }}" style="cursor:pointer;font-weight:500">
                                                {{ $test->name }}
                                                @if($test->short_name)
                                                    <span style="color:var(--text-secondary);font-weight:normal">({{ $test->short_name }})</span>
                                                @endif
                                            </label>
                                        </td>
                                        <td>
                                            <span style="color:var(--text-secondary)">{{ $test->category?->name ?? '—' }}</span>
                                        </td>
                                        <td style="text-align:right;font-weight:600">
                                            ₨ {{ number_format($test->price, 0) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background:var(--bg-hover,#f9fafb)">
                                    <td colspan="4" style="text-align:right;font-weight:600;padding:12px 16px">
                                        Total (<span id="selectedCount">0</span> tests):
                                    </td>
                                    <td style="text-align:right;font-weight:700;font-size:1.1rem;color:var(--primary,#6366f1);padding:12px 16px">
                                        ₨ <span id="totalPrice">0</span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div id="noResultsMsg" style="display:none;text-align:center;padding:1rem;color:var(--text-secondary)">
                        No tests match your search.
                    </div>
                    <div id="searchHintMsg" style="text-align:center;padding:2rem 1rem;color:var(--text-secondary);font-size:0.9rem">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px;opacity:0.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Type a Test ID or Name above to search and select tests.
                    </div>
                @else
                    <div style="text-align:center;padding:2rem;color:var(--text-secondary)">
                        No tests available. <a href="{{ route('tests.create') }}">Add tests first</a>.
                    </div>
                @endif
            </div>
        </div>

        @error('test_ids')
            <div class="alert alert-danger" style="margin-bottom:1rem">{{ $message }}</div>
        @enderror

        <div class="form-actions" style="display:flex; gap:1rem; flex-wrap:wrap;">
            <button type="submit" name="action" value="save" class="btn btn-outline" style="border-color:var(--primary,#6366f1); color:var(--primary,#6366f1)">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
                </svg>
                Register Patient Only
            </button>
            
            <button type="submit" name="action" value="save_and_result" class="btn btn-primary" style="flex:1; justify-content:center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                Save & Go to Result Entry
            </button>
            <button type="submit" name="action" value="save_and_bill" class="btn btn-outline" style="border-color:#f59e0b;color:#f59e0b;flex:1;justify-content:center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/>
                </svg>
                Save &amp; Generate Bill
            </button>
            <a href="{{ route('patients.index') }}" class="btn btn-outline" style="background:#e5e7eb;color:#374151;border:none;">Cancel</a>
            <a href="{{ route('patients.create') }}" class="btn btn-outline" style="border-color:#10b981;color:#10b981;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
                </svg>
                New Patient
            </a>
        </div>
    </form>

    <style>
        .test-row {
            transition: background 0.15s;
        }
        .test-row:has(input:checked) {
            background: rgba(99, 102, 241, 0.06);
        }
        .test-row.hidden-row {
            display: none;
        }
        .test-checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--primary, #6366f1);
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
                // Clear doctor_id so it doesn't send 'other' as an ID
                doctorSelect.name = '';
            } else {
                manualInput.style.display = 'none';
                manualInput.value = '';
                doctorSelect.name = 'doctor_id';
            }
        }
        doctorSelect.addEventListener('change', toggleManualDoctor);
        toggleManualDoctor(); // Init on page load for old() values
    }

    // ── Enter key moves to next field in the form ──
    const formInputs = Array.from(document.querySelectorAll('.user-form input, .user-form select'));
    formInputs.forEach(function(input, index) {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                var next = formInputs[index + 1];
                if (next) {
                    next.focus();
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
    function updateTotal() {
        let total = 0, count = 0;
        checkboxes.forEach(function (cb) {
            if (cb.checked) {
                const row = cb.closest('.test-row');
                total += parseFloat(row.dataset.price) || 0;
                count++;
            }
        });
        totalEl.textContent = total.toLocaleString();
        countEl.textContent = count;
    }

    checkboxes.forEach(function (cb) {
        cb.addEventListener('change', updateTotal);
    });
    updateTotal(); // Initialize for old() values

    // ── Dual Live search/filter by ID and Name ──
    var tableWrapper = document.getElementById('testsTableWrapper');
    var searchHintMsg = document.getElementById('searchHintMsg');

    function filterTests() {
        var idQuery   = searchIdInput ? searchIdInput.value.trim().toLowerCase() : '';
        var nameQuery = searchNameInput ? searchNameInput.value.trim().toLowerCase() : '';
        var hasQuery  = idQuery.length > 0 || nameQuery.length > 0;
        var visibleCount = 0;

        // Show table only when there is a search query or checked tests exist
        var hasChecked = Array.from(checkboxes).some(function(cb) { return cb.checked; });

        if (hasQuery || hasChecked) {
            tableWrapper.style.display = '';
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
            
            // Always show checked rows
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

    // Re-filter when a checkbox changes (to keep checked rows visible)
    checkboxes.forEach(function (cb) {
        cb.addEventListener('change', function() {
            updateTotal();
            filterTests();
        });
    });

    if (searchIdInput) {
        searchIdInput.addEventListener('input', filterTests);
        // Handle Enter key jump
        searchIdInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault(); // Prevent form submission
                if (searchNameInput) {
                    searchNameInput.focus();
                }
            }
        });
    }
    
    if (searchNameInput) {
        searchNameInput.addEventListener('input', filterTests);
        searchNameInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
    }

    // Run initial filter (handles old() checked values)
    filterTests();
});
</script>
@endsection
