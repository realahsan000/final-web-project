@extends('layouts.app')

@section('title', $test->name)
@section('breadcrumb', 'Home / Test Management / Tests / Details')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>{{ $test->name }}</h2>
            <p>Test details, components, and reference ranges</p>
        </div>
        <div style="display:flex;gap:8px">
            <a href="{{ route('test-management.tests.index') }}" class="btn btn-outline">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Tests
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('test-management.tests.edit', $test) }}" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit Test
                </a>
            @endif
        </div>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Test Details Card --}}
    <div class="card" style="margin-bottom:24px">
        <div class="card-header">
            <h3>Test Information</h3>
            @if ($test->is_active)
                <span class="status completed">Active</span>
            @else
                <span class="status pending">Inactive</span>
            @endif
        </div>
        <div class="card-body">
            <div class="patient-detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Test Name</span>
                    <span class="detail-value">{{ $test->name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Short Name</span>
                    <span class="detail-value">{{ $test->short_name ?? '—' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Category</span>
                    <span class="detail-value">
                        <span class="role-badge role-technician">{{ $test->category?->name }}</span>
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Price</span>
                    <span class="detail-value">Rs {{ number_format($test->price, 2) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Unit</span>
                    <span class="detail-value">{{ $test->unit ?? '—' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Sample Required</span>
                    <span class="detail-value">{{ $test->sample_required ?? '—' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Created</span>
                    <span class="detail-value">{{ $test->created_at?->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════ COMPONENTS CARD ═══════════ --}}
    <div class="card" style="margin-bottom:24px">
        <div class="card-header">
            <h3>Test Components</h3>
            <span style="font-size:13px;color:var(--gray-500)">{{ $test->components->count() }} components</span>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper" style="overflow-x:auto">
                <table class="data-table" id="components-table">
                    <thead>
                        <tr>
                            <th style="width:40px">#</th>
                            <th>Component Name</th>
                            <th>Unit</th>
                            <th style="text-align:center">Normal Min</th>
                            <th style="text-align:center">Normal Max</th>
                            <th style="text-align:center">Male Min</th>
                            <th style="text-align:center">Male Max</th>
                            <th style="text-align:center">Female Min</th>
                            <th style="text-align:center">Female Max</th>
                            <th style="text-align:center">Child Min</th>
                            <th style="text-align:center">Child Max</th>
                            @if (auth()->user()->isAdmin())
                                <th style="width:120px;text-align:center">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($test->components->sortBy('sort_order') as $index => $component)
                            <tr id="comp-row-{{ $component->id }}">
                                <td style="font-weight:700;color:#94a3b8;font-size:12px">{{ $component->sort_order }}</td>
                                <td style="font-weight:600">{{ $component->component_name }}</td>
                                <td>{{ $component->unit ?? '—' }}</td>
                                <td style="text-align:center">{{ $component->normal_range_min !== null ? number_format($component->normal_range_min, 2) : '—' }}</td>
                                <td style="text-align:center">{{ $component->normal_range_max !== null ? number_format($component->normal_range_max, 2) : '—' }}</td>
                                <td style="text-align:center;color:#2563eb">{{ $component->male_min !== null ? number_format($component->male_min, 2) : '—' }}</td>
                                <td style="text-align:center;color:#2563eb">{{ $component->male_max !== null ? number_format($component->male_max, 2) : '—' }}</td>
                                <td style="text-align:center;color:#db2777">{{ $component->female_min !== null ? number_format($component->female_min, 2) : '—' }}</td>
                                <td style="text-align:center;color:#db2777">{{ $component->female_max !== null ? number_format($component->female_max, 2) : '—' }}</td>
                                <td style="text-align:center;color:#059669">{{ $component->child_min !== null ? number_format($component->child_min, 2) : '—' }}</td>
                                <td style="text-align:center;color:#059669">{{ $component->child_max !== null ? number_format($component->child_max, 2) : '—' }}</td>
                                @if (auth()->user()->isAdmin())
                                    <td>
                                        <div class="action-btns" style="justify-content:center">
                                            {{-- Move Up --}}
                                            <form method="POST" action="{{ route('test-management.tests.components.reorder', [$test, $component]) }}" style="display:inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="direction" value="up">
                                                <button type="submit" class="action-btn edit" title="Move Up" {{ $loop->first ? 'disabled style=opacity:0.3;cursor:default' : '' }}>
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
                                                </button>
                                            </form>
                                            {{-- Move Down --}}
                                            <form method="POST" action="{{ route('test-management.tests.components.reorder', [$test, $component]) }}" style="display:inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="direction" value="down">
                                                <button type="submit" class="action-btn edit" title="Move Down" {{ $loop->last ? 'disabled style=opacity:0.3;cursor:default' : '' }}>
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                                </button>
                                            </form>
                                            {{-- Edit --}}
                                            <button type="button" class="action-btn edit" title="Edit Component"
                                                    onclick="editComponent({{ json_encode([
                                                        'id' => $component->id,
                                                        'component_name' => $component->component_name,
                                                        'unit' => $component->unit,
                                                        'normal_range_min' => $component->normal_range_min,
                                                        'normal_range_max' => $component->normal_range_max,
                                                        'male_min' => $component->male_min,
                                                        'male_max' => $component->male_max,
                                                        'female_min' => $component->female_min,
                                                        'female_max' => $component->female_max,
                                                        'child_min' => $component->child_min,
                                                        'child_max' => $component->child_max,
                                                    ]) }})">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 12 : 11 }}" style="text-align:center;padding:30px;color:var(--gray-400)">
                                    No components defined for this test.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ═══ Inline Edit Component Form (Admin Only) ═══ --}}
        @if (auth()->user()->isAdmin() && $test->components->count() > 0)
            <div class="card-body" style="border-top:1px solid var(--gray-100);display:none" id="component-edit-section">
                <h4 style="font-size:14px;font-weight:600;color:var(--gray-700);margin-bottom:16px" id="comp-form-title">Edit Component</h4>

                <form method="POST" id="component-form" class="user-form">
                    @csrf
                    @method('PUT')

                    <div class="form-grid" style="grid-template-columns:1fr 1fr">
                        <div class="form-group">
                            <label class="form-label">Component Name <span class="required">*</span></label>
                            <input type="text" name="component_name" id="comp-name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Unit</label>
                            <input type="text" name="unit" id="comp-unit" class="form-input" placeholder="e.g. mg/dL, g/dL">
                        </div>
                    </div>

                    <div style="margin:16px 0 8px 0;font-size:13px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.5px">
                        Reference Ranges
                    </div>

                    <div class="form-grid" style="grid-template-columns:1fr 1fr">
                        <div class="form-group">
                            <label class="form-label">Normal Min</label>
                            <input type="number" name="normal_range_min" id="comp-norm-min" class="form-input" step="0.01" placeholder="Leave empty if not applicable">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Normal Max</label>
                            <input type="number" name="normal_range_max" id="comp-norm-max" class="form-input" step="0.01" placeholder="Leave empty if not applicable">
                        </div>
                    </div>

                    <div class="form-grid" style="grid-template-columns:1fr 1fr 1fr">
                        <div>
                            <div style="font-size:12px;font-weight:600;color:#2563eb;margin-bottom:8px;text-transform:uppercase">♂ Male</div>
                            <div class="form-grid" style="grid-template-columns:1fr 1fr;gap:8px">
                                <div class="form-group">
                                    <label class="form-label" style="font-size:11px">Min</label>
                                    <input type="number" name="male_min" id="comp-male-min" class="form-input" step="0.01">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size:11px">Max</label>
                                    <input type="number" name="male_max" id="comp-male-max" class="form-input" step="0.01">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div style="font-size:12px;font-weight:600;color:#db2777;margin-bottom:8px;text-transform:uppercase">♀ Female</div>
                            <div class="form-grid" style="grid-template-columns:1fr 1fr;gap:8px">
                                <div class="form-group">
                                    <label class="form-label" style="font-size:11px">Min</label>
                                    <input type="number" name="female_min" id="comp-female-min" class="form-input" step="0.01">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size:11px">Max</label>
                                    <input type="number" name="female_max" id="comp-female-max" class="form-input" step="0.01">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div style="font-size:12px;font-weight:600;color:#059669;margin-bottom:8px;text-transform:uppercase">👶 Child</div>
                            <div class="form-grid" style="grid-template-columns:1fr 1fr;gap:8px">
                                <div class="form-group">
                                    <label class="form-label" style="font-size:11px">Min</label>
                                    <input type="number" name="child_min" id="comp-child-min" class="form-input" step="0.01">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="font-size:11px">Max</label>
                                    <input type="number" name="child_max" id="comp-child-max" class="form-input" step="0.01">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top:16px;display:flex;gap:8px">
                        <button type="submit" class="btn btn-primary">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Save Changes
                        </button>
                        <button type="button" class="btn btn-outline" onclick="cancelComponentEdit()">Cancel</button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    {{-- Normal Ranges Card --}}
    <div class="card">
        <div class="card-header">
            <h3>Normal Ranges</h3>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Gender</th>
                            <th>Min Value</th>
                            <th>Max Value</th>
                            <th>Range</th>
                            @if (auth()->user()->isAdmin())
                                <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($test->normalRanges as $range)
                            <tr>
                                <td>
                                    <span class="role-badge {{ $range->gender === 'male' ? 'role-admin' : ($range->gender === 'female' ? 'role-receptionist' : 'role-technician') }}">
                                        {{ ucfirst($range->gender) }}
                                    </span>
                                </td>
                                <td>{{ $range->min_value }}</td>
                                <td>{{ $range->max_value }}</td>
                                <td>{{ $range->min_value }} — {{ $range->max_value }} {{ $test->unit }}</td>
                                @if (auth()->user()->isAdmin())
                                    <td>
                                        <div class="action-btns">
                                            <button type="button" class="action-btn edit" title="Edit"
                                                    onclick="editRange({{ $range->id }}, '{{ $range->gender }}', {{ $range->min_value }}, {{ $range->max_value }})">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </button>
                                            <form method="POST" action="{{ route('test-management.tests.normal-ranges.destroy', [$test, $range]) }}" style="display:inline" onsubmit="return confirm('Delete this normal range?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete" title="Delete">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" style="text-align:center;padding:30px;color:var(--gray-400)">
                                    No normal ranges defined yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if (auth()->user()->isAdmin())
            {{-- Add / Edit Normal Range Form --}}
            <div class="card-body" style="border-top:1px solid var(--gray-100)">
                <h4 style="font-size:14px;font-weight:600;color:var(--gray-700);margin-bottom:16px" id="range-form-title">Add Normal Range</h4>

                @if ($errors->any())
                    <div class="alert alert-danger" style="margin-bottom:16px">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('test-management.tests.normal-ranges.store', $test) }}" id="range-form" class="user-form">
                    @csrf
                    <div id="range-method"></div>

                    <div class="form-grid" style="grid-template-columns:1fr 1fr 1fr">
                        <div class="form-group">
                            <label class="form-label">Gender <span class="required">*</span></label>
                            <select name="gender" id="range-gender" class="form-input form-select @error('gender') is-invalid @enderror" required>
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                <option value="child" {{ old('gender') === 'child' ? 'selected' : '' }}>Child</option>
                            </select>
                            @error('gender')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Min Value <span class="required">*</span></label>
                            <input type="number" name="min_value" id="range-min" class="form-input @error('min_value') is-invalid @enderror"
                                   placeholder="e.g. 4.5" value="{{ old('min_value') }}" step="0.01" min="0" required>
                            @error('min_value')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Max Value <span class="required">*</span></label>
                            <input type="number" name="max_value" id="range-max" class="form-input @error('max_value') is-invalid @enderror"
                                   placeholder="e.g. 11.0" value="{{ old('max_value') }}" step="0.01" min="0" required>
                            @error('max_value')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div style="margin-top:16px;display:flex;gap:8px">
                        <button type="submit" class="btn btn-primary" id="range-submit-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span id="range-submit-text">Add Range</span>
                        </button>
                        <button type="button" class="btn btn-outline" id="range-cancel-btn" style="display:none" onclick="resetRangeForm()">Cancel</button>
                    </div>
                </form>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
    // ═══ Normal Range Edit ═══
    function editRange(rangeId, gender, minVal, maxVal) {
        const form = document.getElementById('range-form');
        const testId = {{ $test->id }};
        form.action = `/test-management/tests/${testId}/normal-ranges/${rangeId}`;

        document.getElementById('range-method').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('range-gender').value = gender;
        document.getElementById('range-min').value = minVal;
        document.getElementById('range-max').value = maxVal;
        document.getElementById('range-form-title').textContent = 'Edit Normal Range';
        document.getElementById('range-submit-text').textContent = 'Update Range';
        document.getElementById('range-cancel-btn').style.display = 'inline-flex';

        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function resetRangeForm() {
        const form = document.getElementById('range-form');
        form.action = '{{ route('test-management.tests.normal-ranges.store', $test) }}';
        document.getElementById('range-method').innerHTML = '';
        document.getElementById('range-gender').value = '';
        document.getElementById('range-min').value = '';
        document.getElementById('range-max').value = '';
        document.getElementById('range-form-title').textContent = 'Add Normal Range';
        document.getElementById('range-submit-text').textContent = 'Add Range';
        document.getElementById('range-cancel-btn').style.display = 'none';
    }

    // ═══ Component Edit ═══
    function editComponent(data) {
        const section = document.getElementById('component-edit-section');
        const form = document.getElementById('component-form');
        const testId = {{ $test->id }};

        form.action = `/test-management/tests/${testId}/components/${data.id}`;

        document.getElementById('comp-form-title').textContent = `Edit: ${data.component_name}`;
        document.getElementById('comp-name').value = data.component_name || '';
        document.getElementById('comp-unit').value = data.unit || '';
        document.getElementById('comp-norm-min').value = data.normal_range_min ?? '';
        document.getElementById('comp-norm-max').value = data.normal_range_max ?? '';
        document.getElementById('comp-male-min').value = data.male_min ?? '';
        document.getElementById('comp-male-max').value = data.male_max ?? '';
        document.getElementById('comp-female-min').value = data.female_min ?? '';
        document.getElementById('comp-female-max').value = data.female_max ?? '';
        document.getElementById('comp-child-min').value = data.child_min ?? '';
        document.getElementById('comp-child-max').value = data.child_max ?? '';

        section.style.display = 'block';

        // Highlight the row being edited
        document.querySelectorAll('#components-table tbody tr').forEach(tr => tr.style.backgroundColor = '');
        const row = document.getElementById(`comp-row-${data.id}`);
        if (row) row.style.backgroundColor = '#f0f9ff';

        section.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function cancelComponentEdit() {
        document.getElementById('component-edit-section').style.display = 'none';
        document.querySelectorAll('#components-table tbody tr').forEach(tr => tr.style.backgroundColor = '');
    }
</script>
@endsection
