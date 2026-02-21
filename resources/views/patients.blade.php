@extends('layouts.app')

@section('title', 'Patients')
@section('breadcrumb', 'Home / Patients')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Patients</h2>
            <p>Manage patient records and information</p>
        </div>
        <button class="btn btn-primary">+ Add Patient</button>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Patient List</h3>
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
                            <th>ID</th>
                            <th>Patient Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Last Visit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>PAT-001</td><td>Ahmed Khan</td><td>34</td><td>Male</td><td>0300-1234567</td><td>21 Feb 2026</td><td><span class="status completed">Active</span></td></tr>
                        <tr><td>PAT-002</td><td>Sara Ali</td><td>28</td><td>Female</td><td>0321-9876543</td><td>20 Feb 2026</td><td><span class="status completed">Active</span></td></tr>
                        <tr><td>PAT-003</td><td>Usman Raza</td><td>45</td><td>Male</td><td>0333-5551234</td><td>19 Feb 2026</td><td><span class="status pending">Pending</span></td></tr>
                        <tr><td>PAT-004</td><td>Fatima Noor</td><td>22</td><td>Female</td><td>0345-6789012</td><td>18 Feb 2026</td><td><span class="status completed">Active</span></td></tr>
                        <tr><td>PAT-005</td><td>Bilal Hussain</td><td>51</td><td>Male</td><td>0312-3456789</td><td>17 Feb 2026</td><td><span class="status completed">Active</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
