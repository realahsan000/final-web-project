@extends('layouts.app')

@section('title', 'Accounts')
@section('breadcrumb', 'Home / Accounts')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Accounts</h2>
            <p>Manage user accounts and access permissions</p>
        </div>
        <button class="btn btn-primary">+ Add User</button>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>User Accounts</h3>
            <button class="btn btn-outline">Filter</button>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Last Login</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Dr. Amir Sohail</td><td>amir@labsys.com</td><td>Admin</td><td>21 Feb 2026, 9:15 AM</td><td><span class="status completed">Active</span></td></tr>
                        <tr><td>Hina Parveen</td><td>hina@labsys.com</td><td>Lab Technician</td><td>21 Feb 2026, 8:40 AM</td><td><span class="status completed">Active</span></td></tr>
                        <tr><td>Kamran Yousuf</td><td>kamran@labsys.com</td><td>Receptionist</td><td>20 Feb 2026, 5:30 PM</td><td><span class="status completed">Active</span></td></tr>
                        <tr><td>Sana Javed</td><td>sana@labsys.com</td><td>Lab Technician</td><td>19 Feb 2026, 4:00 PM</td><td><span class="status pending">Inactive</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
