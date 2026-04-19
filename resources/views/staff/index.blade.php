@extends('layouts.app')

@section('title', 'Staff Salary Management')
@section('breadcrumb', 'Admin / Staff Salary Management')

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <div>
        <h2 style="display:flex;align-items:center;gap:8px;margin:0">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            Staff Salary Management
        </h2>
        <p style="margin:4px 0 0 0;color:var(--gray-500)">Manage clinic staff, their salaries, and track payment history.</p>
    </div>
    <button type="button" class="action-btn-main" onclick="openStaffModal()" style="display:flex;align-items:center;gap:8px;padding:10px 20px;background:var(--accent);color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="me-1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        Add New Staff
    </button>
</div>

@if(session('success'))
<div style="background:#dcfce7;color:#166534;padding:16px;border-radius:8px;margin-bottom:24px;border:1px solid #bbf7d0;display:flex;justify-content:space-between;align-items:center">
    <div><strong>Success!</strong> {{ session('success') }}</div>
    <button type="button" onclick="this.parentElement.style.display='none'" style="background:none;border:none;color:#166534;cursor:pointer">×</button>
</div>
@endif

@if($errors->any())
<div style="background:#fee2e2;color:#991b1b;padding:16px;border-radius:8px;margin-bottom:24px;border:1px solid #fecaca">
    <ul style="margin:0;padding-left:20px">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

@php
    $totalStaff = $staffMembers->count();
    $activeStaff = $staffMembers->where('is_active', true)->count();
    $totalMonthlySalary = $staffMembers->where('is_active', true)->sum('salary');
    $totalPaid = $staffMembers->sum('total_taken');
@endphp

