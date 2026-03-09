@extends('layouts.app')

@section('title', 'Add Reagent')
@section('breadcrumb', 'Home / Inventory / Add Reagent')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Add Reagent</h2>
            <p>Add a new reagent or supply to inventory</p>
        </div>
        <a href="{{ route('reagents.index') }}" class="btn btn-outline">← Back to Inventory</a>
    </div>

    @if($errors->any())
        <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px">
            <ul style="margin:0;padding-left:20px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header"><h3>Reagent Details</h3></div>
        <div class="card-body">
            <form method="POST" action="{{ route('reagents.store') }}">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Reagent Name <span style="color:#ef4444">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Item Code <span style="color:#ef4444">*</span></label>
                        <input type="text" name="item_code" value="{{ old('item_code') }}" placeholder="e.g. INV-101" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Category</label>
                        <select name="category" class="form-control" style="width:100%;height:42px;padding:0 12px">
                            <option value="">Select Category</option>
                            <option value="Reagent" {{ old('category') == 'Reagent' ? 'selected' : '' }}>Reagent</option>
                            <option value="Consumable" {{ old('category') == 'Consumable' ? 'selected' : '' }}>Consumable</option>
                            <option value="Chemical" {{ old('category') == 'Chemical' ? 'selected' : '' }}>Chemical</option>
                            <option value="Equipment" {{ old('category') == 'Equipment' ? 'selected' : '' }}>Equipment</option>
                            <option value="Glassware" {{ old('category') == 'Glassware' ? 'selected' : '' }}>Glassware</option>
                            <option value="PPE" {{ old('category') == 'PPE' ? 'selected' : '' }}>PPE</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Unit <span style="color:#ef4444">*</span></label>
                        <select name="unit" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                            <option value="">Select Unit</option>
                            <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>ml</option>
                            <option value="L" {{ old('unit') == 'L' ? 'selected' : '' }}>L</option>
                            <option value="Kits" {{ old('unit') == 'Kits' ? 'selected' : '' }}>Kits</option>
                            <option value="Bottles" {{ old('unit') == 'Bottles' ? 'selected' : '' }}>Bottles</option>
                            <option value="Boxes" {{ old('unit') == 'Boxes' ? 'selected' : '' }}>Boxes</option>
                            <option value="Pieces" {{ old('unit') == 'Pieces' ? 'selected' : '' }}>Pieces</option>
                            <option value="Packs" {{ old('unit') == 'Packs' ? 'selected' : '' }}>Packs</option>
                            <option value="Strips" {{ old('unit') == 'Strips' ? 'selected' : '' }}>Strips</option>
                            <option value="Vials" {{ old('unit') == 'Vials' ? 'selected' : '' }}>Vials</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Current Quantity <span style="color:#ef4444">*</span></label>
                        <input type="number" name="quantity" value="{{ old('quantity', 0) }}" min="0" step="0.01" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Minimum Stock Level <span style="color:#ef4444">*</span></label>
                        <input type="number" name="minimum_level" value="{{ old('minimum_level', 0) }}" min="0" step="0.01" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                        <small style="color:var(--gray-500);margin-top:4px;display:block">Alert will trigger when quantity falls below this level</small>
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Supplier</label>
                        <input type="text" name="supplier" value="{{ old('supplier') }}" class="form-control" style="width:100%;height:42px;padding:0 12px">
                    </div>
                    <div style="grid-column:span 2">
                        <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Description</label>
                        <textarea name="description" rows="2" class="form-control" style="width:100%;padding:10px 12px">{{ old('description') }}</textarea>
                    </div>
                    <div style="grid-column:span 2">
                        <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Notes</label>
                        <textarea name="notes" rows="3" class="form-control" style="width:100%;padding:10px 12px">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div style="display:flex;gap:10px;margin-top:24px;justify-content:flex-end">
                    <a href="{{ route('reagents.index') }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Reagent</button>
                </div>
            </form>
        </div>
    </div>
@endsection
