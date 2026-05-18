<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lab Management System — @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- ===== LEFT SIDEBAR ===== --}}
    <aside class="sidebar">
        <div class="sidebar-logo" style="background-color: #ffffff; display: flex; align-items: center; justify-content: center; padding: 20px; border-bottom: 3px solid #ef4444; margin-bottom: 15px;">
            <a href="{{ route('dashboard') }}" style="display: block; text-decoration: none;">
                <img src="{{ asset('images/logo.png') }}" alt="Allied Lab" style="width: 100%; max-width: 200px; height: auto; display: block;">
            </a>
        </div>

        <nav class="sidebar-nav">
            {{-- Dashboard — all roles --}}
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span>Overview</span>
            </a>

            {{-- Patients — Admin + Receptionist + Technician (read-only) --}}
            @if (auth()->user()->isAdmin() || auth()->user()->isReceptionist())
            <a href="{{ route('patients.index') }}" class="nav-item {{ request()->is('patients*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Patient Directory</span>
            </a>
            @endif

            {{-- + Register Patient Sidebar Button --}}
            @if (auth()->user()->isAdmin() || auth()->user()->isReceptionist())
            <div style="padding: 4px 14px 10px 14px;">
                <a href="{{ route('patients.create') }}" style="display:flex;align-items:center;justify-content:center;gap:6px;background:linear-gradient(135deg, #0d9488, #0f766e);color:#ffffff;font-weight:600;font-size:13px;padding:10px 16px;border-radius:8px;text-decoration:none;transition:all 0.3s;box-shadow:0 2px 8px rgba(13,148,136,0.25);">
                    + Register Patient
                </a>
            </div>
            @endif

            {{-- Patient Search — all roles --}}
            <a href="{{ route('patient.search') }}" class="nav-item {{ request()->is('patient-search*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <span>Patient Lookup</span>
            </a>

            {{-- Tests — Admin Only --}}
            @if (auth()->user()->isAdmin())
            <a href="{{ route('test-management.tests.index') }}" class="nav-item {{ request()->is('test-management*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 3h6v11l-3 3-3-3V3z"/>
                    <path d="M6 21h12"/>
                    <path d="M6 21l3-6"/>
                    <path d="M18 21l-3-6"/>
                </svg>
                <span>Test Catalog</span>
            </a>
            @endif

            {{-- Result Entry — Admin Only --}}
            @if (auth()->user()->isAdmin())
            <a href="{{ route('lab-reports.index') }}" class="nav-item {{ request()->is('lab-reports*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                <span>Result Processing</span>
            </a>
            @endif

            {{-- Quick Edit Report --}}
            @if(auth()->check() && auth()->user()->isAdmin())
            <a href="#" onclick="openQuickEditModal(); return false;" class="nav-item">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <span>Fast Edit</span>
            </a>
            @endif

            {{-- Reports — Admin Only --}}
            @if (auth()->user()->isAdmin())
            <a href="{{ route('reports.index') }}" class="nav-item {{ request()->is('reports*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
                <span>Patient Reports</span>
            </a>
            @elseif (auth()->user()->isReceptionist())
            <a href="{{ route('reports.readonly') }}" class="nav-item {{ request()->is('reports-view*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
                <span>Patient Reports</span>
            </a>
            @endif

            {{-- Billing — Admin + Receptionist --}}
            @if (auth()->user()->isAdmin() || auth()->user()->isReceptionist())
            <a href="{{ route('invoices.index') }}" class="nav-item {{ request()->is('invoices*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                    <line x1="1" y1="10" x2="23" y2="10"/>
                </svg>
                <span>Billing Center</span>
            </a>

            {{-- Financial Reports & Cash Entries — Admin + Receptionist --}}
            <a href="{{ route('financial-reports.dashboard') }}" class="nav-item {{ request()->is('financial-reports*') || request()->is('cash-entries*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
                <span>Finance Hub</span>
            </a>

            {{-- Expenses — Admin + Receptionist --}}
            <a href="{{ route('expenses.index') }}" class="nav-item {{ request()->is('expenses*') || request()->is('expense-categories*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="2" x2="12" y2="22"/>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
                <span>Expense Management</span>
            </a>

            {{-- Profit & Loss — Admin + Receptionist --}}
            <a href="{{ route('profit-loss.index') }}" class="nav-item {{ request()->is('profit-loss*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"/>
                    <line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="14"/>
                </svg>
                <span>Profit & Loss</span>
            </a>
            @endif

            {{-- Accounts — all roles --}}
            <a href="{{ route('accounts') }}" class="nav-item {{ request()->is('accounts') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                <span>Ledgers</span>
            </a>

            {{-- Inventory (R19) — all roles --}}
            <a href="{{ route('reagents.index') }}" class="nav-item {{ request()->is('reagents*') || request()->is('low-stock*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                    <line x1="12" y1="22.08" x2="12" y2="12"/>
                </svg>
                <span>Stock Control</span>
                @php 
                    try {
                        $lowStockBadge = \App\Models\Reagent::lowStock()->count(); 
                        $expiryBadge = \App\Models\ReagentBatch::whereIn('expiry_status', ['Expiring Soon', 'Critical', 'Expired'])->count();
                    } catch (\Exception $e) {
                        $lowStockBadge = 0;
                        $expiryBadge = 0;
                    }
                @endphp
                @if($lowStockBadge > 0)
                    <span style="background:#ef4444;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:auto" title="Low Stock">{{ $lowStockBadge }}</span>
                @endif
                @if($expiryBadge > 0)
                    <span style="background:#f97316;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:4px" title="Expiry Alerts">⚠ {{ $expiryBadge }}</span>
                @endif
            </a>
            <a href="{{ route('stock-movements.index') }}" class="nav-item {{ request()->is('stock-movements*') ? 'active' : '' }}" style="padding-left:44px;font-size:14px;min-height:36px;opacity:0.9">
                <span>Movement Log</span>
            </a>

            @if(auth()->user()->isAdmin() || auth()->user()->isReceptionist())
            <a href="{{ route('appointments.index') }}" class="nav-item {{ request()->is('appointments*') && !request()->is('appointments-view*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>Scheduling</span>
                @php try { $pendingAppts = \App\Models\Appointment::where('status', 'pending')->count(); } catch (\Exception $e) { $pendingAppts = 0; } @endphp
                @if($pendingAppts > 0)
                    <span style="background:#eab308;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:auto" title="Pending">{{ $pendingAppts }}</span>
                @endif
            </a>
            @endif

            {{-- User Management — Admin only --}}
            @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Access & Roles</span>
            </a>
            
            {{-- Staff Salary Management --}}
            <a href="{{ route('admin.staff.index') }}" class="nav-item {{ request()->is('admin/staff*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
                <span>Payroll</span>
            </a>
            
            {{-- Salesman Management --}}
            <a href="{{ route('admin.salesmen.ledger') }}" class="nav-item {{ request()->is('admin/salesmen*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle>
                </svg>
                <span>Field Representatives</span>
                @php try { $salesmenDueBadge = \App\Models\Salesman::where('total_due', '>', 0)->count(); } catch (\Exception $e) { $salesmenDueBadge = 0; } @endphp
                @if($salesmenDueBadge > 0)
                    <span style="background:#ef4444;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:auto" title="Due Payments">{{ $salesmenDueBadge }}</span>
                @endif
            </a>

            {{-- Doctors & Commissions (R16) --}}
            <a href="{{ route('doctors.index') }}" class="nav-item {{ request()->is('doctors*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21v-2a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v2"></path><circle cx="10" cy="7" r="4"></circle><line x1="21" y1="8" x2="17" y2="12"></line><line x1="21" y1="12" x2="17" y2="8"></line>
                </svg>
                <span>Physicians</span>
            </a>
            <a href="{{ route('commissions.index') }}" class="nav-item {{ request()->routeIs('commissions*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
                <span>Payouts</span>
            </a>
            <a href="{{ route('referral-report.index') }}" class="nav-item {{ request()->routeIs('referral-report*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
                <span>Referral Analytics</span>
            </a>

            {{-- Backups (R21) — Admin only --}}
            <a href="{{ route('admin.backups.index') }}" class="nav-item {{ request()->is('admin/backups*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span>Data Vault</span>
            </a>

            {{-- SMS Notifications (R22) — Admin only --}}
            <a href="{{ route('admin.sms-notifications.index') }}" class="nav-item {{ request()->is('admin/sms-notifications*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <span>SMS Gateway</span>
                @php try { $failedSmsBadge = \App\Models\SmsNotification::where('status', 'failed')->count(); } catch (\Exception $e) { $failedSmsBadge = 0; } @endphp
                @if($failedSmsBadge > 0)
                    <span style="background:#ef4444;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:auto" title="Failed SMS">{{ $failedSmsBadge }}</span>
                @endif
            </a>
            @endif

            {{-- Change Password — all roles --}}
            <a href="{{ route('password.change') }}" class="nav-item {{ request()->is('password/change') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <span>Account Security</span>
            </a>

            {{-- Settings — all roles --}}
            <a href="{{ route('settings') }}" class="nav-item {{ request()->is('settings') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1.08-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1.08 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1.08 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1.08z"/>
                </svg>
                <span>System Configuration</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-badge">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="user-info">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role">{{ auth()->user()->role->name ?? 'User' }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn" title="Logout">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== MAIN WRAPPER ===== --}}
    <div class="main-wrapper">
        {{-- ===== TOP HEADER BAR ===== --}}
        <header class="topbar">
            <div class="topbar-left">
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
                <span class="page-breadcrumb">@yield('breadcrumb', 'Home')</span>
            </div>
            <div class="topbar-right">
                <div style="position: relative;">
                    <form id="globalSearchForm" action="{{ route('patient.search.results') }}" method="GET" class="search-box" style="margin: 0;">
                        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="text" id="globalSearchInput" name="q" placeholder="Search patient..." class="search-input no-enter-tab" value="{{ request()->routeIs('patient.search.results') || request()->routeIs('patient.search') ? request('q') : '' }}" autocomplete="off">
                    </form>
                    <ul id="globalAutocompleteResults" style="display:none; position:absolute; top:calc(100% + 4px); right:0; width:340px; background:#fff; border:1px solid #e2e8f0; border-radius:8px; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05); padding:0; margin:0; list-style:none; z-index:9999; max-height:400px; overflow-y:auto;">
                    </ul>
                </div>
                <button class="icon-btn" title="Alerts" onclick="window.location='{{ route('low-stock.dashboard') }}'">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    @php $totalAlerts = ($lowStockBadge ?? 0) + ($expiryBadge ?? 0); @endphp
                    @if($totalAlerts > 0)
                        <span class="badge">{{ $totalAlerts }}</span>
                    @endif
                </button>
                <div class="topbar-divider"></div>
                <div class="topbar-profile">
                    <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="profile-info">
                        <span class="profile-name">{{ auth()->user()->name }}</span>
                        <span class="profile-role">{{ auth()->user()->role->name ?? 'User' }}</span>
                    </div>
                </div>
            </div>
        </header>

        {{-- ===== MAIN CONTENT ===== --}}
        <main class="content">
            @yield('content')
        </main>
    </div>

    @if(auth()->check() && auth()->user()->isAdmin())
    {{-- Quick Edit Modal --}}
    <div id="quickEditModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s">
        <div style="background:#fff;border-radius:20px;width:90%;max-width:600px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);transform:scale(0.95) translateY(20px);transition:all 0.3s cubic-bezier(0.175,0.885,0.32,1.275);overflow:hidden" id="quickEditModalContent">
            <div style="background:linear-gradient(135deg,#fef3c7,#fde68a);padding:24px 32px;border-bottom:2px solid #fde047;display:flex;align-items:center;justify-content:space-between">
                <div style="display:flex;align-items:center;gap:14px">
                    <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(245,158,11,0.3)">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </div>
                    <div>
                        <h3 style="margin:0;font-size:20px;font-weight:800;color:#92400e;letter-spacing:-0.2px">Quick Edit Report</h3>
                        <p style="margin:2px 0 0 0;color:#b45309;font-size:13px;font-weight:600">Search and edit an existing report</p>
                    </div>
                </div>
                <button type="button" onclick="closeQuickEditModal()" style="background:none;border:none;color:#d97706;cursor:pointer;padding:8px;border-radius:8px;display:flex;align-items:center;justify-content:center;transition:background 0.2s" onmouseover="this.style.background='rgba(217,119,6,0.1)'" onmouseout="this.style.background='none'">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div style="padding:32px">
                <label style="font-weight:700;color:#334155;font-size:15px;margin-bottom:12px;display:block">Search by MR Number or Report Number</label>
                <input type="text" id="editReportSearch" placeholder="e.g. LAB-2026-00001 or REP-2026-00001" style="width:100%;height:56px;padding:0 20px;border:2px solid #fde68a;border-radius:14px;font-size:16px;color:#1e293b;outline:none;background:#fffbeb;transition:all 0.2s">
                <div id="editReportResult" style="margin-top:16px;display:none"></div>
                <div style="margin-top:28px;display:flex;gap:12px;justify-content:flex-end">
                    <a href="{{ route('lab-reports.index') }}" style="height:48px;padding:0 24px;border-radius:12px;font-size:15px;font-weight:700;border:2px solid #e2e8f0;color:#64748b;background:#f8fafc;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:all 0.2s;white-space:nowrap" class="action-btn-sec">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        View All
                    </a>
                    <button type="button" onclick="searchReport()" style="height:48px;padding:0 28px;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;border:none;color:#fff;background:linear-gradient(135deg,#f59e0b,#d97706);transition:all 0.2s;box-shadow:0 4px 10px rgba(245,158,11,0.3)" class="action-btn-main">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:8px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Search & Edit
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
    function searchReport() {
        var editInput = document.getElementById('editReportSearch');
        if (!editInput) return;
        var query = editInput.value.trim();
        var resultDiv = document.getElementById('editReportResult');
        if (query === '') {
            if (resultDiv) {
                resultDiv.style.display = 'block';
                resultDiv.innerHTML = '<div style="padding:16px 20px;background:#fef2f2;border-radius:12px;border:1px solid #fecaca;color:#b91c1c;font-weight:600;font-size:15px;display:flex;align-items:center;gap:10px"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>Please enter a report number or MR number to search.</div>';
            }
            return;
        }
        if (resultDiv) {
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = '<div style="padding:16px;text-align:center;color:#64748b;font-weight:500;">Searching...</div>';
        }
        fetch('/api/search-reports?q=' + encodeURIComponent(query))
            .then(res => res.json())
            .then(data => {
                if (!resultDiv) return;
                if (data.length === 0) {
                    resultDiv.innerHTML = '<div style="padding:16px 20px;background:#fef2f2;border-radius:12px;border:1px solid #fecaca;color:#b91c1c;font-weight:500;">No reports found for "'+query+'".</div>';
                    return;
                }
                let html = '<div style="display:flex;flex-direction:column;gap:8px;max-height:300px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:12px;padding:8px;background:#f8fafc;">';
                data.forEach(report => {
                    html += `<a href="/lab-reports/${report.id}/edit" style="display:block;padding:12px 16px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;text-decoration:none;color:#1e293b;transition:all 0.2s" onmouseover="this.style.borderColor='#fbbf24';this.style.boxShadow='0 4px 6px rgba(251,191,36,0.1)'" onmouseout="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'"><div style="font-weight:800;color:#92400e;margin-bottom:6px;font-size:16px">${report.report_number}</div><div style="font-size:14px;color:#475569;display:flex;flex-wrap:wrap;gap:12px"><span><strong style="color:#334155">MR:</strong> ${report.mr_number || 'N/A'}</span><span><strong style="color:#334155">Name:</strong> ${report.patient_name || 'N/A'}</span><span><strong style="color:#334155">Date:</strong> ${report.date || 'N/A'}</span></div></a>`;
                });
                html += '</div>';
                resultDiv.innerHTML = html;
            })
            .catch(err => {
                if (resultDiv) resultDiv.innerHTML = '<div style="padding:16px;color:#ef4444;font-weight:600;">Error searching reports. Please try again.</div>';
            });
    }

    function openQuickEditModal() {
        var modal = document.getElementById('quickEditModal');
        var content = document.getElementById('quickEditModalContent');
        var searchInput = document.getElementById('editReportSearch');
        var resultDiv = document.getElementById('editReportResult');
        if (modal && content) {
            modal.style.display = 'flex';
            if (searchInput) {
                searchInput.value = '';
                searchInput.style.borderColor = '#fde68a';
                searchInput.style.boxShadow = 'none';
            }
            if (resultDiv) {
                resultDiv.style.display = 'none';
            }
            setTimeout(function() {
                modal.style.opacity = '1';
                content.style.transform = 'scale(1) translateY(0)';
                if (searchInput) searchInput.focus();
            }, 10);
        }
    }

    function closeQuickEditModal() {
        var modal = document.getElementById('quickEditModal');
        var content = document.getElementById('quickEditModalContent');
        if (modal && content) {
            modal.style.opacity = '0';
            content.style.transform = 'scale(0.95) translateY(20px)';
            setTimeout(function() {
                modal.style.display = 'none';
            }, 300);
        }
    }

    window.addEventListener('click', function(event) {
        var modal = document.getElementById('quickEditModal');
        if (event.target === modal) {
            closeQuickEditModal();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        var editInput = document.getElementById('editReportSearch');
        if (editInput) {
            let timeout = null;
            editInput.addEventListener('keyup', function(e) {
                clearTimeout(timeout);
                timeout = setTimeout(searchReport, 400); 
            });
            editInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(timeout);
                    searchReport();
                }
            });
            editInput.addEventListener('focus', function() {
                this.style.borderColor = '#f59e0b';
                this.style.boxShadow = '0 0 0 4px rgba(245,158,11,0.15)';
            });
            editInput.addEventListener('blur', function() {
                this.style.borderColor = '#fde68a';
                this.style.boxShadow = 'none';
            });
        }
    });
    </script>
    @endif

    {{-- Global: Enter key moves to next input field in all forms --}}
    <script>
    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Enter') return;
        const el = e.target;
        // Skip textareas (Enter = newline), submit buttons, and elements with data-no-enter-nav
        if (el.tagName === 'TEXTAREA' || el.type === 'submit' || el.dataset.noEnterNav) return;
        // Only handle form inputs and selects
        if (el.tagName !== 'INPUT' && el.tagName !== 'SELECT') return;
        // Don't interfere with search fields that have their own Enter handlers
        if (el.classList.contains('no-enter-tab')) return;

        e.preventDefault();

        // Find the closest form or modal container
        const container = el.closest('form') || el.closest('[role="dialog"]') || el.closest('.modal') || document.body;

        // Get all focusable fields in the container
        const fields = Array.from(container.querySelectorAll(
            'input:not([type="hidden"]):not([type="submit"]):not([type="button"]):not([disabled]):not([readonly]),' +
            'select:not([disabled]),' +
            'textarea:not([disabled]):not([readonly])'
        )).filter(f => f.offsetParent !== null); // Only visible fields

        const idx = fields.indexOf(el);
        if (idx > -1 && idx < fields.length - 1) {
            // Move to next field
            fields[idx + 1].focus();
            // Select text in input fields for easy overwrite
            if (fields[idx + 1].tagName === 'INPUT' && fields[idx + 1].select) {
                fields[idx + 1].select();
            }
        } else if (idx === fields.length - 1) {
            // Last field — find the submit button and focus it
            const submitBtn = container.querySelector('button[type="submit"], input[type="submit"]');
            if (submitBtn) submitBtn.focus();
        }
    });
    </script>

    {{-- Session Keep-Alive: Pings the server every 5 minutes to prevent CSRF timeout --}}
    <script>
    setInterval(function() {
        fetch('/up').then(function(response) {
            if (response.status === 419) {
                console.warn('Session expired. Auto-refresh might be needed.');
            }
        }).catch(function(err) { console.error('Keep-alive failed', err); });
    }, 300000); // 5 minutes
    </script>


    {{-- Global Search Autocomplete Logic --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const globalInput = document.getElementById('globalSearchInput');
        const globalResults = document.getElementById('globalAutocompleteResults');
        let globalDebounce = null;
        
        if (!globalInput || !globalResults) return;

        globalInput.addEventListener('input', function() {
            clearTimeout(globalDebounce);
            const q = this.value.trim();
            
            if (q.length < 2) {
                globalResults.style.display = 'none';
                return;
            }

            globalDebounce = setTimeout(() => {
                fetch(`{{ route('patient.search.autocomplete') }}?q=${encodeURIComponent(q)}`)
                    .then(response => response.json())
                    .then(patients => {
                        if (patients.length > 0) {
                            globalResults.innerHTML = '';
                            patients.forEach(p => {
                                const li = document.createElement('li');
                                li.style.cssText = 'padding:12px 16px; cursor:pointer; border-bottom:1px solid #f1f5f9; display:flex; flex-direction:column; transition:background 0.2s;';
                                li.onmouseover = function() { this.style.backgroundColor = '#f8fafc'; };
                                li.onmouseout = function() { this.style.backgroundColor = 'transparent'; };
                                
                                const nameDiv = document.createElement('div');
                                nameDiv.style.cssText = 'font-weight:600; color:#1e293b; font-size:14px; margin-bottom:4px;';
                                nameDiv.textContent = p.name;
                                
                                const detailsDiv = document.createElement('div');
                                detailsDiv.style.cssText = 'display:flex; gap:12px; font-size:12px; color:#64748b; align-items:center;';
                                
                                const mrSpan = document.createElement('span');
                                mrSpan.style.cssText = 'background:#eff6ff; color:#1d4ed8; padding:2px 6px; border-radius:4px; font-weight:500; font-size:11px;';
                                mrSpan.textContent = p.mr_number;
                                
                                const phoneSpan = document.createElement('span');
                                phoneSpan.innerHTML = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:4px;margin-top:-2px"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>${p.phone || 'N/A'}`;
                                
                                detailsDiv.appendChild(mrSpan);
                                detailsDiv.appendChild(phoneSpan);
                                
                                li.appendChild(nameDiv);
                                li.appendChild(detailsDiv);
                                
                                li.addEventListener('click', function() {
                                    globalInput.value = p.mr_number;
                                    globalResults.style.display = 'none';
                                    document.getElementById('globalSearchForm').submit();
                                });
                                
                                globalResults.appendChild(li);
                            });
                            
                            const viewAllLi = document.createElement('li');
                            viewAllLi.style.cssText = 'padding:10px 16px; text-align:center; background:#f8fafc; border-top:1px solid #e2e8f0; border-radius:0 0 8px 8px; cursor:pointer;';
                            viewAllLi.innerHTML = `<span style="color:#0ea5e9; font-weight:600; font-size:13px;">View all matches for "${q}"</span>`;
                            viewAllLi.addEventListener('click', function() { document.getElementById('globalSearchForm').submit(); });
                            globalResults.appendChild(viewAllLi);
                            
                            globalResults.style.display = 'block';
                        } else {
                            globalResults.innerHTML = '<li style="padding:16px; text-align:center; color:#64748b; font-size:13px;">No patients found</li>';
                            globalResults.style.display = 'block';
                        }
                    })
                    .catch(() => {
                        globalResults.style.display = 'none';
                    });
            }, 300);
        });

        document.addEventListener('click', function(e) {
            if (!globalInput.contains(e.target) && !globalResults.contains(e.target)) {
                globalResults.style.display = 'none';
            }
        });
    });
    </script>


    {{-- Global: Auto-focus first input field on page load --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Find the main content area (skip topbar search)
        var content = document.querySelector('.content');
        if (!content) return;

        // Find the first visible, focusable field in the content area
        var firstField = content.querySelector(
            'input:not([type="hidden"]):not([type="submit"]):not([type="button"]):not([disabled]):not([readonly]),' +
            'select:not([disabled]),' +
            'textarea:not([disabled]):not([readonly])'
        );

        if (firstField && firstField.offsetParent !== null) {
            // Small delay to ensure all JS initializations (select2, etc.) are done
            setTimeout(function() {
                firstField.focus();
                // If it's a text input, place cursor at end
                if (firstField.tagName === 'INPUT' && firstField.type === 'text' && firstField.value) {
                    firstField.setSelectionRange(firstField.value.length, firstField.value.length);
                }
            }, 150);
        }
    });
    </script>

    @yield('scripts')
</body>
</html>
