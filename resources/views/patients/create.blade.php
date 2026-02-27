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
                <div class="form-grid">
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

                    {{-- Phone --}}
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="text" name="phone" class="form-input @error('phone') is-invalid @enderror"
                               placeholder="e.g. 0300-1234567" value="{{ old('phone') }}" required>
                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Referring Doctor --}}
                    <div class="form-group">
                        <label class="form-label">Referring Doctor <span class="required">*</span></label>
                        <input type="text" name="referring_doctor" class="form-input @error('referring_doctor') is-invalid @enderror"
                               placeholder="Enter doctor name" value="{{ old('referring_doctor') }}" required>
                        @error('referring_doctor')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div class="form-group">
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
                    {{-- Search Box --}}
                    <div style="margin-bottom:1rem">
                        <input type="text" id="testSearchInput" class="form-input" placeholder="Search by Test ID or Name…" style="max-width:400px">
                    </div>

                    <div class="table-wrapper">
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
                                            <span style="color:var(--text-secondary)">{{ $test->category->name ?? '—' }}</span>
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

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
                </svg>
                Register Patient
            </button>
            <a href="{{ route('patients.index') }}" class="btn btn-outline">Cancel</a>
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
    const checkboxes   = document.querySelectorAll('.test-checkbox');
    const totalEl      = document.getElementById('totalPrice');
    const countEl      = document.getElementById('selectedCount');
    const searchInput  = document.getElementById('testSearchInput');
    const rows         = document.querySelectorAll('.test-row');
    const noResultsMsg = document.getElementById('noResultsMsg');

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

    // ── Live search/filter by ID or Name ──
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var query = this.value.trim().toLowerCase();
            var visibleCount = 0;

            rows.forEach(function (row) {
                var testId   = row.dataset.testId;
                var testName = row.dataset.testName;
                var matches  = !query
                    || testId.indexOf(query) !== -1
                    || ('#' + testId).indexOf(query) !== -1
                    || testName.indexOf(query) !== -1;

                if (matches) {
                    row.classList.remove('hidden-row');
                    visibleCount++;
                } else {
                    row.classList.add('hidden-row');
                }
            });

            if (noResultsMsg) {
                noResultsMsg.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });
    }
});
</script>
@endsection
