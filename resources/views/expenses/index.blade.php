@extends('layouts.app')

@section('title', 'Expense Management')
@section('breadcrumb', 'Expenses / Management')

@section('content')
{{-- Dashboard Stat Cards --}}
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap:24px; margin-bottom:32px;">
    <div class="vibrant-card card-emerald">
        <div class="vc-top">
            <div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
            <span style="background:rgba(255,255,255,.25);padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600">Today</span>
        </div>
        <div class="vc-bottom"><h3 class="vc-value">₨ {{ number_format($todaySales) }}</h3><span class="vc-label">Today's Sales</span></div>
    </div>
    <div class="vibrant-card card-rose">
        <div class="vc-top">
            <div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></div>
            <span style="background:rgba(255,255,255,.25);padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600">Today</span>
        </div>
        <div class="vc-bottom"><h3 class="vc-value">₨ {{ number_format($todayExpenses) }}</h3><span class="vc-label">Today's Expenses</span></div>
    </div>
    <a href="{{ route('expenses.daily-slip') }}" target="_blank" class="vibrant-card card-amber" style="text-decoration:none;cursor:pointer">
        <div class="vc-top">
            <div class="vc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg></div>
            <span style="background:rgba(255,255,255,.25);padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600">🖨 Print</span>
        </div>
        <div class="vc-bottom"><h3 class="vc-value" style="font-size:1.4rem">Export & Print</h3><span class="vc-label">Today's Expense Slip</span></div>
    </a>
</div>

{{-- Tab Buttons --}}
<div style="display:flex;gap:0;margin-bottom:28px;background:#f1f5f9;border-radius:12px;padding:4px;width:fit-content">
    <button id="tabLabBtn" onclick="switchTab('lab')" class="exp-tab active" style="padding:12px 28px;border:none;border-radius:10px;font-weight:700;font-size:15px;cursor:pointer;display:flex;align-items:center;gap:8px;transition:all .2s">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 3h6v11l-3 3-3-3V3z"/><path d="M6 21h12"/></svg>
        🔬 Lab Expenses
    </button>
    <button id="tabExtBtn" onclick="switchTab('external')" class="exp-tab" style="padding:12px 28px;border:none;border-radius:10px;font-weight:700;font-size:15px;cursor:pointer;display:flex;align-items:center;gap:8px;transition:all .2s">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/></svg>
        🏢 External Expenses
    </button>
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

