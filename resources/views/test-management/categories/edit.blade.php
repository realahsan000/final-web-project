@extends('layouts.app')

@section('title', 'Edit Category')
@section('breadcrumb', 'Home / Test Management / Categories / Edit')

@section('content')
    <div class="page-header">
        <h2>Edit Category</h2>
        <p>Update the category details below.</p>
    </div>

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
            <form method="POST" action="{{ route('test-management.categories.update', $category) }}" class="user-form">
                @csrf
                @method('PUT')

                <div class="form-group" style="margin-bottom:20px">
                    <label class="form-label">Category Name <span class="required">*</span></label>
                    <input type="text" name="name" class="form-input @error('name') is-invalid @enderror"
                           placeholder="e.g. Hematology, Biochemistry" value="{{ old('name', $category->name) }}" required>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Description <span class="optional">(optional)</span></label>
                    <textarea name="description" class="form-input @error('description') is-invalid @enderror"
                              placeholder="Brief description of this category" rows="3"
                              style="height:auto;padding:12px 14px;resize:vertical">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Update Category
                    </button>
                    <a href="{{ route('test-management.categories.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
