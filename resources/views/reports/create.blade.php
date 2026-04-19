@extends('layouts.app')

@section('title', 'Create Report')
@section('breadcrumb', 'Home / Reports / Create')

@section('content')
    <div class="page-header">
        <h2>Create New Report</h2>
        <p>Select a patient and tests to generate a new laboratory report.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            Please fix the errors below and try again.
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>Report Information</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('reports.store') }}" class="user-form" id="createReportForm">
                @csrf

                <div class="form-grid">
                    {{-- Patient --}}
                    <div class="form-group">
                        <label class="form-label">Patient <span class="required">*</span></label>
                        <select name="patient_id" id="patient_id" class="form-input form-select @error('patient_id') is-invalid @enderror" required>
                            <option value="">Select Patient</option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}"
                                    data-gender="{{ $patient->gender }}"
                                    data-age="{{ $patient->age }}"
                                    data-mr="{{ $patient->mr_number }}"
                                    {{ (old('patient_id', $selectedPatientId) == $patient->id) ? 'selected' : '' }}>
                                    {{ $patient->name }} — {{ $patient->mr_number }} ({{ ucfirst($patient->gender) }}, {{ $patient->age }}y)
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Referring Doctor --}}
                    <div class="form-group">
                        <label class="form-label">Referring Doctor <span class="optional">(optional)</span></label>
                        <select name="doctor_id" class="form-input form-select @error('doctor_id') is-invalid @enderror">
                            <option value="">No Doctor</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Report Date --}}
                    <div class="form-group">
                        <label class="form-label">Report Date <span class="required">*</span></label>
                        <input type="date" name="report_date" class="form-input @error('report_date') is-invalid @enderror"
                               value="{{ old('report_date', date('Y-m-d')) }}" required>
                        @error('report_date')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Package Selection --}}
                    <div class="form-group">
                        <label class="form-label">Test Package <span class="optional">(optional)</span></label>
                        <select name="package_id" id="package_id" class="form-input form-select @error('package_id') is-invalid @enderror">
                            <option value="">No Package</option>
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                    {{ $package->name }} ({{ $package->tests?->count() }} tests)
                                </option>
                            @endforeach
                        </select>
                        @error('package_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Package Tests Preview --}}
                <div id="packageTestsPreview" style="display:none;margin-top:20px;">
                    <div class="card" style="border:1.5px dashed var(--accent);background:rgba(13,148,136,0.05)">
                        <div class="card-body" style="padding:16px">
                            <strong style="color:var(--accent-dark);font-size:13px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:-2px"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                Package Tests:
                            </strong>
                            <div id="packageTestsList" style="margin-top:8px;font-size:13px;color:var(--gray-600)"></div>
                        </div>
                    </div>
                </div>

                {{-- Individual Tests Selection --}}
                <div style="margin-top:24px">
                    <label class="form-label" style="margin-bottom:12px">
                        Individual Tests <span class="optional">(select additional tests)</span>
                    </label>
                    @error('test_ids')
                        <span class="form-error" style="display:block;margin-bottom:8px">{{ $message }}</span>
                    @enderror

                    <div class="tests-selection-grid">
                        @php
                            $groupedTests = $tests->groupBy(fn($t) => $t->category?->name);
                        @endphp
                        @foreach ($groupedTests as $categoryName => $categoryTests)
                            <div class="test-category-group">
                                <div class="test-category-header">{{ $categoryName }}</div>
                                @foreach ($categoryTests as $test)
                                    <label class="test-checkbox-item">
                                        <input type="checkbox" name="test_ids[]" value="{{ $test->id }}"
                                            {{ in_array($test->id, old('test_ids', [])) ? 'checked' : '' }}>
                                        <span class="test-checkbox-label">
                                            {{ $test->name }}
                                            @if ($test->short_name)
                                                <span style="color:var(--gray-400)">({{ $test->short_name }})</span>
                                            @endif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="form-actions" style="margin-top:24px">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Create Report
                    </button>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Package test preview via AJAX
    document.getElementById('package_id').addEventListener('change', function() {
        const packageId = this.value;
        const preview = document.getElementById('packageTestsPreview');
        const list = document.getElementById('packageTestsList');

        if (!packageId) {
            preview.style.display = 'none';
            list.innerHTML = '';
            return;
        }

        fetch(`/api/packages/${packageId}/tests`)
            .then(r => r.json())
            .then(data => {
                if (data.tests && data.tests.length > 0) {
                    list.innerHTML = data.tests.map(t =>
                        `<span style="display:inline-block;padding:4px 10px;margin:3px;background:#fff;border:1px solid var(--accent);border-radius:var(--radius-sm);font-size:12px;color:var(--accent-dark)">${t.name} <span style="color:var(--gray-400)">(${t.category})</span></span>`
                    ).join('');
                    preview.style.display = 'block';
                } else {
                    preview.style.display = 'none';
                }
            })
            .catch(() => {
                preview.style.display = 'none';
            });
    });

    // Trigger on page load if package is pre-selected
    if (document.getElementById('package_id').value) {
        document.getElementById('package_id').dispatchEvent(new Event('change'));
    }
</script>
@endsection
