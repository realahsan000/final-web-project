@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Home / Dashboard')

@section('content')
    {{-- Stat Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">1,248</span>
                <span class="stat-label">Total Patients</span>
                <span class="stat-trend up">↑ 12% this month</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 3h6v11l-3 3-3-3V3z"/><path d="M6 21h12"/><path d="M6 21l3-6"/><path d="M18 21l-3-6"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">384</span>
                <span class="stat-label">Tests Today</span>
                <span class="stat-trend up">↑ 8% vs yesterday</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">56</span>
                <span class="stat-label">Pending Reports</span>
                <span class="stat-trend down">↓ 3% from last week</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">₨ 82,450</span>
                <span class="stat-label">Revenue Today</span>
                <span class="stat-trend up">↑ 15% vs yesterday</span>
            </div>
        </div>
    </div>

    {{-- Recent Tests & Upcoming Appointments --}}
    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <h3>Recent Tests</h3>
                <a href="{{ url('/tests') }}" class="btn btn-outline">View All</a>
            </div>
            <div class="card-body" style="padding:0">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Test</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Ahmed Khan</td><td>CBC</td><td><span class="status completed">Completed</span></td></tr>
                            <tr><td>Sara Ali</td><td>Blood Sugar</td><td><span class="status processing">Processing</span></td></tr>
                            <tr><td>Usman Raza</td><td>Lipid Profile</td><td><span class="status pending">Pending</span></td></tr>
                            <tr><td>Fatima Noor</td><td>Thyroid Panel</td><td><span class="status completed">Completed</span></td></tr>
                            <tr><td>Bilal Hussain</td><td>Urine R/E</td><td><span class="status processing">Processing</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Upcoming Appointments</h3>
                <a href="{{ url('/patients') }}" class="btn btn-outline">View All</a>
            </div>
            <div class="card-body" style="padding:0">
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Time</th>
                                <th>Test</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Ali Hassan</td><td>10:00 AM</td><td>CBC</td></tr>
                            <tr><td>Ayesha Malik</td><td>10:30 AM</td><td>X-Ray</td></tr>
                            <tr><td>Zain Abbas</td><td>11:00 AM</td><td>Urine Culture</td></tr>
                            <tr><td>Nadia Sheikh</td><td>11:30 AM</td><td>HbA1c</td></tr>
                            <tr><td>Hamza Tariq</td><td>12:00 PM</td><td>Liver Function</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
