@extends('layouts.app')

@section('title', 'Tests')
@section('breadcrumb', 'Home / Test Management / Tests')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Laboratory Tests</h2>
            <p>Manage all laboratory tests and their configurations</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('test-management.tests.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Test
            </a>
        @endif
    </div>

    {{-- Tab Navigation --}}
    <div class="tab-nav">
        <a href="{{ route('test-management.categories.index') }}" class="tab-item">Categories</a>
        <a href="{{ route('test-management.tests.index') }}" class="tab-item active">Tests</a>
        <a href="{{ route('test-management.packages.index') }}" class="tab-item">Packages</a>
    </div>

    {{-- Alerts --}}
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

    {{-- Filters --}}
    <div class="card" style="margin-bottom:20px">
        <div class="card-body" style="padding:16px 24px">
            <form method="GET" action="{{ route('test-management.tests.index') }}" style="display:flex;gap:12px;align-items:flex-end">
                <div class="form-group" style="flex:1;margin:0">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-input" placeholder="Search by ID, name or short name..." value="{{ request('search') }}">
                </div>
                <div class="form-group" style="width:220px;margin:0">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-input form-select">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="height:42px">Filter</button>
                @if (request('search') || request('category'))
                    <a href="{{ route('test-management.tests.index') }}" class="btn btn-outline" style="height:42px">Clear</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>All Tests</h3>
            <span style="font-size:13px;color:var(--gray-500)">{{ $tests->total() }} total</span>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Short Name</th>
                            <th>Category</th>
                            <th>Price (Rs)</th>
                            <th>Unit</th>
                            <th>Ranges</th>
                            <th>Frequency</th>
                            <th>Turnaround</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tests as $test)
                            <tr>
                                <td style="font-weight:700;color:var(--accent);">#{{ $test->id }}</td>
                                <td style="font-weight:600">{{ $test->name }}</td>
                                <td>{{ $test->short_name ?? '—' }}</td>
                                <td>
                                    <span class="role-badge role-technician">{{ $test->category?->name }}</span>
                                </td>
                                <td>{{ number_format($test->price, 2) }}</td>
                                <td>{{ $test->unit ?? '—' }}</td>
                                <td>{{ $test->normal_ranges_count }}</td>
                                <td>{{ $test->test_frequency ?? '—' }}</td>
                                <td>{{ $test->report_turnaround ?? '—' }}</td>
                                <td>
                                    @if ($test->is_active)
                                        <span class="status completed">Active</span>
                                    @else
                                        <span class="status pending">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('test-management.tests.show', $test) }}" class="action-btn edit" title="View Details">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>
                                        @if (auth()->user()->isAdmin())
                                            <a href="{{ route('test-management.tests.edit', $test) }}" class="action-btn edit" title="Edit">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                            <form method="POST" action="{{ route('test-management.tests.toggle-active', $test) }}" style="display:inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="action-btn {{ $test->is_active ? 'deactivate' : 'activate' }}" title="{{ $test->is_active ? 'Deactivate' : 'Activate' }}">
                                                    @if ($test->is_active)
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18.36 6.64a9 9 0 1 1-12.73 0"/><line x1="12" y1="2" x2="12" y2="12"/></svg>
                                                    @else
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                    @endif
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('test-management.tests.destroy', $test) }}" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this test?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete" title="Delete">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align:center;padding:40px;color:var(--gray-400)">
                                    No tests found. Create your first test to get started.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($tests->hasPages())
        <div class="pagination-wrapper">
            {{ $tests->links() }}
        </div>
    @endif
@endsection
