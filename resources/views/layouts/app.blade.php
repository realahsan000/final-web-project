<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lab Management System — @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- ===== LEFT SIDEBAR ===== --}}
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 3h6v11l-3 3-3-3V3z"/>
                    <path d="M6 21h12"/>
                    <path d="M6 21l3-6"/>
                    <path d="M18 21l-3-6"/>
                </svg>
            </div>
            <span class="logo-text">LabSys</span>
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
                <span>Dashboard</span>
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
                <span>Patients</span>
            </a>
            @elseif (auth()->user()->isTechnician())
            <a href="{{ route('patients.readonly') }}" class="nav-item {{ request()->is('patients-view*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Patients</span>
            </a>
            @endif

            {{-- + Register Patient Sidebar Button --}}
            @if (auth()->user()->isAdmin() || auth()->user()->isReceptionist())
            <div style="padding: 4px 14px 10px 14px;">
                <a href="{{ route('patients.create') }}" style="display:flex;align-items:center;justify-content:center;gap:6px;background:#3b82f6;color:#ffffff;font-weight:600;font-size:13px;padding:10px 16px;border-radius:6px;text-decoration:none;transition:all 0.2s;">
                    + Register Patient
                </a>
            </div>
            @endif

            {{-- Patient Search — all roles --}}
            <a href="{{ route('patient.search') }}" class="nav-item {{ request()->is('patient-search*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <span>Search Patient</span>
            </a>

            {{-- Tests — Admin + Technician --}}
            @if (auth()->user()->isAdmin() || auth()->user()->isTechnician())
            <a href="{{ route('test-management.tests.index') }}" class="nav-item {{ request()->is('test-management*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 3h6v11l-3 3-3-3V3z"/>
                    <path d="M6 21h12"/>
                    <path d="M6 21l3-6"/>
                    <path d="M18 21l-3-6"/>
                </svg>
                <span>Tests</span>
            </a>
            @endif

            {{-- Result Entry (R9) — Admin + Technician --}}
            @if (auth()->user()->isAdmin() || auth()->user()->isTechnician())
            <a href="{{ route('lab-reports.index') }}" class="nav-item {{ request()->is('lab-reports*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                <span>Result Entry</span>
            </a>
            @endif

            {{-- Reports — Admin + Technician + Receptionist (read-only) --}}
            @if (auth()->user()->isAdmin() || auth()->user()->isTechnician())
            <a href="{{ route('reports.index') }}" class="nav-item {{ request()->is('reports*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
                <span>Reports</span>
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
                <span>Reports</span>
            </a>
            @endif

            {{-- Billing — Admin + Receptionist --}}
            @if (auth()->user()->isAdmin() || auth()->user()->isReceptionist())
            <a href="{{ route('invoices.index') }}" class="nav-item {{ request()->is('invoices*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                    <line x1="1" y1="10" x2="23" y2="10"/>
                </svg>
                <span>Billing</span>
            </a>

            {{-- Financial Reports & Cash Entries — Admin + Receptionist --}}
            <a href="{{ route('financial-reports.dashboard') }}" class="nav-item {{ request()->is('financial-reports*') || request()->is('cash-entries*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
                <span>Financials</span>
            </a>

            {{-- Expenses — Admin + Receptionist --}}
            <a href="{{ route('expenses.index') }}" class="nav-item {{ request()->is('expenses*') || request()->is('expense-categories*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="2" x2="12" y2="22"/>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
                <span>Expenses</span>
            </a>

            {{-- Profit & Loss — Admin + Receptionist --}}
            <a href="{{ route('profit-loss.index') }}" class="nav-item {{ request()->is('profit-loss*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"/>
                    <line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="14"/>
                </svg>
                <span>P&L Report</span>
            </a>
            @endif

            {{-- Accounts — all roles --}}
            <a href="{{ route('accounts') }}" class="nav-item {{ request()->is('accounts') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                <span>Accounts</span>
            </a>

            {{-- Inventory (R19) — all roles --}}
            <a href="{{ route('reagents.index') }}" class="nav-item {{ request()->is('reagents*') || request()->is('low-stock*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                    <line x1="12" y1="22.08" x2="12" y2="12"/>
                </svg>
                <span>Inventory</span>
                @php 
                    $lowStockBadge = \App\Models\Reagent::lowStock()->count(); 
                    $expiryBadge = \App\Models\ReagentBatch::whereIn('expiry_status', ['Expiring Soon', 'Critical', 'Expired'])->count();
                @endphp
                @if($lowStockBadge > 0)
                    <span style="background:#ef4444;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:auto" title="Low Stock">{{ $lowStockBadge }}</span>
                @endif
                @if($expiryBadge > 0)
                    <span style="background:#f97316;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:4px" title="Expiry Alerts">⚠ {{ $expiryBadge }}</span>
                @endif
            </a>
            <a href="{{ route('stock-movements.index') }}" class="nav-item {{ request()->is('stock-movements*') ? 'active' : '' }}" style="padding-left:44px;font-size:14px;min-height:36px;opacity:0.9">
                <span>Stock History</span>
            </a>

            {{-- Appointments (R23) — all roles --}}
            @if(auth()->user()->isAdmin() || auth()->user()->isReceptionist())
            <a href="{{ route('appointments.index') }}" class="nav-item {{ request()->is('appointments*') && !request()->is('appointments-view*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>Appointments</span>
                @php $pendingAppts = \App\Models\Appointment::where('status', 'pending')->count(); @endphp
                @if($pendingAppts > 0)
                    <span style="background:#eab308;color:#fff;font-size:10px;padding:1px 6px;border-radius:10px;margin-left:auto" title="Pending">{{ $pendingAppts }}</span>
                @endif
            </a>
            @elseif(auth()->user()->isTechnician())
            <a href="{{ route('appointments.readonly') }}" class="nav-item {{ request()->is('appointments-view*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>Appointments</span>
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
                <span>User Management</span>
            </a>
            
            {{-- Doctors & Commissions (R16) --}}
            <a href="{{ route('doctors.index') }}" class="nav-item {{ request()->is('doctors*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21v-2a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v2"></path><circle cx="10" cy="7" r="4"></circle><line x1="21" y1="8" x2="17" y2="12"></line><line x1="21" y1="12" x2="17" y2="8"></line>
                </svg>
                <span>Doctors</span>
            </a>
            <a href="{{ route('commissions.index') }}" class="nav-item {{ request()->routeIs('commissions*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
                <span>Commissions</span>
            </a>
            <a href="{{ route('referral-report.index') }}" class="nav-item {{ request()->routeIs('referral-report*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
                <span>Referral Report</span>
            </a>

            {{-- Backups (R21) — Admin only --}}
            <a href="{{ route('admin.backups.index') }}" class="nav-item {{ request()->is('admin/backups*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span>Backups</span>
            </a>

            {{-- SMS Notifications (R22) — Admin only --}}
            <a href="{{ route('admin.sms-notifications.index') }}" class="nav-item {{ request()->is('admin/sms-notifications*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <span>SMS Notifications</span>
                @php $failedSmsBadge = \App\Models\SmsNotification::where('status', 'failed')->count(); @endphp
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
                <span>Change Password</span>
            </a>

            {{-- Settings — all roles --}}
            <a href="{{ route('settings') }}" class="nav-item {{ request()->is('settings') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1.08-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1.08 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1.08 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1.08z"/>
                </svg>
                <span>Settings</span>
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
                <div class="search-box">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" placeholder="Search…" class="search-input">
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
    @yield('scripts')
</body>
</html>
