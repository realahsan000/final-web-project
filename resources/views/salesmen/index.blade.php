@extends('layouts.app')

@section('title', 'Salesman Management')
@section('breadcrumb', 'Admin / Salesman Management')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <div>
        <h2 style="display:flex;align-items:center;gap:8px;margin:0">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
            Salesman Management
        </h2>
        <p style="margin:4px 0 0 0;color:var(--gray-500)">Manage suppliers, track purchases, dues, and payments.</p>
    </div>
    <div style="display:flex;gap:12px">
        <a href="{{ route('admin.salesmen.ledger') }}" style="display:flex;align-items:center;gap:8px;padding:10px 20px;background:#8b5cf6;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;text-decoration:none">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            Salesman Ledger
        </a>
        <button type="button" onclick="openAddModal()" style="display:flex;align-items:center;gap:8px;padding:10px 20px;background:var(--accent);color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Salesman
        </button>
    </div>
</div>

@if(session('success'))
<div style="background:#dcfce7;color:#166534;padding:16px;border-radius:8px;margin-bottom:24px;border:1px solid #bbf7d0;display:flex;justify-content:space-between;align-items:center">
    <div><strong>✓</strong> {{ session('success') }}</div>
    <button type="button" onclick="this.parentElement.style.display='none'" style="background:none;border:none;color:#166534;cursor:pointer;font-size:18px">×</button>
</div>
@endif

@if($errors->any())
<div style="background:#fee2e2;color:#991b1b;padding:16px;border-radius:8px;margin-bottom:24px;border:1px solid #fecaca">
    <ul style="margin:0;padding-left:20px">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
</div>
@endif

{{-- Vibrant Stat Cards --}}
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:24px; margin-bottom: 32px;">
    <div class="vibrant-card card-indigo">
        <div class="vc-top"><div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div></div>
        <div class="vc-bottom"><h3 class="vc-value">{{ $totalSalesmen }}</h3><span class="vc-label">Total Salesmen</span></div>
    </div>
    <div class="vibrant-card card-emerald">
        <div class="vc-top"><div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div></div>
        <div class="vc-bottom"><h3 class="vc-value">{{ $activeSalesmen }}</h3><span class="vc-label">Active Suppliers</span></div>
    </div>
    <div class="vibrant-card card-rose">
        <div class="vc-top"><div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div></div>
        <div class="vc-bottom"><h3 class="vc-value">₨ {{ number_format($totalDue) }}</h3><span class="vc-label">Total Due</span></div>
    </div>
    <div class="vibrant-card card-violet">
        <div class="vc-top"><div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div></div>
        <div class="vc-bottom"><h3 class="vc-value">₨ {{ number_format($totalPaid) }}</h3><span class="vc-label">Total Paid</span></div>
    </div>
</div>

