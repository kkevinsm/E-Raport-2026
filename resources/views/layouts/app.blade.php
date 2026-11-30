<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Raport Dashboard</title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                var theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) {}
        })();
    </script>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-square.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
    /* Merapikan elemen DataTables */
    .dataTables_wrapper .dataTables_filter {
        float: right;
        margin-bottom: 15px;
    }
    .dataTables_wrapper .dataTables_length {
        float: left;
        margin-bottom: 15px;
    }
    .dataTables_wrapper .dataTables_info {
        float: left;
        margin-top: 15px;
    }
    .dataTables_wrapper .dataTables_paginate {
        float: right;
        margin-top: 15px;
    }
    /* Memperbaiki garis tabel yang hilang di Bootstrap 5 */
    table.dataTable.no-footer {
        border-bottom: 1px solid #dee2e6 !important;
    }

    /* Membuat semua Card melengkung (curved) bergaya modern */
    .card {
        border-radius: 16px !important; 
        overflow: hidden; 
        border: none !important;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04) !important;
    }
    .card:has(.dropdown-menu.show) {
        overflow: visible !important;
        z-index: 20;
    }
    .card-header {
        border-bottom: 1px solid #f0f0f0; 
    }

    /* Ultra-subtle blue ambient glow behind all cards as page background */
    body {
        position: relative;
    }
    body::before {
        content: '';
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        background: radial-gradient(ellipse 72% 55% at 54% 50%, rgba(27, 104, 207, 0.11), transparent 70%);
    }
    .app-main-container {
        position: relative;
        z-index: 1;
    }

    /* Card-style Dropdowns (Global across E-Raport) */
    .dropdown-toggle-card {
        border-radius: 12px !important;
        padding: 0.5rem 1rem !important;
        font-weight: 500;
        border: 1px solid rgba(0, 0, 0, 0.16) !important;
        background-color: transparent;
        color: #212529;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .dropdown-toggle-card:hover,
    .dropdown-toggle-card:focus,
    .dropdown-toggle-card.show {
        background-color: rgba(0, 0, 0, 0.04) !important;
        border-color: rgba(0, 0, 0, 0.28) !important;
        color: #212529 !important;
    }
    .dropdown-menu {
        border-radius: 16px !important;
        padding: 8px !important;
        border: 1px solid rgba(0, 0, 0, 0.08) !important;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.14) !important;
        min-width: 190px;
        margin-top: 6px !important;
    }
    .dropdown-item {
        border-radius: 10px !important;
        padding: 9px 14px !important;
        font-weight: 500;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .dropdown-item:hover,
    .dropdown-item:focus {
        background-color: rgba(0, 0, 0, 0.06) !important;
    }
    .dropdown-item.active,
    .dropdown-item:active {
        background-color: rgba(27, 104, 207, 0.12) !important;
        color: #1b68cf !important;
    }

    /* Modern Refined Button Palette (Global) */
    .btn:not(.btn-link):not(.btn-close):not(.dropdown-toggle-card) {
        border-radius: 9px;
        font-weight: 500;
        transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, transform 0.12s ease;
    }
    .btn-sm:not(.btn-link) {
        border-radius: 7px !important;
        padding: 0.3rem 0.65rem;
        font-size: 0.81rem;
    }
    .btn-primary {
        background-color: #1b68cf !important;
        border-color: #1b68cf !important;
        color: #ffffff !important;
    }
    .btn-primary:hover, .btn-primary:focus {
        background-color: #1557b0 !important;
        border-color: #1557b0 !important;
    }
    .btn-info {
        background-color: rgba(14, 165, 233, 0.13) !important;
        border-color: rgba(14, 165, 233, 0.26) !important;
        color: #0369a1 !important;
    }
    .btn-info:hover, .btn-info:focus {
        background-color: rgba(14, 165, 233, 0.23) !important;
        border-color: rgba(14, 165, 233, 0.38) !important;
        color: #075985 !important;
    }
    .btn-warning {
        background-color: rgba(245, 158, 11, 0.15) !important;
        border-color: rgba(245, 158, 11, 0.3) !important;
        color: #b45309 !important;
    }
    .btn-warning:hover, .btn-warning:focus {
        background-color: rgba(245, 158, 11, 0.25) !important;
        border-color: rgba(245, 158, 11, 0.42) !important;
        color: #92400e !important;
    }
    .btn-danger {
        background-color: rgba(239, 68, 68, 0.13) !important;
        border-color: rgba(239, 68, 68, 0.26) !important;
        color: #b91c1c !important;
    }
    .btn-danger:hover, .btn-danger:focus {
        background-color: rgba(239, 68, 68, 0.23) !important;
        border-color: rgba(239, 68, 68, 0.38) !important;
        color: #991b1b !important;
    }
    .btn-success {
        background-color: rgba(16, 185, 129, 0.14) !important;
        border-color: rgba(16, 185, 129, 0.28) !important;
        color: #047857 !important;
    }
    .btn-success:hover, .btn-success:focus {
        background-color: rgba(16, 185, 129, 0.24) !important;
        border-color: rgba(16, 185, 129, 0.4) !important;
        color: #065f46 !important;
    }

    /* Sidebar Modern Styles (myITS style) */
    .sidebar-menu {
        padding: 0;
        margin: 0;
    }
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 16px;
        color: #495057;
        font-weight: 500;
        font-size: 0.95rem;
        text-decoration: none;
        border-radius: 10px;
        margin-bottom: 6px;
        transition: all 0.2s ease-in-out;
    }
    .sidebar-link i {
        font-size: 1.15rem;
        color: #6c757d;
        transition: all 0.2s ease-in-out;
    }
    .sidebar-link:hover {
        background-color: rgba(0, 0, 0, 0.04);
        color: #212529;
    }
    .sidebar-link:hover i {
        color: #212529;
    }
    .sidebar-link.active {
        background-color: rgba(27, 104, 207, 0.12) !important;
        color: #1b68cf !important;
        font-weight: 600;
    }
    .sidebar-link.active i {
        color: #1b68cf !important;
    }

    /* Navbar glass surface */
    .app-navbar {
        background-color: rgba(255, 255, 255, 0.78);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        position: relative;
        z-index: 1050;
    }

    .theme-toggle-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(0, 0, 0, 0.1);
        background-color: rgba(0, 0, 0, 0.04);
        color: #212529;
        transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }
    .theme-toggle-btn:hover {
        background-color: rgba(0, 0, 0, 0.08);
    }

    /* Dark Mode Overrides (Bootstrap 5.3 data-bs-theme="dark") */
    [data-bs-theme="dark"] {
        color-scheme: dark;
    }
    [data-bs-theme="dark"] body,
    [data-bs-theme="dark"] body.bg-light {
        background-color: #0f131a !important;
        color: #e6edf3;
    }
    [data-bs-theme="dark"] body::before {
        background: radial-gradient(ellipse 72% 55% at 54% 50%, rgba(37, 99, 235, 0.17), transparent 70%);
    }
    [data-bs-theme="dark"] .app-navbar {
        background-color: rgba(22, 27, 34, 0.85) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    [data-bs-theme="dark"] .theme-toggle-btn {
        border-color: rgba(255, 255, 255, 0.14);
        background-color: rgba(255, 255, 255, 0.06);
        color: #f0f6fc;
    }
    [data-bs-theme="dark"] .theme-toggle-btn:hover {
        background-color: rgba(255, 255, 255, 0.12);
    }
    [data-bs-theme="dark"] .card,
    [data-bs-theme="dark"] .modal-content,
    [data-bs-theme="dark"] .dropdown-menu,
    [data-bs-theme="dark"] .offcanvas {
        background-color: #161b22 !important;
        color: #e6edf3;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
    }
    [data-bs-theme="dark"] .card {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28) !important;
    }
    [data-bs-theme="dark"] .card-header,
    [data-bs-theme="dark"] .bg-white {
        background-color: #1c222b !important;
        color: #e6edf3 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }
    [data-bs-theme="dark"] .bg-light,
    [data-bs-theme="dark"] [style*="background: #f8f9fa"],
    [data-bs-theme="dark"] [style*="background-color: #f8f9fa"] {
        background-color: #1f2630 !important;
        color: #e6edf3 !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }
    [data-bs-theme="dark"] .text-dark:not(.badge) {
        color: #f0f6fc !important;
    }
    [data-bs-theme="dark"] [style*="color: #0b2545"] {
        color: #f0f6fc !important;
    }
    [data-bs-theme="dark"] [style*="color: #1b68cf"]:not(.btn),
    [data-bs-theme="dark"] .text-primary {
        color: #79c0ff !important;
    }
    [data-bs-theme="dark"] .text-secondary,
    [data-bs-theme="dark"] .text-muted {
        color: #adbac7 !important;
    }
    [data-bs-theme="dark"] .sidebar-link {
        color: #b1bac4;
    }
    [data-bs-theme="dark"] .sidebar-link i {
        color: #8b949e;
    }
    [data-bs-theme="dark"] .sidebar-link:hover {
        background-color: rgba(255, 255, 255, 0.06);
        color: #f0f6fc;
    }
    [data-bs-theme="dark"] .sidebar-link:hover i {
        color: #f0f6fc;
    }
    [data-bs-theme="dark"] .sidebar-link.active {
        background-color: rgba(56, 139, 253, 0.18) !important;
        color: #79c0ff !important;
    }
    [data-bs-theme="dark"] .sidebar-link.active i {
        color: #79c0ff !important;
    }
    [data-bs-theme="dark"] .table {
        --bs-table-bg: transparent;
        --bs-table-color: #e6edf3;
        --bs-table-border-color: rgba(255, 255, 255, 0.08);
        --bs-table-striped-bg: rgba(255, 255, 255, 0.03);
        --bs-table-hover-bg: rgba(255, 255, 255, 0.05);
    }
    [data-bs-theme="dark"] table.dataTable.no-footer {
        border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
    }
    [data-bs-theme="dark"] .table-light,
    [data-bs-theme="dark"] thead.table-light th {
        background-color: #1f2630 !important;
        color: #e6edf3 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }
    [data-bs-theme="dark"] .form-control,
    [data-bs-theme="dark"] .form-select {
        background-color: #0d1117 !important;
        color: #e6edf3 !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
    }
    [data-bs-theme="dark"] .form-control::placeholder {
        color: #6e7681;
    }
    [data-bs-theme="dark"] .dropdown-toggle-card {
        border-color: rgba(255, 255, 255, 0.2) !important;
        color: #f0f6fc !important;
        background-color: transparent !important;
    }
    [data-bs-theme="dark"] .dropdown-toggle-card:hover,
    [data-bs-theme="dark"] .dropdown-toggle-card:focus,
    [data-bs-theme="dark"] .dropdown-toggle-card.show {
        background-color: rgba(255, 255, 255, 0.06) !important;
        border-color: rgba(255, 255, 255, 0.35) !important;
        color: #f0f6fc !important;
    }
    [data-bs-theme="dark"] .dropdown-menu {
        background-color: #1c2128 !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.45) !important;
    }
    [data-bs-theme="dark"] .dropdown-item {
        color: #e6edf3 !important;
    }
    [data-bs-theme="dark"] .dropdown-item:hover,
    [data-bs-theme="dark"] .dropdown-item:focus {
        background-color: rgba(255, 255, 255, 0.09) !important;
        color: #ffffff !important;
    }
    [data-bs-theme="dark"] .dropdown-item.active,
    [data-bs-theme="dark"] .dropdown-item:active {
        background-color: rgba(56, 139, 253, 0.2) !important;
        color: #79c0ff !important;
    }
    [data-bs-theme="dark"] .dataTables_wrapper .dataTables_info,
    [data-bs-theme="dark"] .dataTables_wrapper .dataTables_length,
    [data-bs-theme="dark"] .dataTables_wrapper .dataTables_filter {
        color: #adbac7;
    }
    [data-bs-theme="dark"] .page-link {
        background-color: #1c222b;
        border-color: rgba(255, 255, 255, 0.12);
        color: #e6edf3;
    }
    [data-bs-theme="dark"] .page-item.active .page-link {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }
    [data-bs-theme="dark"] .btn-primary {
        background-color: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
    }
    [data-bs-theme="dark"] .btn-primary:hover,
    [data-bs-theme="dark"] .btn-primary:focus {
        background-color: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
    }
    [data-bs-theme="dark"] .btn-secondary {
        background-color: #262f3d !important;
        border-color: rgba(255, 255, 255, 0.14) !important;
        color: #e2e8f0 !important;
    }
    [data-bs-theme="dark"] .btn-secondary:hover,
    [data-bs-theme="dark"] .btn-secondary:focus {
        background-color: #323d4f !important;
        color: #ffffff !important;
    }
    [data-bs-theme="dark"] .btn-info {
        background-color: rgba(56, 189, 248, 0.14) !important;
        border-color: rgba(56, 189, 248, 0.28) !important;
        color: #7dd3fc !important;
    }
    [data-bs-theme="dark"] .btn-info:hover,
    [data-bs-theme="dark"] .btn-info:focus {
        background-color: rgba(56, 189, 248, 0.24) !important;
        border-color: rgba(56, 189, 248, 0.4) !important;
        color: #bae6fd !important;
    }
    [data-bs-theme="dark"] .btn-warning {
        background-color: rgba(251, 191, 36, 0.14) !important;
        border-color: rgba(251, 191, 36, 0.28) !important;
        color: #fcd34d !important;
    }
    [data-bs-theme="dark"] .btn-warning:hover,
    [data-bs-theme="dark"] .btn-warning:focus {
        background-color: rgba(251, 191, 36, 0.24) !important;
        border-color: rgba(251, 191, 36, 0.4) !important;
        color: #fde68a !important;
    }
    [data-bs-theme="dark"] .btn-danger {
        background-color: rgba(248, 113, 113, 0.14) !important;
        border-color: rgba(248, 113, 113, 0.28) !important;
        color: #fca5a5 !important;
    }
    [data-bs-theme="dark"] .btn-danger:hover,
    [data-bs-theme="dark"] .btn-danger:focus {
        background-color: rgba(248, 113, 113, 0.24) !important;
        border-color: rgba(248, 113, 113, 0.4) !important;
        color: #fecaca !important;
    }
    [data-bs-theme="dark"] .btn-success {
        background-color: rgba(52, 211, 153, 0.14) !important;
        border-color: rgba(52, 211, 153, 0.28) !important;
        color: #6ee7b7 !important;
    }
    [data-bs-theme="dark"] .btn-success:hover,
    [data-bs-theme="dark"] .btn-success:focus {
        background-color: rgba(52, 211, 153, 0.24) !important;
        border-color: rgba(52, 211, 153, 0.4) !important;
        color: #a7f3d0 !important;
    }
    [data-bs-theme="dark"] .nav-tabs {
        border-bottom-color: rgba(255, 255, 255, 0.1);
    }
    [data-bs-theme="dark"] .nav-tabs .nav-link {
        color: #9ba6b2;
    }
    [data-bs-theme="dark"] .nav-tabs .nav-link:hover {
        border-color: rgba(255, 255, 255, 0.08);
        color: #f0f6fc;
    }
    [data-bs-theme="dark"] .nav-tabs .nav-link.active {
        background-color: #1c222b;
        border-color: rgba(255, 255, 255, 0.12) rgba(255, 255, 255, 0.12) #161b22;
        color: #79c0ff;
        font-weight: 600;
    }
    [data-bs-theme="dark"] .border,
    [data-bs-theme="dark"] .border-bottom,
    [data-bs-theme="dark"] .border-top {
        border-color: rgba(255, 255, 255, 0.1) !important;
    }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg app-navbar">
    <div class="container-fluid">
        @if(Auth::user()->role !== 'guru')
            <button class="btn btn-link text-dark d-lg-none me-2 p-0 border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
                <i class="mdi mdi-menu fs-2" style="line-height: 1;"></i>
            </button>
        @endif
        <a class="navbar-brand ms-1 ms-lg-4" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo E-Raport" height="42" class="d-inline-block align-text-top">
        </a>
        <div class="dropdown ms-auto me-2 me-lg-4">
            <button class="btn btn-link text-decoration-none d-flex align-items-center text-dark fw-semibold p-0 border-0" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="me-2 d-none d-sm-inline">{{ __('Halo') }}, {{ Auth::user()->name }}</span>
                <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 1.1rem; background-color: #1b68cf !important;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-3" aria-labelledby="profileDropdown" style="width: 260px; border-radius: 12px; margin-top: 10px;">
                <li class="d-flex align-items-center mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 44px; height: 44px; font-size: 1.25rem; color: #1b68cf !important; background-color: rgba(27, 104, 207, 0.12) !important;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <h6 class="mb-0 fw-bold text-dark text-truncate">{{ Auth::user()->name }}</h6>
                        <small class="text-muted text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                            {{ Auth::user()->role }} - {{ Auth::user()->username }}
                        </small>
                    </div>
                </li>
                <li><hr class="dropdown-divider my-2"></li>
                <li>
                    <button class="dropdown-item d-flex align-items-center text-dark py-2 gap-2 mb-1" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#accountSettingsModal">
                        <i class="mdi mdi-cog-outline fs-5 text-secondary"></i>
                        <span class="fw-medium">{{ __('Account Settings') }}</span>
                    </button>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center text-danger py-2 gap-2" style="border-radius: 6px;">
                            <i class="mdi mdi-logout fs-5"></i>
                            <span class="fw-medium">{{ __('Sign Out') }}</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid mt-4 app-main-container">
    <div class="row">
        
        @if(Auth::user()->role !== 'guru')
            <div class="col-lg-2 d-none d-lg-block">
                <div class="sidebar-menu">
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="mdi mdi-home"></i>
                            <span>{{ __('Dashboard') }}</span>
                        </a>
                        <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                            <i class="mdi mdi-account-tie"></i>
                            <span>{{ __('Users (Guru)') }}</span>
                        </a>
                        <a href="{{ route('admin.students') }}" class="sidebar-link {{ request()->routeIs('admin.students*') ? 'active' : '' }}">
                            <i class="mdi mdi-school"></i>
                            <span>{{ __('Students') }}</span>
                        </a>
                        <a href="{{ route('admin.courses') }}" class="sidebar-link {{ request()->routeIs('admin.courses') ? 'active' : '' }}">
                            <i class="mdi mdi-book-open-variant"></i>
                            <span>{{ __('Courses') }}</span>
                        </a>
                        
                    @elseif(Auth::user()->role === 'student')
                        <a href="{{ route('student.dashboard') }}" class="sidebar-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                            <i class="mdi mdi-home"></i>
                            <span>{{ __('Dashboard Nilai') }}</span>
                        </a>
                        <a href="{{ route('student.profile') }}" class="sidebar-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                            <i class="mdi mdi-account"></i>
                            <span>{{ __('Profil Saya') }}</span>
                        </a>
                    @endif
                    <a href="{{ route('web.settings') }}" class="sidebar-link {{ request()->routeIs('web.settings') ? 'active' : '' }}">
                        <i class="mdi mdi-cog"></i>
                        <span>{{ __('Web Settings') }}</span>
                    </a>
                </div>
            </div>
        @endif

        <div class="{{ Auth::user()->role === 'guru' ? 'col-12' : 'col-lg-10 col-12' }}">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->has('name') || $errors->has('password'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </div>
        
</div>
</div>

@if(Auth::user()->role !== 'guru')
<!-- Sidebar Offcanvas for Mobile -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel" style="width: 280px;">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="sidebarOffcanvasLabel">
            <img src="{{ asset('images/logo.png') }}" alt="Logo E-Raport" height="32">
        </h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="sidebar-menu">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="mdi mdi-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <i class="mdi mdi-account-tie"></i>
                    <span>Users (Guru)</span>
                </a>
                <a href="{{ route('admin.students') }}" class="sidebar-link {{ request()->routeIs('admin.students*') ? 'active' : '' }}">
                    <i class="mdi mdi-school"></i>
                    <span>Students</span>
                </a>
                <a href="{{ route('admin.courses') }}" class="sidebar-link {{ request()->routeIs('admin.courses') ? 'active' : '' }}">
                    <i class="mdi mdi-book-open-variant"></i>
                    <span>Courses</span>
                </a>
                
            @elseif(Auth::user()->role === 'student')
                <a href="{{ route('student.dashboard') }}" class="sidebar-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <i class="mdi mdi-home"></i>
                    <span>Dashboard Nilai</span>
                </a>
                <a href="{{ route('student.profile') }}" class="sidebar-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                    <i class="mdi mdi-account"></i>
                    <span>Profil Saya</span>
                </a>
            @endif
            <a href="{{ route('web.settings') }}" class="sidebar-link {{ request()->routeIs('web.settings') ? 'active' : '' }}">
                <i class="mdi mdi-cog"></i>
                <span>Web Settings</span>
            </a>
        </div>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Modal Account Settings (Global) -->
<div class="modal fade" id="accountSettingsModal" tabindex="-1" aria-labelledby="accountSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="accountSettingsModalLabel">Pengaturan Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Nama Lengkap (Nickname)</label>
                        <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required placeholder="Nama Lengkap Baru">
                    </div>
                    
                    <hr class="my-4 text-muted">
                    <h6 class="fw-bold text-dark mb-3">Ubah Password</h6>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah" minlength="6">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold text-secondary">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                    <small class="text-muted d-block mt-2">
                        <i class="mdi mdi-information me-1 text-primary"></i> Lupa password? Hubungi Admin Utama jika Anda bukan pengelola server utama.
                    </small>

                    <hr class="my-4 text-muted">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="fw-bold text-dark mb-0">{{ __('Keamanan Akun (2FA)') }}</h6>
                        <span class="badge rounded-pill bg-success-subtle text-success fw-semibold px-2 py-1" style="font-size: 0.72rem;">
                            {{ __('Aktif') }} (Dummy)
                        </span>
                    </div>
                    <div class="p-3 rounded-3 bg-light">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-grid" style="grid-template-columns: repeat(2, 8px); gap: 2px;" aria-hidden="true">
                                    <span style="width: 8px; height: 8px; border-radius: 1.5px; background: #f25022;"></span>
                                    <span style="width: 8px; height: 8px; border-radius: 1.5px; background: #7fba00;"></span>
                                    <span style="width: 8px; height: 8px; border-radius: 1.5px; background: #00a4ef;"></span>
                                    <span style="width: 8px; height: 8px; border-radius: 1.5px; background: #ffb900;"></span>
                                </span>
                                <div>
                                    <div class="fw-semibold text-dark" style="font-size: 0.88rem;">Microsoft Authenticator</div>
                                    <small class="text-muted" style="font-size: 0.75rem;">{{ __('Multi-factor authentication saat login') }}</small>
                                </div>
                            </div>
                            <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1" style="font-size: 0.72rem;">
                                OTP: 123456
                            </span>
                        </div>
                        <div class="mt-2 pt-2 border-top d-flex flex-wrap justify-content-between align-items-center gap-1" style="font-size: 0.74rem;">
                            <span class="text-muted">Secret (Dummy): <code>ERAP-2026-DEMO-AUTH</code></span>
                            <span class="text-muted">Akun: <strong>{{ Auth::user()->username }}</strong></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 d-flex gap-2">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" class="btn btn-primary px-4" style="background-color: #1b68cf; border-color: #1b68cf; border-radius: 8px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Upgrade native <select class="form-select"> (outside DataTables length) into card-style dropdowns
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('select.form-select').forEach(function (selectEl) {
            if (selectEl.closest('.dataTables_length') || selectEl.classList.contains('no-custom-select') || selectEl.multiple) {
                return;
            }

            var wrapper = document.createElement('div');
            wrapper.className = 'dropdown w-100';

            var toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.className = 'btn dropdown-toggle dropdown-toggle-card w-100 text-start';
            toggleBtn.setAttribute('data-bs-toggle', 'dropdown');
            toggleBtn.setAttribute('aria-expanded', 'false');

            var labelSpan = document.createElement('span');
            labelSpan.className = 'text-truncate';
            var selectedOpt = selectEl.options[selectEl.selectedIndex];
            labelSpan.textContent = selectedOpt ? selectedOpt.textContent : '';
            toggleBtn.appendChild(labelSpan);

            var menu = document.createElement('ul');
            menu.className = 'dropdown-menu w-100';
            menu.style.maxHeight = '260px';
            menu.style.overflowY = 'auto';

            Array.from(selectEl.options).forEach(function (opt) {
                var li = document.createElement('li');
                var item = document.createElement('button');
                item.type = 'button';
                item.className = 'dropdown-item text-truncate' + (opt.selected ? ' active' : '');
                item.textContent = opt.textContent;
                if (opt.disabled) {
                    item.disabled = true;
                }
                item.addEventListener('click', function () {
                    selectEl.value = opt.value;
                    labelSpan.textContent = opt.textContent;
                    menu.querySelectorAll('.dropdown-item').forEach(function (el) {
                        el.classList.remove('active');
                    });
                    item.classList.add('active');
                    selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                });
                li.appendChild(item);
                menu.appendChild(li);
            });

            selectEl.classList.add('d-none');
            selectEl.parentNode.insertBefore(wrapper, selectEl);
            wrapper.appendChild(toggleBtn);
            wrapper.appendChild(menu);
            wrapper.appendChild(selectEl);
        });
    });
</script>

@stack('scripts')

</body>
</html>