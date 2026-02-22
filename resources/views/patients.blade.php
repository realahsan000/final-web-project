@extends('layouts.app')

@section('title', 'Patients')
@section('breadcrumb', 'Home / Patients')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Patients</h2>
            <p>Manage patient records and registration</p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn btn-primary">+ Register Patient</a>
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

    <div class="card">
        <div class="card-header">
            <h3>Patient List</h3>
            <form method="GET" action="{{ route('patients.index') }}" style="display:flex;gap:8px;align-items:center">
                <div class="input-icon-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" name="search" class="form-input" placeholder="Search MR#, Name, Phone…"
                           value="{{ request('search') }}" style="width:280px;height:38px">
                </div>
                <button type="submit" class="btn btn-primary" style="height:38px">Search</button>
                @if (request('search'))
                    <a href="{{ route('patients.index') }}" class="btn btn-outline" style="height:38px">Clear</a>
                @endif
            </form>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>MR Number</th>
                            <th>Patient Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Referring Doctor</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($patients as $patient)
                            <tr>
                                <td><strong>{{ $patient->mr_number }}</strong></td>
                                <td>{{ $patient->name }}</td>
                                <td>{{ $patient->age }}</td>
                                <td>
                                    <span class="status {{ $patient->gender === 'Male' ? 'processing' : ($patient->gender === 'Female' ? 'completed' : 'pending') }}">
                                        {{ $patient->gender }}
                                    </span>
                                </td>
                                <td>{{ $patient->phone }}</td>
                                <td>{{ $patient->referring_doctor }}</td>
                                <td>{{ $patient->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('patients.show', $patient) }}" class="action-btn edit" title="View Details">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align:center;padding:40px;color:var(--gray-400)">
                                    @if (request('search'))
                                        No patients found matching "{{ request('search') }}"
                                    @else
                                        No patients registered yet. Click <strong>+ Register Patient</strong> to add one.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($patients->hasPages())
        <div class="pagination-wrapper">
            {{ $patients->links() }}
        </div>
    @endif
@endsection
