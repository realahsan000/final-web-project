<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Patient Portal — @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- ===== LEFT SIDEBAR ===== --}}
    <aside class="sidebar portal-sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon portal-logo-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <span class="logo-text">Patient Portal</span>
        </div>

        <nav class="sidebar-nav">
            {{-- Dashboard --}}
            <a href="{{ route('patient.dashboard') }}" class="nav-item {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span>Dashboard</span>
            </a>

            {{-- My Reports --}}
            <a href="{{ route('patient.reports') }}" class="nav-item {{ request()->routeIs('patient.reports*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
                <span>My Reports</span>
            </a>

            {{-- My Appointments --}}
            <a href="{{ route('patient.appointments') }}" class="nav-item {{ request()->routeIs('patient.appointments*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <span>My Appointments</span>
            </a>

            {{-- Profile --}}
            <a href="{{ route('patient.profile') }}" class="nav-item {{ request()->routeIs('patient.profile*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                <span>My Profile</span>
            </a>

            {{-- Book Appointment --}}
            <div style="padding: 12px 14px;">
                <a href="{{ route('appointments.book') }}" style="display:flex;align-items:center;justify-content:center;gap:6px;background:rgba(255,255,255,.15);color:#ffffff;font-weight:600;font-size:13px;padding:10px 16px;border-radius:6px;text-decoration:none;transition:all 0.2s;border:1px solid rgba(255,255,255,.2);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Book Appointment
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="user-badge">
                <div class="user-avatar portal-avatar">{{ strtoupper(substr(Auth::guard('patient')->user()->name, 0, 1)) }}</div>
                <div class="user-info">
                    <span class="user-name">{{ Auth::guard('patient')->user()->name }}</span>
                    <span class="user-role">MR# {{ Auth::guard('patient')->user()->mr_number }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('patient.logout') }}" class="logout-form">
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
        <header class="topbar portal-topbar">
            <div class="topbar-left">
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
                <span class="page-breadcrumb">@yield('breadcrumb', 'Patient Portal')</span>
            </div>
            <div class="topbar-right">
                @php
                    $unreadNotifCount = Auth::guard('patient')->user()->notifications()->whereNull('read_at')->count();
                @endphp
                <button class="icon-btn" title="Notifications" onclick="window.location='{{ route('patient.dashboard') }}'">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    @if($unreadNotifCount > 0)
                        <span class="badge">{{ $unreadNotifCount }}</span>
                    @endif
                </button>
                <div class="topbar-divider"></div>
                <div class="topbar-profile">
                    <div class="profile-avatar portal-profile-avatar">{{ strtoupper(substr(Auth::guard('patient')->user()->name, 0, 1)) }}</div>
                    <div class="profile-info">
                        <span class="profile-name">{{ Auth::guard('patient')->user()->name }}</span>
                        <span class="profile-role">Patient</span>
                    </div>
                </div>
            </div>
        </header>

        {{-- ===== MAIN CONTENT ===== --}}
        <main class="content">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success" style="margin-bottom:20px;padding:12px 20px;background:#d1fae5;color:#065f46;border-radius:8px;font-size:14px;display:flex;align-items:center;gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" style="margin-bottom:20px;padding:12px 20px;background:#fee2e2;color:#991b1b;border-radius:8px;font-size:14px;display:flex;align-items:center;gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Global: Auto-focus first input field on page load --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var content = document.querySelector('.content');
        if (!content) return;
        var firstField = content.querySelector(
            'input:not([type="hidden"]):not([type="submit"]):not([type="button"]):not([disabled]):not([readonly]),' +
            'select:not([disabled]),' +
            'textarea:not([disabled]):not([readonly])'
        );
        if (firstField && firstField.offsetParent !== null) {
            setTimeout(function() {
                firstField.focus();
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