{{-- Expense Entry Form --}}
<div class="card" style="margin-bottom:32px;border-top:4px solid #3b82f6;overflow:visible">
    <div style="padding:20px 24px;background:rgba(13,148,136,0.05);display:flex;justify-content:space-between;align-items:center">
        <h3 style="margin:0;font-size:18px;font-weight:700;color:var(--accent-dark);display:flex;align-items:center;gap:8px">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span id="formTitle">Log Lab Expense</span>
        </h3>
        <span style="font-size:13px;color:var(--accent);font-weight:600">Amounts above ₨ 5,000 require admin approval</span>
    </div>
    <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data" style="padding:24px">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:20px">
            <div>
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Expense Title *</label>
                <input type="text" name="title" required placeholder="e.g. Lab Reagent Purchase" value="{{ old('title') }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#cbd5e1'">
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Category *</label>
                <select name="expense_category_id" id="categorySelect" required style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none;background:#fff">
                    <option value="">Select Category...</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" data-type="{{ in_array($cat->name, ['Reagents & Supplies','Utilities','Salaries','Maintenance','Supplier Payments','Rent']) ? 'lab' : 'external' }}" {{ old('expense_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Amount (₨) *</label>
                <input type="number" name="amount" required min="1" step="0.01" value="{{ old('amount') }}" placeholder="0.00" style="width:100%;height:42px;padding:0 12px;border:2px solid #c7d2fe;border-radius:8px;font-size:18px;font-weight:700;color:#4338ca;outline:none" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#c7d2fe'">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:20px">
            <div>
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Expense Date *</label>
                <input type="date" name="expense_date" required value="{{ old('expense_date') ?? date('Y-m-d') }}" max="{{ date('Y-m-d') }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none">
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Payment Method *</label>
                <select name="payment_method" required style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none;background:#fff">
                    <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="Bank" {{ old('payment_method') == 'Bank' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="Online" {{ old('payment_method') == 'Online' ? 'selected' : '' }}>Online</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Vendor / Payee (Optional)</label>
                <input type="text" name="vendor" value="{{ old('vendor') }}" placeholder="e.g. WAPDA / PTCL" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none">
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
            <div>
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Description (Optional)</label>
                <textarea name="description" rows="3" placeholder="Additional details about this expense..." style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none;resize:vertical;font-family:inherit">{{ old('description') }}</textarea>
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Reference # (Optional)</label>
                <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="Receipt # or Invoice #" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none;margin-bottom:12px">

                {{-- Photo Upload --}}
                <label style="display:block;font-weight:600;margin-bottom:6px;font-size:13px;color:#334155">Evidence Photos (Optional, max 7)</label>
                <div id="photoUploadArea" style="border:2px dashed #93c5fd;border-radius:10px;padding:16px;text-align:center;cursor:pointer;background:#f8fafc;transition:all .2s" ondragover="event.preventDefault();this.style.borderColor='#3b82f6';this.style.background='#eff6ff'" ondragleave="this.style.borderColor='#93c5fd';this.style.background='#f8fafc'" ondrop="handleDrop(event)">
                    <input type="file" name="attachments[]" id="photoInput" multiple accept=".jpg,.jpeg,.png" style="display:none" onchange="previewPhotos(this)">
                    <div id="uploadPlaceholder" onclick="document.getElementById('photoInput').click()">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#93c5fd" stroke-width="1.5" style="margin:0 auto 8px"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <div style="font-size:13px;color:#64748b">Click or drag photos here · <span style="color:#3b82f6;font-weight:600">Browse</span></div>
                        <div style="font-size:11px;color:#94a3b8;margin-top:4px">JPG, PNG · Max 5MB each · Up to 7 photos</div>
                    </div>
                    <div id="photoPreviewContainer" style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center"></div>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:12px;padding-top:8px;border-top:1px solid #e2e8f0">
            <button type="submit" id="submitBtn" style="padding:12px 28px;background:linear-gradient(135deg,var(--accent),var(--accent-dark));border:none;color:#fff;border-radius:8px;font-weight:700;font-size:15px;cursor:pointer;display:flex;align-items:center;gap:8px;box-shadow:0 4px 12px rgba(13,148,136,.3);transition:all .2s">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                <span id="submitBtnText">Record Lab Expense</span>
            </button>
        </div>
    </form>
</div>

{{-- Expense History --}}
<div class="card">
    <div style="padding:16px 24px;background:linear-gradient(135deg,#f8fafc,#f1f5f9);border-bottom:2px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center">
        <h3 style="margin:0;font-size:16px;font-weight:700;color:#1e293b">Expense History</h3>
        {{-- Filters --}}
        <form method="GET" action="{{ route('expenses.index') }}" style="display:flex;gap:8px;align-items:center">
            <input type="hidden" name="tab" id="filterTab" value="{{ request('tab', 'lab') }}">
            <input type="date" name="start_date" value="{{ request('start_date') }}" placeholder="From" style="height:34px;padding:0 8px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;outline:none">
            <input type="date" name="end_date" value="{{ request('end_date') }}" placeholder="To" style="height:34px;padding:0 8px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;outline:none">
            <select name="status" style="height:34px;padding:0 8px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;outline:none;background:#fff">
                <option value="">All Status</option>
                <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <button type="submit" style="height:34px;padding:0 14px;background:var(--accent);color:#fff;border:none;border-radius:6px;font-weight:600;font-size:13px;cursor:pointer">Filter</button>
            <a href="{{ route('expenses.index') }}" style="height:34px;padding:0 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:16px;display:flex;align-items:center;text-decoration:none;color:#64748b" title="Reset">↺</a>
        </form>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table class="data-table">
                <thead class="dashboard-table-header">
                    <tr>
                        <th style="padding-left:24px">Date</th>
                        <th>Title / Description</th>
                        <th>Category</th>
                        <th>Payment</th>
                        <th>Logged By</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th style="text-align:right;padding-right:24px">Action</th>
                    </tr>
                </thead>
                <tbody class="dashboard-table">
                    @forelse($expenses as $exp)
                    <tr>
                        <td style="padding-left:24px;color:var(--gray-600);font-size:13px;white-space:nowrap">{{ $exp->expense_date->format('d M Y') }}</td>
                        <td>
                            <div style="font-weight:600;color:#1e293b">{{ $exp->title }}</div>
                            @if($exp->description)<div style="font-size:12px;color:var(--gray-500)">{{ \Illuminate\Support\Str::limit($exp->description, 40) }}</div>@endif
                        </td>
                        <td><span style="background:#e0e7ff;color:#3730a3;padding:3px 8px;border-radius:6px;font-size:12px;font-weight:600">{{ $exp->category?->name ?? 'Unknown' }}</span></td>
                        <td style="font-size:13px;color:var(--gray-600)">{{ $exp->payment_method }}</td>
                        <td style="font-size:13px">{{ $exp->creator?->name ?? 'System' }}</td>
                        <td style="font-weight:700;color:#dc2626;font-size:14px">₨ {{ number_format($exp->amount) }}</td>
                        <td>
                            @if($exp->status === 'Approved')
                                <span style="background:#dcfce7;color:#166534;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:600">✓ Approved</span>
                            @elseif($exp->status === 'Pending')
                                <span style="background:#fef9c3;color:#854d0e;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:600">⏳ Pending</span>
                            @else
                                <span style="background:#fee2e2;color:#991b1b;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:600">✗ Rejected</span>
                            @endif
                        </td>
                        <td style="text-align:right;padding-right:24px">
                            <a href="{{ route('expenses.show', $exp) }}" style="background:#eff6ff;color:#3b82f6;padding:5px 12px;border-radius:6px;font-size:12px;font-weight:600;text-decoration:none">Review</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" style="text-align:center;padding:48px 24px;color:var(--gray-500)">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" style="margin:0 auto 12px;display:block"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <h5 style="margin:0 0 4px;color:var(--gray-700)">No expenses found</h5>
                        <p style="margin:0">Use the form above to log your first expense.</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@if($expenses->hasPages())
<div style="margin-top:16px">{{ $expenses->withQueryString()->links() }}</div>
@endif

<style>
.vibrant-card{text-decoration:none;color:#fff!important;display:flex;flex-direction:column;justify-content:space-between;padding:24px;border-radius:16px;box-shadow:0 10px 25px -5px rgba(0,0,0,.1);transition:transform .25s;position:relative;overflow:hidden;min-height:140px}
.vibrant-card:hover{transform:translateY(-5px) scale(1.02)}
.vibrant-card::before{content:'';position:absolute;top:-20px;right:-20px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.1)}
.vibrant-card::after{content:'';position:absolute;bottom:-15px;right:40px;width:60px;height:60px;border-radius:50%;background:rgba(255,255,255,.08)}
.card-emerald{background:linear-gradient(135deg,#10b981,#059669)}.card-rose{background:linear-gradient(135deg,#f43f5e,#e11d48)}.card-amber{background:linear-gradient(135deg,#f59e0b,#d97706)}
.vc-top{display:flex;justify-content:space-between;align-items:flex-start;position:relative;z-index:10}
.vc-icon{width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;color:#fff}
.vc-bottom{position:relative;z-index:10;margin-top:auto}.vc-value{font-size:2rem;font-weight:800;margin:0;text-shadow:0 2px 4px rgba(0,0,0,.1)}.vc-label{font-size:.95rem;font-weight:600;opacity:.9;margin-top:8px;text-transform:uppercase;letter-spacing:.5px;display:block}
.dashboard-table-header{background:linear-gradient(135deg,#f8fafc,#f1f5f9);border-bottom:2px solid #e2e8f0}
.dashboard-table-header th{color:#475569;font-weight:700;text-transform:uppercase;letter-spacing:.5px;font-size:.8rem;padding:14px 16px}
.dashboard-table tbody tr:nth-child(even){background-color:#f8fafc}.dashboard-table tbody tr:hover{background-color:#eef2ff}
.dashboard-table td{padding:14px 16px;font-weight:500;color:#1e293b;border-bottom:1px solid #f1f5f9}
.exp-tab{background:transparent;color:#64748b}.exp-tab.active{background:#fff;color:var(--accent);box-shadow:0 2px 8px rgba(0,0,0,.08)}
</style>
@endsection

@section('scripts')
<script>
// Tab switching
const labCategories = ['Reagents & Supplies','Utilities','Salaries','Maintenance','Supplier Payments','Rent'];
let currentTab = '{{ request("tab", "lab") }}';

function switchTab(tab) {
    currentTab = tab;
    document.getElementById('filterTab').value = tab;
    document.getElementById('tabLabBtn').classList.toggle('active', tab === 'lab');
    document.getElementById('tabExtBtn').classList.toggle('active', tab === 'external');
    document.getElementById('formTitle').innerText = tab === 'lab' ? 'Log Lab Expense' : 'Log External Expense';
    document.getElementById('submitBtnText').innerText = tab === 'lab' ? 'Record Lab Expense' : 'Record External Expense';

    // Filter category dropdown
    const select = document.getElementById('categorySelect');
    Array.from(select.options).forEach(opt => {
        if (!opt.value) return; // skip placeholder
        const type = opt.dataset.type;
        opt.style.display = (type === tab) ? '' : 'none';
        if (opt.style.display === 'none' && opt.selected) opt.selected = false;
    });
}

// Initialize tab on load
switchTab(currentTab);

// Photo upload
function previewPhotos(input) {
    const container = document.getElementById('photoPreviewContainer');
    const placeholder = document.getElementById('uploadPlaceholder');
    const maxFiles = 7;

    if (input.files.length > maxFiles) {
        alert('Maximum 7 photos allowed');
        input.value = '';
        return;
    }

    container.innerHTML = '';
    if (input.files.length > 0) {
        placeholder.style.display = 'none';
        Array.from(input.files).forEach((file, i) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.style.cssText = 'position:relative;width:72px;height:72px;border-radius:8px;overflow:hidden;border:2px solid #e2e8f0';
                div.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover"><div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.5);color:#fff;font-size:9px;text-align:center;padding:2px">${file.name.substring(0,10)}…</div>`;
                container.appendChild(div);
            };
            reader.readAsDataURL(file);
        });

        // Add "more" btn
        const addMore = document.createElement('div');
        addMore.style.cssText = 'width:72px;height:72px;border-radius:8px;border:2px dashed #93c5fd;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#3b82f6;font-size:24px';
        addMore.innerText = '+';
        addMore.title = 'Change photos';
        addMore.onclick = () => document.getElementById('photoInput').click();
        container.appendChild(addMore);
    } else {
        placeholder.style.display = '';
    }
}

function handleDrop(e) {
    e.preventDefault();
    const area = document.getElementById('photoUploadArea');
    area.style.borderColor = '#93c5fd';
    area.style.background = '#f8fafc';
    const input = document.getElementById('photoInput');
    input.files = e.dataTransfer.files;
    previewPhotos(input);
}
</script>
@endsection
