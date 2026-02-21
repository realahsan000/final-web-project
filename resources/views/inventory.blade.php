@extends('layouts.app')

@section('title', 'Inventory')
@section('breadcrumb', 'Home / Inventory')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Inventory</h2>
            <p>Manage reagents, equipment and supplies</p>
        </div>
        <button class="btn btn-primary">+ Add Item</button>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">342</span>
                <span class="stat-label">Total Items</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">18</span>
                <span class="stat-label">Low Stock Items</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div class="stat-body">
                <span class="stat-value">5</span>
                <span class="stat-label">Out of Stock</span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Inventory Items</h3>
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
                            <th>Item Code</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>INV-101</td><td>Blood Collection Tubes (EDTA)</td><td>Consumable</td><td>1,200</td><td>Pieces</td><td><span class="status completed">In Stock</span></td></tr>
                        <tr><td>INV-102</td><td>Glucose Reagent Kit</td><td>Reagent</td><td>24</td><td>Kits</td><td><span class="status completed">In Stock</span></td></tr>
                        <tr><td>INV-103</td><td>Disposable Syringes (5ml)</td><td>Consumable</td><td>85</td><td>Pieces</td><td><span class="status pending">Low Stock</span></td></tr>
                        <tr><td>INV-104</td><td>Microscope Slides</td><td>Consumable</td><td>500</td><td>Pieces</td><td><span class="status completed">In Stock</span></td></tr>
                        <tr><td>INV-105</td><td>Urine Test Strips</td><td>Reagent</td><td>12</td><td>Boxes</td><td><span class="status pending">Low Stock</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
