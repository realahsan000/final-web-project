@extends('layouts.app')

@section('title', 'Add Category')
@section('breadcrumb', 'Home / Test Management / Categories / Add')

@section('content')
    <div class="page-header">
        <h2>Add New Category</h2>
        <p>Create a new test category for organizing laboratory tests.</p>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            Please fix the errors below and try again.
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3>Category Information</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('test-management.categories.store') }}" class="user-form">
                @csrf

                <div class="form-group" style="margin-bottom:20px">
                    <label class="form-label">Category Name <span class="required">*</span></label>
                    <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                           placeholder="e.g. Hematology, Biochemistry" value="{{ old('name') }}" required>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Description <span class="optional">(optional)</span></label>
                    <textarea name="description" class="form-input @error('description') is-invalid @enderror"
                              placeholder="Brief description of this category" rows="3"
                              style="height:auto;padding:12px 14px;resize:vertical">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Create Category
                    </button>
                    <a href="{{ route('test-management.categories.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
