@extends('layouts.app')

@section('title', 'Create Invoice')
@section('breadcrumb', 'Home / Billing / Create Invoice')

@section('content')
<div class="page-header">
    <h2>Create New Invoice</h2>
    <p>Select a patient and add tests/packages to generate a bill.</p>
</div>

<div class="card" x-data="invoiceForm()">
    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf
        <div class="card-body">
            
            {{-- Patient Selection --}}
            <div class="form-group" style="margin-bottom:24px">
                <label class="form-label" for="patient_id">Select Patient <span style="color:red">*</span></label>
                <select name="patient_id" id="patient_id" class="form-input form-select" required>
                    <option value="">-- Select Patient --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }} (MR: {{ $patient->mr_number }})</option>
                    @endforeach
                </select>
            </div>

            <hr style="border-top:1px solid #e2e8f0;margin:24px 0">

            {{-- Item Selection --}}
            <div style="display:flex;gap:16px;margin-bottom:16px;align-items:flex-end">
                <div class="form-group" style="flex:1;margin:0">
                    <label class="form-label">Add Test / Package</label>
                    <select id="item_selector" x-model="selectedItem" class="form-input form-select">
                        <option value="">-- Choose Test or Package --</option>
                        <optgroup label="Tests">
                            @foreach($tests as $test)
                                <option value='{"type":"test","id":{{$test->id}},"name":"{{addslashes($test->name)}}","price":{{$test->price}}}'>{{ $test->name }} - Rs. {{ $test->price }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Packages">
                            @foreach($packages as $package)
                                <option value='{"type":"package","id":{{$package->id}},"name":"{{addslashes($package->name)}} (Package)","price":{{$package->total_price}}}'>{{ $package->name }} - Rs. {{ $package->total_price }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
                <button type="button" @click="addItem" class="btn btn-outline" style="height:42px">+ Add</button>
            </div>

            {{-- Selected Items Table --}}
            <div class="table-wrapper" style="margin-bottom:24px;border:1px solid #e2e8f0;border-radius:6px">
                <table class="data-table" style="margin:0">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th style="width:60px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in items" :key="index">
                            <tr>
                                <td>
                                    <span x-text="item.name"></span>
                                    <input type="hidden" :name="'items['+index+'][type]'" :value="item.type">
                                    <input type="hidden" :name="'items['+index+'][id]'" :value="item.id">
                                </td>
                                <td>Rs. <span x-text="item.price"></span></td>
                                <td>
                                    <input type="number" :name="'items['+index+'][quantity]'" x-model.number="item.quantity" @input="calculateTotals()" class="form-input" style="width:80px;padding:4px" min="1">
                                </td>
                                <td>Rs. <span x-text="(item.price * item.quantity).toFixed(2)"></span></td>
                                <td>
                                    <button type="button" @click="removeItem(index)" style="color:var(--danger-color);background:none;border:none;cursor:pointer;padding:4px">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="items.length === 0">
                            <td colspan="5" style="text-align:center;color:#94a3b8;padding:24px">No items added yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Calculations --}}
            <div style="background:#f8fafc;padding:20px;border-radius:6px;display:flex;justify-content:flex-end">
                <div style="width:300px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px">
                        <span style="font-weight:500;color:#475569">Subtotal</span>
                        <span style="font-weight:600">Rs. <span x-text="subtotal.toFixed(2)"></span></span>
                    </div>
                    
                    <div style="display:flex;gap:8px;margin-bottom:12px;align-items:center">
                        <select name="discount_type" x-model="discountType" @change="calculateTotals()" class="form-input  form-select" style="width:140px;padding:4px">
                            <option value="">No Discount</option>
                            <option value="percentage">% Percentage</option>
                            <option value="fixed">Fixed (Rs)</option>
                        </select>
                        <input type="number" name="discount_value" x-model.number="discountValue" @input="calculateTotals()" x-show="discountType !== ''" class="form-input" style="width:100px;padding:4px" placeholder="0" min="0">
                    </div>

                    <div style="display:flex;justify-content:space-between;margin-bottom:12px;color:var(--danger-color)" x-show="discountAmount > 0">
                        <span style="font-weight:500">Discount Amount</span>
                        <span style="font-weight:600">- Rs. <span x-text="discountAmount.toFixed(2)"></span></span>
                    </div>

                    <div style="display:flex;justify-content:space-between;padding-top:12px;border-top:1px solid #cbd5e1;font-size:18px">
                        <span style="font-weight:600">Total</span>
                        <span style="font-weight:bold;color:var(--primary-color)">Rs. <span x-text="total.toFixed(2)"></span></span>
                    </div>
                </div>
            </div>

            <div style="margin-top:24px;display:flex;justify-content:flex-end;gap:12px">
                <a href="{{ route('invoices.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary" :disabled="items.length === 0">Generate Invoice</button>
            </div>
            
        </div>
    </form>
</div>

<!-- AlpineJS for interactive calculations -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('invoiceForm', () => ({
        selectedItem: '',
        items: [],
        subtotal: 0,
        discountType: '',
        discountValue: null,
        discountAmount: 0,
        total: 0,

        addItem() {
            if (!this.selectedItem) return;
            const item = JSON.parse(this.selectedItem);
            
            // Avoid exact duplicates (group them)
            const existing = this.items.find(i => i.type === item.type && i.id === item.id);
            if(existing) {
                existing.quantity++;
            } else {
                item.quantity = 1;
                this.items.push(item);
            }
            this.selectedItem = '';
            this.calculateTotals();
        },

        removeItem(index) {
            this.items.splice(index, 1);
            this.calculateTotals();
        },

        calculateTotals() {
            this.subtotal = this.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            this.discountAmount = 0;
            let val = parseFloat(this.discountValue) || 0;
            if (this.discountType === 'percentage' && val > 0) {
                this.discountAmount = (this.subtotal * val) / 100;
            } else if (this.discountType === 'fixed' && val > 0) {
                this.discountAmount = val;
            }
            
            this.total = Math.max(0, this.subtotal - this.discountAmount);
        }
    }));
});
</script>
@endsection
