@extends('layouts.app')

@section('title', 'Patient Details')
@section('breadcrumb', 'Home / Patients / ' . $patient->mr_number)

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>{{ $patient->name }}</h2>
            <p>MR Number: <strong>{{ $patient->mr_number }}</strong></p>
        </div>
        <a href="{{ route('patients.index') }}" class="btn btn-outline">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
            </svg>
            Back to List
        </a>
    </div>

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
                    <span class="detail-label">Registered By</span>
                    <span class="detail-value">{{ $patient->creator->name ?? 'N/A' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Registration Date</span>
                    <span class="detail-value">{{ $patient->created_at->format('d M Y — h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Visit History (Placeholder for future report linking) --}}
    <div class="card">
        <div class="card-header">
            <h3>Visit History & Lab Reports</h3>
        </div>
        <div class="card-body">
            <div class="placeholder-content">
                <div class="placeholder-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                        <polyline points="10 9 9 9 8 9"/>
                    </svg>
                </div>
                <h3>No Lab Reports Yet</h3>
                <p>Lab reports and visit history for this patient will appear here once tests are conducted.</p>
            </div>
        </div>
    </div>
@endsection