{{-- Vibrant Stat Cards --}}
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:24px; margin-bottom: 32px;">
    <div class="vibrant-card card-indigo">
        <div class="vc-top">
            <div class="vc-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
        </div>
        <div class="vc-bottom">
            <h3 class="vc-value">{{ $totalStaff }}</h3>
            <span class="vc-label">Total Staff</span>
        </div>
    </div>

    <div class="vibrant-card card-emerald">
        <div class="vc-top">
            <div class="vc-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
        </div>
        <div class="vc-bottom">
            <h3 class="vc-value">{{ $activeStaff }}</h3>
            <span class="vc-label">Active Staff</span>
        </div>
    </div>

    <div class="vibrant-card card-amber">
        <div class="vc-top">
            <div class="vc-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
        </div>
        <div class="vc-bottom">
            <h3 class="vc-value">₨ {{ number_format($totalMonthlySalary) }}</h3>
            <span class="vc-label">Monthly Salary Load</span>
        </div>
    </div>

    <div class="vibrant-card card-violet">
        <div class="vc-top">
            <div class="vc-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
            </div>
        </div>
        <div class="vc-bottom">
            <h3 class="vc-value">₨ {{ number_format($totalPaid) }}</h3>
            <span class="vc-label">Total Salary Paid</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Staff Directory</h3>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table class="data-table">
                <thead class="dashboard-table-header">
                    <tr>
                        <th style="padding-left:24px">Staff Name</th>
                        <th>Role</th>
                        <th>Joining Date</th>
                        <th>Monthly Salary</th>
                        <th>Total Salary Taken</th>
                        <th style="padding-right:24px;text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody class="dashboard-table">
                    @forelse($staffMembers as $staff)
                    <tr>
                        <td style="padding-left:24px">
                            <div style="display:flex;align-items:center;gap:12px">
                                <div style="background:var(--accent);color:#fff;border-radius:50%;width:36px;height:36px;display:flex;align-items:center;justify-content:center;font-weight:bold">
                                    {{ strtoupper(substr($staff->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 style="margin:0;font-weight:600;color:var(--gray-800)">{{ $staff->name }}</h6>
                                    @if(!$staff->is_active)
                                        <span style="font-size:11px;background:#e2e8f0;color:#475569;padding:2px 6px;border-radius:4px">Inactive</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="background:#e0f2fe;color:#0369a1;padding:4px 8px;border-radius:6px;font-size:13px;font-weight:600">{{ $staff->role }}</span>
                        </td>
                        <td style="color:var(--gray-600)">{{ $staff->joining_date->format('d M, Y') }}</td>
                        <td style="font-weight:600;color:#059669">₨ {{ number_format($staff->salary) }}</td>
                        <td style="font-weight:600;color:var(--accent-dark)">₨ {{ number_format($staff->total_taken) }}</td>
                        <td style="padding-right:24px;text-align:right">
                            <div style="display:flex;justify-content:flex-end;gap:8px">
                                @if($staff->is_active)
                                    <button type="button" onclick="openPayModal({{ $staff->id }}, '{{ addslashes($staff->name) }}', {{ $staff->salary }})" style="background:#10b981;color:white;border:none;padding:6px 12px;border-radius:6px;cursor:pointer;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:4px" title="Pay Salary">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                        Pay
                                    </button>
                                @endif
                                <button type="button" onclick="openEditModal({{ $staff->id }}, '{{ addslashes($staff->name) }}', '{{ addslashes($staff->role) }}', {{ $staff->salary }}, '{{ $staff->joining_date->format('Y-m-d') }}', {{ $staff->is_active ? 'true' : 'false' }})" style="background:#f59e0b;color:white;border:none;padding:6px 10px;border-radius:6px;cursor:pointer" title="Edit">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                </button>
                                <form action="{{ route('admin.staff.destroy', $staff) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to remove this staff member?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:#ef4444;color:white;border:none;padding:6px 10px;border-radius:6px;cursor:pointer" title="Remove">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:48px 24px;color:var(--gray-500)">
                            <div style="margin-bottom:16px">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </div>
                            <h5 style="color:var(--gray-700);margin-bottom:8px">No staff members found</h5>
                            <p style="margin:0">Click "Add New Staff" to start managing salaries.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add/Edit Staff Modal --}}
<div id="staffModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:500px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transform:translateY(20px);transition:all 0.3s;overflow:hidden" id="staffModalContent">
        <form id="staffForm" method="POST" action="{{ route('admin.staff.store') }}">
            @csrf
            <input type="hidden" name="_method" id="staffMethod" value="POST">
            <div style="padding:20px 24px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;background:#f8fafc">
                <h3 id="staffModalTitle" style="margin:0;font-size:18px;font-weight:700;color:#1e293b">Add New Staff</h3>
                <button type="button" onclick="closeStaffModal()" style="background:none;border:none;color:#64748b;cursor:pointer;padding:4px"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
            </div>
            <div style="padding:24px">
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Full Name</label>
                    <input type="text" name="name" id="staffName" required placeholder="e.g. John Doe" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#cbd5e1'">
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Role / Position</label>
                    <input type="text" name="role" id="staffRole" required placeholder="e.g. Nurse, Sweeper" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#cbd5e1'">
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Monthly Salary (₨)</label>
                    <input type="number" name="salary" id="staffSalary" required min="0" step="0.01" value="10000" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#cbd5e1'">
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Joining Date</label>
                    <input type="date" name="joining_date" id="staffJoiningDate" required value="{{ date('Y-m-d') }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#cbd5e1'">
                </div>
                <div id="staffActiveCheckDiv" style="display:none;align-items:center;gap:8px">
                    <input type="checkbox" value="1" id="staffActive" name="is_active" checked style="width:16px;height:16px;cursor:pointer">
                    <label for="staffActive" style="font-weight:600;font-size:14px;color:#334155;cursor:pointer">Currently Active</label>
                </div>
            </div>
            <div style="padding:16px 24px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:12px">
                <button type="button" onclick="closeStaffModal()" style="padding:10px 16px;background:#fff;border:1px solid #cbd5e1;color:#475569;border-radius:6px;font-weight:600;cursor:pointer">Cancel</button>
                <button type="submit" id="staffSubmitBtn" style="padding:10px 16px;background:var(--accent);border:none;color:#fff;border-radius:6px;font-weight:600;cursor:pointer">Save Staff</button>
            </div>
        </form>
    </div>
</div>

{{-- Pay Salary Modal --}}
<div id="payModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:500px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transform:translateY(20px);transition:all 0.3s;overflow:hidden" id="payModalContent">
        <form id="payForm" method="POST" action="">
            @csrf
            <div style="padding:20px 24px;border-bottom:1px solid #10b981;display:flex;justify-content:space-between;align-items:center;background:#10b981;color:white">
                <h3 style="margin:0;font-size:18px;font-weight:700;display:flex;align-items:center;gap:8px">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    Record Salary Payment
                </h3>
                <button type="button" onclick="closePayModal()" style="background:none;border:none;color:white;cursor:pointer;padding:4px"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
            </div>
            <div style="padding:24px">
                <div style="background:#f0fdfa;border:1px solid #ccfbf1;color:#0f766e;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px">
                    <strong id="payStaffNameDisplay"></strong> usually receives <strong>₨ <span id="payStaffSalaryDisplay"></span></strong> per month.
                </div>
                
                <div style="margin-bottom:16px">
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Amount to Pay (₨)</label>
                    <input type="number" name="amount" id="payAmount" required min="1" step="0.01" style="width:100%;height:50px;padding:0 16px;border:2px solid #a7f3d0;border-radius:8px;font-size:20px;font-weight:700;color:#059669;outline:none" onfocus="this.style.borderColor='#10b981'" onblur="this.style.borderColor='#a7f3d0'">
                </div>
                
                <div style="display:flex;gap:16px;margin-bottom:16px">
                    <div style="flex:1">
                        <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Payment Date</label>
                        <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none">
                    </div>
                    <div style="flex:1">
                        <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">For Month / Year</label>
                        <input type="month" name="month_year" required value="{{ date('Y-m') }}" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none">
                    </div>
                </div>
                
                <div>
                    <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px;color:#334155">Notes (Optional)</label>
                    <input type="text" name="notes" placeholder="e.g. Include bonus of 500" style="width:100%;height:42px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:15px;outline:none">
                </div>
            </div>
            <div style="padding:16px 24px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:12px">
                <button type="button" onclick="closePayModal()" style="padding:10px 16px;background:#fff;border:1px solid #cbd5e1;color:#475569;border-radius:6px;font-weight:600;cursor:pointer">Cancel</button>
                <button type="submit" style="padding:10px 16px;background:#10b981;border:none;color:#fff;border-radius:6px;font-weight:600;cursor:pointer">Confirm Payment</button>
            </div>
        </form>
    </div>
</div>

<style>
/* Modern Select Dropdown */
.filter-select {
    min-width: 180px;
    height: 42px;
    padding: 0 16px;
    border: 2px solid var(--gray-200);
    border-radius: 8px;
    background-color: #fff;
    font-size: 0.95rem;
    font-weight: 500;
    color: var(--gray-700);
    cursor: pointer;
    transition: all 0.2s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
}
.filter-select:hover, .filter-select:focus {
    border-color: #8b5cf6;
    outline: none;
    box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
}

/* Vibrant Stat Cards */
.vibrant-card {
    text-decoration: none;
    color: #fff !important;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    min-height: 140px;
}
.vibrant-card:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}
.vibrant-card::before {
    content: '';
    position: absolute;
    top: -20px;
    right: -20px;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
}
.vibrant-card::after {
    content: '';
    position: absolute;
    bottom: -15px;
    right: 40px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}

/* Card Themes */
.card-indigo { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); }
.card-emerald { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
.card-amber { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
.card-rose { background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); }
.card-violet { background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); }

