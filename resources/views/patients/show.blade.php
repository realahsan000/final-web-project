@extends('layouts.app')

@section('title', 'Patient Details')
@section('breadcrumb', 'Home / Patients / ' . $patient->mr_number)

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <div style="display:flex;align-items:center;gap:12px;">
                <h2 style="margin:0;">{{ $patient->name }}</h2>
            </div>
            <p style="margin-top:4px;">MR Number: <strong>{{ $patient->mr_number }}</strong></p>
        </div>
        <div style="display:flex;gap:8px;align-items:center">
            <a href="{{ route('lab-reports.index', ['search' => $patient->mr_number]) }}" class="btn btn-outline" style="border-color:var(--accent);color:var(--accent-dark);background:rgba(13,148,136, 0.05)">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline>
                </svg>
                Lab Reports
            </a>
            @if (auth()->user()->isAdmin() || auth()->user()->isReceptionist())
                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Edit Patient
                </a>
            @endif
            <a href="{{ route('patients.index') }}" class="btn btn-outline">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                Back to List
            </a>
        </div>
    </div>

    {{-- Success / Error Alerts --}}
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

    {{-- Patient Info Card --}}
    <div class="card" style="margin-bottom:24px">
        <div class="card-header">
            <h3>Patient Information</h3>
            <span class="role-badge role-receptionist">{{ $patient->gender }}</span>
        </div>
        <div class="card-body">
            <div class="patient-detail-grid">
                <div class="detail-item">
                    <span class="detail-label">MR Number</span>
                    <span class="detail-value">{{ $patient->mr_number }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Full Name</span>
                    <span class="detail-value">{{ $patient->name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Age</span>
                    <span class="detail-value">{{ $patient->age }} years</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Gender</span>
                    <span class="detail-value">{{ $patient->gender }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Phone</span>
                    <span class="detail-value">{{ $patient->phone }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Address</span>
                    <span class="detail-value">{{ $patient->address ?? '—' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Referring Doctor</span>
                    <span class="detail-value">{{ $patient->referring_doctor }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">CNIC</span>
                    <span class="detail-value">{{ $patient->cnic ?? '—' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Marital Status</span>
                    <span class="detail-value">{{ $patient->marital_status ?? '—' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Registered By</span>
                    <span class="detail-value">{{ $patient->creator?->name ?? 'N/A' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Registration Date</span>
                    <span class="detail-value">{{ $patient->registration_date ? $patient->registration_date?->format('d M Y') : $patient->created_at?->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Record New Visit (Admin + Receptionist Only) --}}
    @if (auth()->user()->isAdmin() || auth()->user()->isReceptionist())
    <div class="card" style="margin-bottom:24px">
        <div class="card-header">
            <h3>Record New Visit</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('patients.visits.store', $patient) }}" class="user-form">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Visit Date <span class="required">*</span></label>
                        <input type="date" name="visit_date" class="form-input @error('visit_date') is-invalid @enderror"
                               value="{{ old('visit_date', now()->toDateString()) }}" required>
                        @error('visit_date')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Notes <span class="optional">(optional)</span></label>
                        <input type="text" name="notes" class="form-input @error('notes') is-invalid @enderror"
                               placeholder="e.g. Follow-up, blood test..." value="{{ old('notes') }}">
                        @error('notes')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-actions" style="margin-top:12px">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Record Visit
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- Visit History --}}
    <div class="card">
        <div class="card-header">
            <h3>Visit History & Lab Reports</h3>
            <span class="role-badge role-admin">{{ $visits->total() }} {{ Str::plural('Visit', $visits->total()) }}</span>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Visit Date</th>
                            <th>Tests Performed</th>
                            <th>Notes</th>
                            <th>Recorded By</th>
                            <th>Created At</th>
                            @if (auth()->user()->isAdmin() || auth()->user()->isReceptionist())
                            <th style="text-align:right">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($visits as $index => $visit)
                            <tr>
                                <td>{{ $visits->firstItem() + $index }}</td>
                                <td><strong>{{ $visit->visit_date?->format('d M Y') }}</strong></td>
                                <td>
                                    @php
                                        // Pluck all unique test names from the visit's lab reports
                                        $testNames = collect();
                                        foreach ($visit->labReports as $report) {
                                            foreach ($report->results as $result) {
                                                if ($result->test) {
                                                    $testNames->push($result->test->name);
                                                }
                                            }
                                        }
                                        $uniqueTests = $testNames->unique()->sort();
                                    @endphp
                                    
                                    @if($uniqueTests->isNotEmpty())
                                        <div style="display:flex;flex-wrap:wrap;gap:4px">
                                        @foreach($uniqueTests as $testName)
                                            <span style="background:var(--gray-100);color:var(--gray-700);font-size:12px;padding:2px 8px;border-radius:4px;white-space:nowrap">{{ $testName }}</span>
                                        @endforeach
                                        </div>
                                    @else
                                        <span style="color:var(--gray-400)">No tests</span>
                                    @endif
                                </td>
                                <td>{{ $visit->notes ?? '—' }}</td>
                                <td>{{ $visit->creator?->name ?? 'N/A' }}</td>
                                <td style="color:var(--gray-500);font-size:13px">{{ $visit->created_at?->format('d M Y — h:i A') }}</td>
                                
                                @if (auth()->user()->isAdmin() || auth()->user()->isReceptionist())
                                <td style="text-align:right">
                                    @if($visit->labReports->isNotEmpty())
                                        @foreach($visit->labReports as $report)
                                            <a href="{{ route('lab-reports.print', $report->id) }}" target="_blank" class="btn btn-sm btn-outline" style="border-color:var(--accent);color:var(--accent-dark);background:rgba(13,148,136, 0.05);padding:4px 10px;font-size:12px">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:4px">
                                                    <polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect>
                                                </svg>
                                                Print Report {{ $report->report_number }}
                                            </a>
                                        @endforeach
                                    @else
                                        <span style="font-size:12px;color:var(--gray-400)">No Report to Print</span>
                                    @endif
                                </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center;padding:40px;color:var(--gray-400)">
                                    No visits recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Visit Pagination --}}
    @if ($visits->hasPages())
        <div class="pagination-wrapper">
            {{ $visits->links() }}
        </div>
    @endif

    {{-- Delete Patient (Admin Only — only if no visits) --}}
    @if (auth()->user()->isAdmin() && $patient->isDeletable())
        <div class="card" style="margin-top:24px;border-color:rgba(239,68,68,0.3)">
            <div class="card-header">
                <h3 style="color:#ef4444">Danger Zone</h3>
            </div>
            <div class="card-body" style="display:flex;align-items:center;justify-content:space-between">
                <p style="margin:0;color:var(--gray-300)">Permanently delete this patient record. This action cannot be undone.</p>
                <form method="POST" action="{{ route('patients.destroy', $patient) }}"
                      onsubmit="return confirm('Are you sure you want to delete patient {{ $patient->mr_number }}? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" style="background:#ef4444;color:#fff;border:none">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14H7L5 6"/>
                            <path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/>
                        </svg>
                        Delete Patient
                    </button>
                </form>
            </div>
        </div>
    @endif
@endsection
