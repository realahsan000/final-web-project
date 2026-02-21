@extends('layouts.app')

@section('title', 'Billing')
@section('breadcrumb', 'Home / Billing')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Billing</h2>
            <p>Manage invoices and payment records</p>
        </div>
        <button class="btn btn-primary">+ Create Invoice</button>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">₨ 3,24,500</span>
                <span class="stat-label">Total Revenue (This Month)</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">₨ 45,200</span>
                <span class="stat-label">Pending Payments</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">128</span>
                <span class="stat-label">Invoices This Month</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Recent Invoices</h3>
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
                            <th>Invoice #</th>
                            <th>Patient</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Payment</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>INV-3001</td><td>Ahmed Khan</td><td>₨ 2,500</td><td>21 Feb 2026</td><td>Cash</td><td><span class="status completed">Paid</span></td></tr>
                        <tr><td>INV-3002</td><td>Sara Ali</td><td>₨ 1,800</td><td>21 Feb 2026</td><td>Card</td><td><span class="status completed">Paid</span></td></tr>
                        <tr><td>INV-3003</td><td>Usman Raza</td><td>₨ 3,200</td><td>21 Feb 2026</td><td>—</td><td><span class="status pending">Unpaid</span></td></tr>
                        <tr><td>INV-3004</td><td>Fatima Noor</td><td>₨ 950</td><td>20 Feb 2026</td><td>Cash</td><td><span class="status completed">Paid</span></td></tr>
                        <tr><td>INV-3005</td><td>Bilal Hussain</td><td>₨ 4,100</td><td>20 Feb 2026</td><td>—</td><td><span class="status pending">Unpaid</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