{{-- Salesmen Table --}}
<div class="card">
    <div class="card-header"><h3>Supplier Directory</h3></div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table class="data-table">
                <thead class="dashboard-table-header">
                    <tr>
                        <th style="padding-left:24px">Salesman</th>
                        <th>Company</th>
                        <th>Phone</th>
                        <th>Total Due</th>
                        <th style="text-align:right;padding-right:24px">Actions</th>
                    </tr>
                </thead>
                <tbody class="dashboard-table">
                    @forelse($salesmen as $sm)
                    <tr>
                        <td style="padding-left:24px">
                            <div style="display:flex;align-items:center;gap:12px">
                                <div style="background:linear-gradient(135deg,#8b5cf6,#6d28d9);color:#fff;border-radius:50%;width:36px;height:36px;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:14px">
                                    {{ strtoupper(substr($sm->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 style="margin:0;font-weight:600;color:var(--gray-800)">{{ $sm->name }}</h6>
                                    @if(!$sm->is_active)<span style="font-size:11px;background:#e2e8f0;color:#475569;padding:2px 6px;border-radius:4px">Inactive</span>@endif
                                </div>
                            </div>
                        </td>
                        <td><span style="background:#fef3c7;color:#92400e;padding:4px 8px;border-radius:6px;font-size:13px;font-weight:600">{{ $sm->company_name ?? '—' }}</span></td>
                        <td style="color:var(--gray-600)">{{ $sm->phone ?? '—' }}</td>
                        <td style="font-weight:700;color:{{ $sm->total_due > 0 ? '#dc2626' : '#059669' }}">₨ {{ number_format($sm->total_due) }}</td>
                        <td style="padding-right:24px;text-align:right">
                            <div style="display:flex;justify-content:flex-end;gap:6px">
                                @if($sm->is_active)
                                <button onclick="openPurchaseModal({{ $sm->id }}, '{{ addslashes($sm->name) }}')" style="background:var(--accent);color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;font-size:12px;font-weight:600;display:inline-flex;align-items:center;gap:4px" title="Add Stock">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/></svg>
                                    Stock
                                </button>
                                @if($sm->total_due > 0)
                                <button onclick="openPaymentModal({{ $sm->id }}, '{{ addslashes($sm->name) }}', {{ $sm->total_due }})" style="background:#10b981;color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;font-size:12px;font-weight:600;display:inline-flex;align-items:center;gap:4px" title="Pay">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                    Pay
                                </button>
                                @endif
                                @endif
                                <button onclick="openEditModal({{ $sm->id }}, '{{ addslashes($sm->name) }}', '{{ addslashes($sm->phone ?? '') }}', '{{ addslashes($sm->company_name ?? '') }}', {{ $sm->is_active ? 'true' : 'false' }})" style="background:#f59e0b;color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer" title="Edit">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                </button>
                                <form action="{{ route('admin.salesmen.destroy', $sm) }}" method="POST" style="display:inline" onsubmit="return confirm('Remove this salesman?')">@csrf @method('DELETE')
                                    <button type="submit" style="background:#ef4444;color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer" title="Delete"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:48px 24px;color:var(--gray-500)">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        <h5 style="margin:16px 0 4px;color:var(--gray-700)">No salesmen found</h5>
                        <p style="margin:0">Click "Add Salesman" to get started.</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add/Edit Salesman Modal --}}
<div id="salesmanModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:500px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transform:translateY(20px);transition:all 0.3s;overflow:hidden" id="salesmanModalContent">
        <form id="salesmanForm" method="POST" action="{{ route('admin.salesmen.store') }}">
            @csrf
            <input type="hidden" name="_method" id="salesmanMethod" value="POST">
            <div style="padding:20px 24px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;background:linear-gradient(135deg,#ede9fe,#e0e7ff)">
                <h3 id="salesmanModalTitle" style="margin:0;font-size:18px;font-weight:700;color:#4338ca">Add New Salesman</h3>
                <button type="button" onclick="closeSalesmanModal()" style="background:none;border:none;color:#64748b;cursor:pointer;padding:4px"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
            </div>
            <div style="padding:24px">
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Salesman Name</label>
                    <input type="text" name="name" id="smName" required placeholder="e.g. Ahmed Supplies" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#cbd5e1'">
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Phone Number</label>
                    <input type="text" name="phone" id="smPhone" placeholder="e.g. 0300-1234567" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#cbd5e1'">
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Company Name</label>
                    <input type="text" name="company_name" id="smCompany" placeholder="e.g. Ahmed Medical Traders" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#cbd5e1'">
                </div>
                <div id="smActiveDiv" style="display:none;align-items:center;gap:8px">
                    <input type="checkbox" value="1" id="smActive" name="is_active" checked style="width:16px;height:16px;cursor:pointer">
                    <label for="smActive" style="font-weight:600;font-size:14px;color:#334155;cursor:pointer">Currently Active</label>
                </div>
            </div>
            <div style="padding:16px 24px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:12px">
                <button type="button" onclick="closeSalesmanModal()" style="padding:10px 16px;background:#fff;border:1px solid #cbd5e1;color:#475569;border-radius:6px;font-weight:600;cursor:pointer">Cancel</button>
                <button type="submit" id="smSubmitBtn" style="padding:10px 16px;background:var(--accent);border:none;color:#fff;border-radius:6px;font-weight:600;cursor:pointer">Save Salesman</button>
            </div>
        </form>
    </div>
</div>

{{-- Add Purchase Modal (Multi‑Item) --}}
<div id="purchaseModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:780px;max-height:90vh;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transform:translateY(20px);transition:all 0.3s;overflow:hidden;display:flex;flex-direction:column" id="purchaseModalContent">
        <form id="purchaseForm" method="POST" action="">
            @csrf
            {{-- Header --}}
            <div style="padding:20px 24px;display:flex;justify-content:space-between;align-items:center;background:var(--accent);color:#fff;flex-shrink:0">
                <h3 style="margin:0;font-size:18px;font-weight:700;display:flex;align-items:center;gap:8px">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/></svg>
                    Record Stock Purchases
                </h3>
                <button type="button" onclick="closePurchaseModal()" style="background:none;border:none;color:#fff;cursor:pointer;padding:4px"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
            </div>

            <div style="overflow-y:auto;flex:1;padding:24px">
                <div style="background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;font-weight:600">
                    Purchasing from: <span id="purchaseSalesmanName"></span>
                </div>

                {{-- Shared: Purchase Date & Notes --}}
                <div style="display:flex;gap:16px;margin-bottom:20px">
                    <div style="flex:1">
                        <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Purchase Date</label>
                        <input type="date" name="purchase_date" required value="{{ date('Y-m-d') }}" style="width:100%;height:40px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:14px;outline:none">
                    </div>
                    <div style="flex:1">
                        <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Notes / Invoice # (Optional)</label>
                        <input type="text" name="notes" placeholder="e.g. Invoice #12345" style="width:100%;height:40px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:14px;outline:none">
                    </div>
                </div>

                {{-- Column Headers --}}
                <div style="display:flex;gap:8px;padding:0 0 8px;border-bottom:2px solid #e2e8f0;margin-bottom:12px">
                    <div style="width:200px;font-size:12px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px">Reagent</div>
                    <div style="flex:1;font-size:12px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px">Description</div>
                    <div style="width:80px;font-size:12px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px">Qty</div>
                    <div style="width:100px;font-size:12px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px">Unit Price</div>
                    <div style="width:100px;font-size:12px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:.5px;text-align:right">Total</div>
                    <div style="width:32px"></div>
                </div>

                {{-- Dynamic Item Rows --}}
                <div id="purchaseItemsContainer"></div>

                {{-- Add Item Button --}}
                <button type="button" onclick="addPurchaseRow()" style="display:flex;align-items:center;gap:6px;margin-top:12px;padding:8px 16px;background:#eff6ff;color:#3b82f6;border:1px dashed #93c5fd;border-radius:8px;font-weight:600;font-size:13px;cursor:pointer;width:100%;justify-content:center">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Another Item
                </button>

                {{-- Grand Total --}}
                <div style="display:flex;justify-content:flex-end;align-items:center;gap:16px;margin-top:20px;padding:16px 0;border-top:2px solid #e2e8f0">
                    <span style="font-size:16px;font-weight:700;color:#1e293b">Grand Total:</span>
                    <span id="purchaseGrandTotal" style="font-size:24px;font-weight:800;color:#3b82f6">₨ 0</span>
                </div>
            </div>

            {{-- Footer --}}
            <div style="padding:16px 24px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:12px;flex-shrink:0">
                <button type="button" onclick="closePurchaseModal()" style="padding:10px 16px;background:#fff;border:1px solid #cbd5e1;color:#475569;border-radius:6px;font-weight:600;cursor:pointer">Cancel</button>
                <button type="submit" style="padding:10px 16px;background:var(--accent);border:none;color:#fff;border-radius:6px;font-weight:600;cursor:pointer">Record All Purchases</button>
            </div>
        </form>
    </div>
</div>

{{-- Payment Modal --}}
<div id="paymentModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:500px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transform:translateY(20px);transition:all 0.3s;overflow:hidden" id="paymentModalContent">
        <form id="paymentForm" method="POST" action="">
            @csrf
            <div style="padding:20px 24px;display:flex;justify-content:space-between;align-items:center;background:#10b981;color:#fff">
                <h3 style="margin:0;font-size:18px;font-weight:700;display:flex;align-items:center;gap:8px">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    Make Payment
                </h3>
                <button type="button" onclick="closePaymentModal()" style="background:none;border:none;color:#fff;cursor:pointer;padding:4px"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
            </div>
            <div style="padding:24px">
                <div style="background:#f0fdfa;border:1px solid #ccfbf1;color:#0f766e;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px">
                    Paying <strong id="paymentSalesmanName"></strong> — Current Due: <strong style="color:#dc2626">₨ <span id="paymentDueDisplay"></span></strong>
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Payment Amount (₨)</label>
                    <input type="number" name="amount" id="paymentAmount" required min="1" step="0.01" style="width:100%;height:50px;padding:0 16px;border:2px solid #a7f3d0;border-radius:8px;font-size:20px;font-weight:700;color:#059669;outline:none" onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='#a7f3d0'">
                </div>
                <div style="display:flex;gap:16px;margin-bottom:16px">
                    <div style="flex:1">
                        <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Payment Date</label>
                        <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none">
                    </div>
                    <div style="flex:1">
                        <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Payment Method</label>
                        <select name="payment_method" required style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none;background:#fff">
                            <option value="Cash">Cash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Online">Online</option>
                        </select>
                    </div>
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Reference # (Optional)</label>
                    <input type="text" name="reference_number" placeholder="e.g. Cheque # or Receipt #" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none">
                </div>
                <div>
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Notes (Optional)</label>
                    <input type="text" name="notes" placeholder="e.g. Partial payment" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none">
                </div>
            </div>
            <div style="padding:16px 24px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:12px">
                <button type="button" onclick="closePaymentModal()" style="padding:10px 16px;background:#fff;border:1px solid #cbd5e1;color:#475569;border-radius:6px;font-weight:600;cursor:pointer">Cancel</button>
                <button type="submit" style="padding:10px 16px;background:#10b981;border:none;color:#fff;border-radius:6px;font-weight:600;cursor:pointer">Confirm Payment</button>
            </div>
        </form>
    </div>
</div>

<style>
.vibrant-card{text-decoration:none;color:#fff!important;display:flex;flex-direction:column;justify-content:space-between;padding:24px;border-radius:16px;box-shadow:0 10px 25px -5px rgba(0,0,0,.1),0 8px 10px -6px rgba(0,0,0,.1);transition:transform .25s cubic-bezier(.4,0,.2,1),box-shadow .25s;position:relative;overflow:hidden;min-height:140px}
.vibrant-card:hover{transform:translateY(-5px) scale(1.02);box-shadow:0 20px 25px -5px rgba(0,0,0,.15)}
.vibrant-card::before{content:'';position:absolute;top:-20px;right:-20px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.1)}
.vibrant-card::after{content:'';position:absolute;bottom:-15px;right:40px;width:60px;height:60px;border-radius:50%;background:rgba(255,255,255,.08)}
.card-indigo{background:linear-gradient(135deg,#4f46e5,#7c3aed)}.card-emerald{background:linear-gradient(135deg,#10b981,#059669)}.card-amber{background:linear-gradient(135deg,#f59e0b,#d97706)}.card-rose{background:linear-gradient(135deg,#f43f5e,#e11d48)}.card-violet{background:linear-gradient(135deg,#8b5cf6,#6d28d9)}
.vc-top{display:flex;justify-content:space-between;align-items:flex-start;position:relative;z-index:10}
.vc-icon{width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;color:#fff;backdrop-filter:blur(4px)}
.vc-bottom{position:relative;z-index:10;margin-top:auto}.vc-value{font-size:2rem;font-weight:800;line-height:1;margin:0;text-shadow:0 2px 4px rgba(0,0,0,.1)}
.vc-label{font-size:.95rem;font-weight:600;opacity:.9;margin-top:8px;text-transform:uppercase;letter-spacing:.5px;display:block}
.dashboard-table-header{background:linear-gradient(135deg,#f8fafc,#f1f5f9);border-bottom:2px solid #e2e8f0}
.dashboard-table-header th{color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;font-size:.85rem;padding:14px 16px}
.dashboard-table tbody tr:nth-child(even){background-color:#f8fafc}.dashboard-table tbody tr:hover{background-color:#eef2ff}
.dashboard-table td{padding:14px 16px;font-weight:500;color:#1e293b;border-bottom:1px solid #f1f5f9}
</style>
@endsection

@section('scripts')
<script>
function showModal(id, contentId) {
    let m = document.getElementById(id), c = document.getElementById(contentId);
    m.style.display='flex'; setTimeout(()=>{m.style.opacity='1';c.style.transform='translateY(0)'},10);
}
function hideModal(id, contentId) {
    let m = document.getElementById(id), c = document.getElementById(contentId);
    m.style.opacity='0'; c.style.transform='translateY(20px)'; setTimeout(()=>{m.style.display='none'},300);
}

function openAddModal() {
    document.getElementById('salesmanForm').reset();
    document.getElementById('salesmanForm').action = "{{ route('admin.salesmen.store') }}";
    document.getElementById('salesmanMethod').value = "POST";
    document.getElementById('salesmanModalTitle').innerText = "Add New Salesman";
    document.getElementById('smSubmitBtn').innerText = "Save Salesman";
    document.getElementById('smActiveDiv').style.display = 'none';
    showModal('salesmanModal','salesmanModalContent');
}
function closeSalesmanModal() { hideModal('salesmanModal','salesmanModalContent'); }

function openEditModal(id, name, phone, company, isActive) {
    document.getElementById('salesmanForm').action = "/admin/salesmen/" + id;
    document.getElementById('salesmanMethod').value = "PUT";
    document.getElementById('salesmanModalTitle').innerText = "Edit Salesman";
    document.getElementById('smSubmitBtn').innerText = "Update Salesman";
    document.getElementById('smName').value = name;
    document.getElementById('smPhone').value = phone;
    document.getElementById('smCompany').value = company;
    document.getElementById('smActive').checked = isActive;
    document.getElementById('smActiveDiv').style.display = 'flex';
    showModal('salesmanModal','salesmanModalContent');
}

function openPurchaseModal(id, name) {
    document.getElementById('purchaseForm').action = "/admin/salesmen/" + id + "/purchase";
    document.getElementById('purchaseSalesmanName').innerText = name;
    document.getElementById('purchaseForm').querySelector('[name=purchase_date]').value = "{{ date('Y-m-d') }}";
    document.getElementById('purchaseForm').querySelector('[name=notes]').value = "";
    document.getElementById('purchaseItemsContainer').innerHTML = '';
    addPurchaseRow();
    showModal('purchaseModal','purchaseModalContent');
}
function closePurchaseModal() { hideModal('purchaseModal','purchaseModalContent'); }

// Reagent options HTML (cached for reuse)
const reagentOptionsHtml = `<option value="">— None —</option>@foreach($reagents as $r)<option value="{{ $r->id }}">{{ $r->name }} ({{ $r->item_code }})</option>@endforeach`;

let purchaseRowIndex = 0;
function addPurchaseRow() {
    const i = purchaseRowIndex++;
    const row = document.createElement('div');
    row.id = 'pRow_' + i;
    row.style.cssText = 'display:flex;gap:8px;align-items:center;margin-bottom:8px;padding:10px 0;border-bottom:1px solid #f1f5f9;animation:fadeIn .2s';
    row.innerHTML = `
        <div style="width:200px">
            <select name="items[${i}][reagent_id]" style="width:100%;height:36px;padding:0 6px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;outline:none;background:#fff">${reagentOptionsHtml}</select>
        </div>
        <div style="flex:1">
            <input type="text" name="items[${i}][item_description]" required placeholder="Item description" style="width:100%;height:36px;padding:0 8px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;outline:none">
        </div>
        <div style="width:80px">
            <input type="number" name="items[${i}][quantity]" required min="0.01" step="0.01" value="1" oninput="updatePurchaseTotals()" style="width:100%;height:36px;padding:0 6px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;outline:none;text-align:center">
        </div>
        <div style="width:100px">
            <input type="number" name="items[${i}][unit_price]" required min="0" step="0.01" placeholder="0" oninput="updatePurchaseTotals()" style="width:100%;height:36px;padding:0 6px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;outline:none;text-align:right">
        </div>
        <div style="width:100px;text-align:right;font-weight:700;color:#1e293b;font-size:13px" id="pRowTotal_${i}">₨ 0</div>
        <div style="width:32px;text-align:center">
            <button type="button" onclick="removePurchaseRow(${i})" style="background:none;border:none;color:#ef4444;cursor:pointer;padding:2px" title="Remove"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
        </div>
    `;
    document.getElementById('purchaseItemsContainer').appendChild(row);
}

function removePurchaseRow(i) {
    let el = document.getElementById('pRow_' + i);
    if (el) { el.remove(); updatePurchaseTotals(); }
    // Ensure at least one row
    if (document.getElementById('purchaseItemsContainer').children.length === 0) addPurchaseRow();
}

function updatePurchaseTotals() {
    let grand = 0;
    document.querySelectorAll('#purchaseItemsContainer > div').forEach(row => {
        const id = row.id.replace('pRow_', '');
        const qty = parseFloat(row.querySelector('[name$="[quantity]"]')?.value) || 0;
        const price = parseFloat(row.querySelector('[name$="[unit_price]"]')?.value) || 0;
        const lineTotal = qty * price;
        grand += lineTotal;
        const totalEl = document.getElementById('pRowTotal_' + id);
        if (totalEl) totalEl.innerText = '₨ ' + lineTotal.toLocaleString();
    });
    document.getElementById('purchaseGrandTotal').innerText = '₨ ' + grand.toLocaleString();
}

function openPaymentModal(id, name, due) {
    document.getElementById('paymentForm').action = "/admin/salesmen/" + id + "/payment";
    document.getElementById('paymentSalesmanName').innerText = name;
    document.getElementById('paymentDueDisplay').innerText = due.toLocaleString();
    document.getElementById('paymentAmount').value = due;
    document.getElementById('paymentForm').querySelector('[name=payment_date]').value = "{{ date('Y-m-d') }}";
    showModal('paymentModal','paymentModalContent');
}
function closePaymentModal() { hideModal('paymentModal','paymentModalContent'); }

// Close modals on background click
['salesmanModal','purchaseModal','paymentModal'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) { if(e.target===this) { this.style.opacity='0'; setTimeout(()=>{this.style.display='none'},300); }});
});
</script>
@endsection
