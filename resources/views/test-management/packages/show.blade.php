@extends('layouts.app')

@section('title', $package->name)
@section('breadcrumb', 'Home / Test Management / Packages / Details')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>{{ $package->name }}</h2>
            <p>Package details and included tests</p>
        </div>
        <div style="display:flex;gap:8px">
            <a href="{{ route('test-management.packages.index') }}" class="btn btn-outline">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Packages
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('test-management.packages.edit', $package) }}" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit Package
                </a>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Package Details --}}
    <div class="card" style="margin-bottom:24px">
        <div class="card-header">
            <h3>Package Information</h3>
            @if ($package->is_active)
                <span class="status completed">Active</span>
            @else
                <span class="status pending">Inactive</span>
            @endif
        </div>
        <div class="card-body">
            <div class="patient-detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Package Name</span>
                    <span class="detail-value">{{ $package->name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Total Price</span>
                    <span class="detail-value" style="font-size:18px;font-weight:700;color:var(--primary-700)">Rs {{ number_format($package->total_price, 2) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Tests Included</span>
                    <span class="detail-value">{{ $package->tests?->count() }} tests</span>
                </div>
                @php
                    $sumPrices = $package->tests?->sum('price');
                    $discount = $sumPrices - $package->total_price;
                @endphp
                <div class="detail-item">
                    <span class="detail-label">Individual Total</span>
                    <span class="detail-value">Rs {{ number_format($sumPrices, 2) }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Discount</span>
                    <span class="detail-value" style="color:var(--success);font-weight:600">
                        {{ $discount > 0 ? 'Rs ' . number_format($discount, 2) : 'No discount' }}
                    </span>
                </div>
                <div class="detail-item" style="grid-column: span 2">
                    <span class="detail-label">Description</span>
                    <span class="detail-value">{{ $package->description ?? 'No description provided.' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Created</span>
                    <span class="detail-value">{{ $package->created_at?->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Included Tests --}}
    <div class="card">
        <div class="card-header">
            <h3>Included Tests</h3>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Test Name</th>
                            <th>Category</th>
                            <th>Price (Rs)</th>
                            <th>Unit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($package->tests as $test)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td style="font-weight:600">
                                    <a href="{{ route('test-management.tests.show', $test) }}" style="color:var(--primary-700)">{{ $test->name }}</a>
                                </td>
                                <td>
                                    <span class="role-badge role-technician">{{ $test->category?->name }}</span>
                                </td>
                                <td>{{ number_format($test->price, 2) }}</td>
                                <td>{{ $test->unit ?? '—' }}</td>
                                <td>
                                    @if ($test->is_active)
                                        <span class="status completed">Active</span>
                                    @else
                                        <span class="status pending">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