.vc-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
    z-index: 10;
}
.vc-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    backdrop-filter: blur(4px);
}
.vc-bottom {
    position: relative;
    z-index: 10;
    margin-top: auto;
}
.vc-value {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.vc-label {
    font-size: 0.95rem;
    font-weight: 600;
    opacity: 0.9;
    margin-top: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: block;
}

/* Enhanced Tables */
.dashboard-table-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 2px solid #e2e8f0;
}
.dashboard-table-header th {
    color: #475569;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.85rem;
    padding: 14px 16px;
}
.dashboard-table tbody tr:nth-child(even) {
    background-color: #f8fafc;
}
.dashboard-table tbody tr:hover {
    background-color: #eef2ff;
}
.dashboard-table td {
    padding: 14px 16px;
    font-weight: 500;
    color: #1e293b;
    border-bottom: 1px solid #f1f5f9;
}
</style>

@endsection

@section('scripts')
<script>
    function openStaffModal() {
        document.getElementById('staffForm').reset();
        document.getElementById('staffForm').action = "{{ route('admin.staff.store') }}";
        document.getElementById('staffMethod').value = "POST";
        document.getElementById('staffModalTitle').innerText = "Add New Staff";
        document.getElementById('staffSubmitBtn').innerText = "Save Staff";
        document.getElementById('staffJoiningDate').value = "{{ date('Y-m-d') }}";
        document.getElementById('staffSalary').value = "10000";
        document.getElementById('staffActiveCheckDiv').style.display = 'none';
        
        let modal = document.getElementById('staffModal');
        let content = document.getElementById('staffModalContent');
        modal.style.display = 'flex';
        setTimeout(() => {
            modal.style.opacity = '1';
            content.style.transform = 'translateY(0)';
        }, 10);
    }
    
    function closeStaffModal() {
        let modal = document.getElementById('staffModal');
        let content = document.getElementById('staffModalContent');
        modal.style.opacity = '0';
        content.style.transform = 'translateY(20px)';
        setTimeout(() => { modal.style.display = 'none'; }, 300);
    }

    function openEditModal(id, name, role, salary, joiningDate, isActive) {
        document.getElementById('staffForm').action = "/admin/staff/" + id;
        document.getElementById('staffMethod').value = "PUT";
        document.getElementById('staffModalTitle').innerText = "Edit Staff Member";
        document.getElementById('staffSubmitBtn').innerText = "Update Staff";
        
        document.getElementById('staffName').value = name;
        document.getElementById('staffRole').value = role;
        document.getElementById('staffSalary').value = salary;
        document.getElementById('staffJoiningDate').value = joiningDate;
        
        document.getElementById('staffActive').checked = isActive;
        document.getElementById('staffActiveCheckDiv').style.display = 'flex';
        
        let modal = document.getElementById('staffModal');
        let content = document.getElementById('staffModalContent');
        modal.style.display = 'flex';
        setTimeout(() => {
            modal.style.opacity = '1';
            content.style.transform = 'translateY(0)';
        }, 10);
    }

    function openPayModal(id, name, salary) {
        document.getElementById('payForm').action = "/admin/staff/" + id + "/pay";
        document.getElementById('payStaffNameDisplay').innerText = name;
        document.getElementById('payStaffSalaryDisplay').innerText = salary.toLocaleString();
        document.getElementById('payAmount').value = salary;
        
        let modal = document.getElementById('payModal');
        let content = document.getElementById('payModalContent');
        modal.style.display = 'flex';
        setTimeout(() => {
            modal.style.opacity = '1';
            content.style.transform = 'translateY(0)';
        }, 10);
    }
    
    function closePayModal() {
        let modal = document.getElementById('payModal');
        let content = document.getElementById('payModalContent');
        modal.style.opacity = '0';
        content.style.transform = 'translateY(20px)';
        setTimeout(() => { modal.style.display = 'none'; }, 300);
    }
</script>
@endsection
