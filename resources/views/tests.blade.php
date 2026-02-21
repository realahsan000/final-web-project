@extends('layouts.app')

@section('title', 'Tests')
@section('breadcrumb', 'Home / Tests')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Tests</h2>
            <p>Manage laboratory tests and results</p>
        </div>
        <button class="btn btn-primary">+ New Test</button>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Test Records</h3>
            <div style="display:flex;gap:8px">
                <button class="btn btn-outline">Export</button>
                <button class="btn btn-outline">Filter</button>
            </div>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Test ID</th>
                            <th>Patient</th>
                            <th>Test Name</th>
                            <th>Sample</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>TST-1001</td><td>Ahmed Khan</td><td>Complete Blood Count</td><td>Blood</td><td>21 Feb 2026</td><td><span class="status completed">Completed</span></td></tr>
                        <tr><td>TST-1002</td><td>Sara Ali</td><td>Blood Sugar (Fasting)</td><td>Blood</td><td>21 Feb 2026</td><td><span class="status processing">Processing</span></td></tr>
                        <tr><td>TST-1003</td><td>Usman Raza</td><td>Lipid Profile</td><td>Blood</td><td>21 Feb 2026</td><td><span class="status pending">Pending</span></td></tr>
                        <tr><td>TST-1004</td><td>Fatima Noor</td><td>Thyroid Panel (T3, T4, TSH)</td><td>Blood</td><td>20 Feb 2026</td><td><span class="status completed">Completed</span></td></tr>
                        <tr><td>TST-1005</td><td>Bilal Hussain</td><td>Urine Routine Exam</td><td>Urine</td><td>20 Feb 2026</td><td><span class="status processing">Processing</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
