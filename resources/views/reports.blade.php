@extends('layouts.app')

@section('title', 'Reports')
@section('breadcrumb', 'Home / Reports')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Reports</h2>
            <p>View and manage laboratory reports</p>
        </div>
        <button class="btn btn-primary">+ Generate Report</button>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Recent Reports</h3>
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
                            <th>Report ID</th>
                            <th>Patient</th>
                            <th>Test</th>
                            <th>Date</th>
                            <th>Delivered</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>RPT-2001</td><td>Ahmed Khan</td><td>CBC</td><td>21 Feb 2026</td><td>Yes</td><td><span class="status completed">Delivered</span></td></tr>
                        <tr><td>RPT-2002</td><td>Fatima Noor</td><td>Thyroid Panel</td><td>20 Feb 2026</td><td>Yes</td><td><span class="status completed">Delivered</span></td></tr>
                        <tr><td>RPT-2003</td><td>Sara Ali</td><td>Blood Sugar</td><td>21 Feb 2026</td><td>No</td><td><span class="status processing">Processing</span></td></tr>
                        <tr><td>RPT-2004</td><td>Usman Raza</td><td>Lipid Profile</td><td>21 Feb 2026</td><td>No</td><td><span class="status pending">Pending</span></td></tr>
                        <tr><td>RPT-2005</td><td>Bilal Hussain</td><td>Urine R/E</td><td>20 Feb 2026</td><td>No</td><td><span class="status processing">Processing</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
