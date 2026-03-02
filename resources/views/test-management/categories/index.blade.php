@extends('layouts.app')

@section('title', 'Test Categories')
@section('breadcrumb', 'Home / Test Management / Categories')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Test Categories</h2>
            <p>Manage laboratory test categories</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('test-management.categories.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Category
            </a>
        @endif
    </div>

    {{-- Tab Navigation --}}
    <div class="tab-nav">
        <a href="{{ route('test-management.categories.index') }}" class="tab-item active">Categories</a>
        <a href="{{ route('test-management.tests.index') }}" class="tab-item">Tests</a>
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

    <div class="card">
        <div class="card-header">
            <h3>All Categories</h3>
            <span style="font-size:13px;color:var(--gray-500)">{{ $categories->total() }} total</span>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Tests Count</th>
                            <th>Created</th>
                            @if (auth()->user()->isAdmin())
                                <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                                <td style="font-weight:600">{{ $category->name }}</td>
                                <td>{{ $category->description ?? '—' }}</td>
                                <td>
                                    <span class="status processing">{{ $category->tests_count }}</span>
                                </td>
                                <td>{{ $category->created_at?->format('d M Y') }}</td>
                                @if (auth()->user()->isAdmin())
                                    <td>
                                        <div class="action-btns">
                                            <a href="{{ route('test-management.categories.edit', $category) }}" class="action-btn edit" title="Edit">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                            <form method="POST" action="{{ route('test-management.categories.destroy', $category) }}" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete" title="Delete">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" style="text-align:center;padding:40px;color:var(--gray-400)">
                                    No categories found. Create your first category to get started.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($categories->hasPages())
        <div class="pagination-wrapper">
            {{ $categories->links() }}
        </div>
    @endif
@endsection
