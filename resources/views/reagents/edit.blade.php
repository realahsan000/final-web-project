@extends('layouts.app')

@section('title', 'Edit Reagent')
@section('breadcrumb', 'Home / Inventory / Edit Reagent')

@section('content')
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between">
        <div>
            <h2>Edit Reagent</h2>
            <p>Update reagent details and stock levels</p>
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

    {{-- Current Status Banner --}}
    @if($reagent->isLowStock())
        <div style="background:{{ $reagent->isCritical() ? '#fee2e2' : '#fef3c7' }};border:1px solid {{ $reagent->isCritical() ? '#fca5a5' : '#fcd34d' }};color:{{ $reagent->isCritical() ? '#991b1b' : '#92400e' }};padding:12px 16px;border-radius:8px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            <strong>{{ $reagent->stock_status }} Stock:</strong> {{ $reagent->name }} has only {{ number_format($reagent->quantity, 0) }} {{ $reagent->unit }} remaining (Minimum Required: {{ number_format($reagent->minimum_level, 0) }})
        </div>
    @endif

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px">
        {{-- Edit Form --}}
        <div class="card">
            <div class="card-header"><h3>Reagent Details</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('reagents.update', $reagent) }}">
                    @csrf @method('PUT')
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Reagent Name <span style="color:#ef4444">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $reagent->name) }}" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Item Code <span style="color:#ef4444">*</span></label>
                            <input type="text" name="item_code" value="{{ old('item_code', $reagent->item_code) }}" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Category</label>
                            <select name="category" class="form-control" style="width:100%;height:42px;padding:0 12px">
                                <option value="">Select Category</option>
                                @foreach(['Reagent','Consumable','Chemical','Equipment','Glassware','PPE'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $reagent->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Unit <span style="color:#ef4444">*</span></label>
                            <select name="unit" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                                @foreach(['ml','L','Kits','Bottles','Boxes','Pieces','Packs','Strips','Vials'] as $u)
                                    <option value="{{ $u }}" {{ old('unit', $reagent->unit) == $u ? 'selected' : '' }}>{{ $u }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Current Quantity <span style="color:#ef4444">*</span></label>
                            <input type="number" name="quantity" value="{{ old('quantity', $reagent->quantity) }}" min="0" step="0.01" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Minimum Stock Level <span style="color:#ef4444">*</span></label>
                            <input type="number" name="minimum_level" value="{{ old('minimum_level', $reagent->minimum_level) }}" min="0" step="0.01" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                            <small style="color:var(--gray-500);margin-top:4px;display:block">Alert triggers when quantity falls below this level</small>
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Supplier</label>
                            <input type="text" name="supplier" value="{{ old('supplier', $reagent->supplier) }}" class="form-control" style="width:100%;height:42px;padding:0 12px">
                        </div>
                        <div style="grid-column:span 2">
                            <label style="display:flex;align-items:center;gap:8px;margin-bottom:6px;font-weight:500;color:var(--gray-700)">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $reagent->is_active) ? 'checked' : '' }}>
                                Reagent is Active
                            </label>
                        </div>
                        <div style="grid-column:span 2">
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Description</label>
                            <textarea name="description" rows="2" class="form-control" style="width:100%;padding:10px 12px">{{ old('description', $reagent->description) }}</textarea>
                        </div>
                        <div style="grid-column:span 2">
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">Notes</label>
                            <textarea name="notes" rows="3" class="form-control" style="width:100%;padding:10px 12px">{{ old('notes', $reagent->notes) }}</textarea>
                        </div>
                    </div>
                    <div style="display:flex;gap:10px;margin-top:24px;justify-content:flex-end">
                        <a href="{{ route('reagents.index') }}" class="btn btn-outline">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Reagent</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Quick Stock Update Sidebar --}}
        <div>
            <div class="card" style="margin-bottom:16px">
                <div class="card-header"><h3>Quick Stock Update</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('reagents.update-stock', $reagent) }}">
                        @csrf @method('PATCH')
                        <div style="text-align:center;margin-bottom:16px">
                            <div style="font-size:36px;font-weight:700;{{ $reagent->isCritical() ? 'color:#ef4444' : ($reagent->isLowStock() ? 'color:#f59e0b' : 'color:var(--gray-700)') }}">
                                {{ number_format($reagent->quantity, 0) }}
                            </div>
                            <div style="color:var(--gray-500);font-size:14px">{{ $reagent->unit }} remaining</div>
                        </div>
                        <div style="margin-bottom:12px">
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:var(--gray-700)">New Quantity</label>
                            <input type="number" name="quantity" value="{{ $reagent->quantity }}" min="0" step="0.01" class="form-control" style="width:100%;height:42px;padding:0 12px" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%">Update Stock</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3>Stock Info</h3></div>
                <div class="card-body">
                    <div style="display:flex;flex-direction:column;gap:12px">
                        <div style="display:flex;justify-content:space-between">
                            <span style="color:var(--gray-500)">Status</span>
                            @if($reagent->stock_status === 'Critical')
                                <span class="status" style="background:rgba(239,68,68,0.1);color:#ef4444">Critical</span>
                            @elseif($reagent->stock_status === 'Low')
                                <span class="status pending">Low Stock</span>
                            @else
                                <span class="status completed">Normal</span>
                            @endif
                        </div>
                        <div style="display:flex;justify-content:space-between">
                            <span style="color:var(--gray-500)">Deficit</span>
                            <span style="font-weight:600;{{ $reagent->stock_deficit > 0 ? 'color:#ef4444' : '' }}">{{ number_format($reagent->stock_deficit, 0) }} {{ $reagent->unit }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between">
                            <span style="color:var(--gray-500)">Last Updated</span>
                            <span>{{ $reagent->last_updated ? $reagent->last_updated->format('M d, Y h:i A') : '—' }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between">
                            <span style="color:var(--gray-500)">Created</span>
                            <span>{{ $reagent->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Batches</h3>
                    <a href="{{ route('reagents.batches.create', $reagent) }}" class="btn btn-sm btn-primary">+ Add Batch</a>
                </div>
                <div class="card-body" style="padding:0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Batch #</th>
                                    <th>Qty</th>
                                    <th>Expiry</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reagent->batches()->orderBy('expiry_date')->get() as $batch)
                                    <tr>
                                        <td>{{ $batch->batch_number }}</td>
                                        <td>{{ number_format($batch->quantity, 0) }}</td>
                                        <td>{{ $batch->expiry_date?->format('M d, Y') }}</td>
                                        <td>
                                            @if($batch->expiry_status === 'Expired')
                                                <span class="badge bg-danger">Expired</span>
                                            @elseif($batch->expiry_status === 'Critical')
                                                <span class="badge" style="background-color:#f97316">Critical</span>
                                            @elseif($batch->expiry_status === 'Expiring Soon')
                                                <span class="badge bg-warning text-dark">Soon</span>
                                            @else
                                                <span class="badge bg-success">Valid</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('reagents.batches.edit', [$reagent, $batch]) }}" class="text-primary me-2" title="Edit Batch"><i class="fas fa-edit"></i></a>
                                            <button type="button" class="btn btn-link text-success p-0 border-0 me-2" onclick="openUsageModal({{ $batch->id }}, '{{ $batch->batch_number }}', {{ $batch->quantity }}, '{{ $batch->unit }}')" title="Record Usage"><i class="fas fa-flask"></i></button>
                                            <button type="button" class="btn btn-link text-warning p-0 border-0 me-2" onclick="openAdjustModal({{ $batch->id }}, '{{ $batch->batch_number }}', {{ $batch->quantity }}, '{{ $batch->unit }}')" title="Adjust Stock"><i class="fas fa-sliders-h"></i></button>
                                            <form action="{{ route('reagents.batches.destroy', [$reagent, $batch]) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this batch?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0 border-0" title="Delete Batch"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">No batches recorded.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Usage Modal --}}
    <div id="usageModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;z-index:1000">
        <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:400px">
            <h3 style="margin-top:0">Record Usage</h3>
            <p style="color:var(--gray-500);font-size:14px;margin-bottom:16px">Batch: <strong id="usageBatchNum"></strong> (<span id="usageAvailable"></span> <span class="modalUnit"></span> available)</p>
            <form id="usageForm" method="POST" action="">
                @csrf
                <div style="margin-bottom:12px">
                    <label style="display:block;margin-bottom:6px;font-weight:500;">Quantity Used <span style="color:#ef4444">*</span></label>
                    <div style="display:flex;align-items:center;gap:8px">
                        <input type="number" name="quantity" id="usageQuantity" min="0.01" step="0.01" class="form-control" style="flex:1" required>
                        <span class="modalUnit" style="color:var(--gray-500)"></span>
                    </div>
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;margin-bottom:6px;font-weight:500;">Note (Optional)</label>
                    <input type="text" name="reference_note" class="form-control" style="width:100%" placeholder="e.g. Daily QC">
                </div>
                <div style="display:flex;gap:10px;justify-content:flex-end">
                    <button type="button" class="btn btn-outline" onclick="closeUsageModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background:#10b981;border-color:#10b981">Record</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Adjust Modal --}}
    <div id="adjustModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;z-index:1000">
        <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:400px">
            <h3 style="margin-top:0">Adjust Stock</h3>
            <p style="color:var(--gray-500);font-size:14px;margin-bottom:16px">Batch: <strong id="adjustBatchNum"></strong> (<span id="adjustAvailable"></span> <span class="modalUnit"></span> available)</p>
            <form id="adjustForm" method="POST" action="">
                @csrf
                <div style="margin-bottom:12px">
                    <label style="display:block;margin-bottom:6px;font-weight:500;">Adjustment Type <span style="color:#ef4444">*</span></label>
                    <select name="adjustment_type" class="form-control" style="width:100%" required>
                        <option value="Deduct">Deduct (Remove Stock)</option>
                        <option value="Add">Add (Increase Stock)</option>
                    </select>
                </div>
                <div style="margin-bottom:12px">
                    <label style="display:block;margin-bottom:6px;font-weight:500;">Quantity <span style="color:#ef4444">*</span></label>
                    <div style="display:flex;align-items:center;gap:8px">
                        <input type="number" name="quantity" min="0.01" step="0.01" class="form-control" style="flex:1" required>
                        <span class="modalUnit" style="color:var(--gray-500)"></span>
                    </div>
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;margin-bottom:6px;font-weight:500;">Reason <span style="color:#ef4444">*</span></label>
                    <input type="text" name="reference_note" class="form-control" style="width:100%" placeholder="e.g. Spillage, Found extra" required>
                </div>
                <div style="display:flex;gap:10px;justify-content:flex-end">
                    <button type="button" class="btn btn-outline" onclick="closeAdjustModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background:#f59e0b;border-color:#f59e0b">Apply</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openUsageModal(batchId, batchNum, qty, unit) {
            document.getElementById('usageBatchNum').innerText = batchNum;
            document.getElementById('usageAvailable').innerText = qty;
            document.getElementById('usageQuantity').max = qty;
            document.querySelectorAll('.modalUnit').forEach(el => el.innerText = unit);
            document.getElementById('usageForm').action = `/reagents/{{$reagent->id}}/batches/${batchId}/usage`;
            document.getElementById('usageModal').style.display = 'flex';
        }
        function closeUsageModal() {
            document.getElementById('usageModal').style.display = 'none';
        }

        function openAdjustModal(batchId, batchNum, qty, unit) {
            document.getElementById('adjustBatchNum').innerText = batchNum;
            document.getElementById('adjustAvailable').innerText = qty;
            document.querySelectorAll('.modalUnit').forEach(el => el.innerText = unit);
            document.getElementById('adjustForm').action = `/reagents/{{$reagent->id}}/batches/${batchId}/adjust`;
            document.getElementById('adjustModal').style.display = 'flex';
        }
        function closeAdjustModal() {
            document.getElementById('adjustModal').style.display = 'none';
        }
    </script>
@endsection
