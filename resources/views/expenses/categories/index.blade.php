@extends('layouts.app')

@section('title', 'Manage Expense Categories')
@section('breadcrumb', 'Expenses / Setup / Categories')

@section('content')
<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <h2>Expense Categories</h2>
        <p>Predefine categorization for laboratory costs.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('addCategoryModal').style.display='block'">+ Add Category</button>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                        <tr>
                            <td>#{{ $cat->id }}</td>
                            <td><strong>{{ $cat->name }}</strong></td>
                            <td style="color:var(--gray-500)">{{ $cat->description ?: '-' }}</td>
                            <td>
                                <span class="badge {{ $cat->is_active ? 'badge-success' : 'badge-danger' }}" style="padding:4px 8px; border-radius:4px; font-size:12px; background: {{ $cat->is_active ? '#dcfce7' : '#fee2e2' }}; color: {{ $cat->is_active ? '#166534' : '#991b1b' }}">
                                    {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <!-- Currently simplistic actions; could expand to modal-edit based on scope -->
                                <form action="{{ route('expense-categories.destroy', $cat) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-icon" title="Delete" style="color:var(--danger)">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center;">No expense categories found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal" style="display:none; position:fixed; z-index:99; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5);">
    <div class="modal-content" style="background-color:#fff; margin:10% auto; padding:24px; border-radius:8px; width:450px; max-width:90%;">
        <h3>Add New Category</h3>
        <form action="{{ route('expense-categories.store') }}" method="POST" style="margin-top:20px;">
            @csrf
            <div class="form-group" style="margin-bottom:16px;">
                <label>Category Name *</label>
                <input type="text" name="name" class="form-control" required style="width:100%; box-sizing:border-box;">
            </div>
            
            <div class="form-group" style="margin-bottom:16px;">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" style="width:100%; box-sizing:border-box;"></textarea>
            </div>

            <div class="form-group" style="margin-bottom:24px;">
                <label style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" name="is_active" value="1" checked>
                    Set as Active immediately
                </label>
            </div>
            
            <div style="display:flex; justify-content:flex-end; gap:12px;">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('addCategoryModal').style.display='none'">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Category</button>
            </div>
        </form>
    </div>
</div>
@endsection
