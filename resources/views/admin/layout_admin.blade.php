<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $konfigurasi = \App\Models\PengaturanProfil::first();
    @endphp

    <title>{{ $konfigurasi->nama_perusahaan ?? 'Template Aplikasi' }}</title>


    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $favicon = \App\Models\PengaturanMedia::where('jenis_data', 'fav icon')->where('stt_aktif', 1)->first();
        $faviconPath = $favicon && $favicon->nama_file ? asset('config_media/' . $favicon->nama_file) : asset('default/favicon.ico');
    @endphp

    <link rel="icon" href="{{ $faviconPath }}">
    <link rel="shortcut icon" href="{{ $faviconPath }}">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome-iconpicker/3.2.0/css/fontawesome-iconpicker.min.css" />
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet"
        href="{{ asset('templates/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <!-- Theme style: AdminLTE CDN fallback & local asset -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('templates/dist/css/adminlte.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@1.13.1/css/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="{{ asset('templates/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('templates/plugins/daterangepicker/daterangepicker.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('templates/plugins/summernote/summernote-bs4.min.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('templates/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('templates/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('templates/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('templates/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ asset('templates/plugins/toastr/toastr.min.css') }}">

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('templates/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('templates/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">

    @stack('css')

    <style>
        .modal-body {
            max-height: calc(100vh - 210px);
            overflow-y: auto;
        }

        /* ===== EXECUTIVE NAVY & GOLD SIDEBAR (MATERIAL CONTROL REFERENCE STYLE) ===== */
        .main-sidebar {
            background: #0f2036 !important;
            border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 4px 0 24px rgba(2, 6, 23, 0.38) !important;
            display: flex !important;
            flex-direction: column !important;
            height: 100vh !important;
            overflow: hidden !important;
            transition: all 0.28s ease-in-out;
        }

        .modern-brand-header {
            background: #0f2036 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            padding: 16px 16px !important;
            flex-shrink: 0;
            transition: all 0.28s ease;
        }

        .brand-row-link {
            display: flex !important;
            align-items: center !important;
            gap: 12px;
            text-decoration: none !important;
            width: 100%;
        }

        .brand-logo-box {
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.25);
        }

        .brand-img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .brand-fallback-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #0f2036;
            color: #e0a94d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .brand-text-stack {
            display: flex;
            flex-direction: column;
            min-width: 0;
            text-align: left;
        }

        .brand-app-title {
            font-size: 14.5px;
            font-weight: 800;
            letter-spacing: 0.03em;
            color: #ffffff;
            line-height: 1.15;
            text-transform: uppercase;
        }

        .brand-company-sub {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.09em;
            color: #d4a459;
            margin-top: 3px;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-portal-sub {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.06em;
            margin-top: 3px;
            text-transform: uppercase;
        }
        .brand-portal-sub.is-subsidi { color: #34d399; }
        .brand-portal-sub.is-komersil { color: #eab308; }

        /* Scrollable Sidebar Body */
        .sidebar.modern-sidebar-content,
        body.layout-fixed .main-sidebar .sidebar.modern-sidebar-content {
            flex: 1 1 0 !important;
            min-height: 0 !important;
            height: auto !important;
            max-height: none !important;
            overflow-y: auto !important;
            padding: 8px 10px 18px !important;
            position: relative;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.35);
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.55);
        }

        .sidebar .nav-sidebar {
            padding-bottom: 12px;
        }

        /* Section Group Labels (UTAMA, OPERASIONAL, KEUANGAN, dll) */
        .sidebar-section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.11em;
            text-transform: uppercase;
            color: #7c90a8;
            padding: 14px 12px 6px;
            margin-top: 2px;
            user-select: none;
        }

        .sidebar-section-label:first-child {
            padding-top: 6px;
        }

        /* Nav Links - Clean Minimalist Reference Style */
        .modern-nav-link {
            position: relative;
            border-radius: 11px !important;
            margin: 2px 2px !important;
            padding: 9px 12px !important;
            color: #d6e0ec !important;
            font-size: 13.5px;
            font-weight: 500;
            display: flex !important;
            align-items: center !important;
            transition: background-color 0.18s ease, color 0.18s ease !important;
            border: none !important;
        }

        .modern-nav-link:hover {
            background: rgba(255, 255, 255, 0.06) !important;
            color: #ffffff !important;
        }

        /* Active Item: Navy Pill + Warm Gold Left Accent + Gold Icon */
        .modern-nav-link.active-gradient {
            background: #233a56 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 2px 10px rgba(4, 10, 22, 0.25) !important;
        }

        .modern-nav-link.active-gradient::before {
            content: "";
            position: absolute;
            left: 0;
            top: 5px;
            bottom: 5px;
            width: 3.5px;
            border-radius: 4px;
            background: #e0a94d;
        }

        .modern-nav-link.active-parent {
            background: rgba(35, 58, 86, 0.72) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
        }

        .modern-nav-link.active-parent::before {
            content: "";
            position: absolute;
            left: 0;
            top: 6px;
            bottom: 6px;
            width: 3px;
            border-radius: 4px;
            background: #e0a94d;
        }

        .nav-icon-box {
            width: 22px;
            min-width: 22px;
            height: 22px;
            background: transparent !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 15px;
            color: #cbd5e1;
            transition: color 0.18s ease;
        }

        .modern-nav-link:hover .nav-icon-box {
            color: #ffffff;
        }

        .modern-nav-link.active-gradient .nav-icon-box,
        .modern-nav-link.active-parent .nav-icon-box {
            color: #e0a94d !important;
        }

        .menu-title-text {
            margin: 0 !important;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .angle-arrow {
            font-size: 11px;
            transition: transform 0.22s ease;
            opacity: 0.65;
        }

        /* Treeview Submenu */
        .modern-treeview {
            margin-left: 19px !important;
            padding-left: 10px !important;
            border-left: 1.5px solid rgba(255, 255, 255, 0.12) !important;
            margin-top: 2px;
            margin-bottom: 6px;
        }

        .modern-sublink {
            position: relative;
            border-radius: 9px !important;
            padding: 7px 11px !important;
            margin: 2px 0 !important;
            color: #9eb0c6 !important;
            font-size: 13px;
            font-weight: 500;
            display: flex !important;
            align-items: center !important;
            transition: background-color 0.18s ease, color 0.18s ease !important;
        }

        .modern-sublink:hover {
            background: rgba(255, 255, 255, 0.05) !important;
            color: #ffffff !important;
        }

        .modern-sublink.active-sublink {
            background: #233a56 !important;
            color: #f8fafc !important;
            font-weight: 600;
        }

        .modern-sublink.active-sublink::before {
            content: "";
            position: absolute;
            left: 0;
            top: 5px;
            bottom: 5px;
            width: 3px;
            border-radius: 3px;
            background: #e0a94d;
        }

        .sublink-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: rgba(203, 213, 225, 0.45);
            margin-right: 10px;
            flex-shrink: 0;
            transition: all 0.18s ease;
        }

        .modern-sublink:hover .sublink-dot {
            background: #e0a94d;
        }

        .sublink-dot-active {
            background: #e0a94d !important;
            transform: scale(1.25);
        }

        .sublink-title {
            margin: 0 !important;
        }

        /* Pinned User Footer Card (Like Bottom Reference) */
        .sidebar-user-footer {
            flex-shrink: 0;
            background: #0d1b2f;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .sidebar-user-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .user-initials-circle {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #0f2036;
            font-size: 13.5px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: 0.03em;
        }

        .sidebar-user-meta {
            min-width: 0;
        }

        .sidebar-user-name {
            font-size: 13px;
            font-weight: 700;
            color: #f8fafc;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user-role {
            font-size: 11.5px;
            color: #8ea1b8;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-sidebar-logout {
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e1 !important;
            background: transparent;
            text-decoration: none !important;
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .btn-sidebar-logout:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #e0a94d !important;
        }

        /* Sidebar Collapse (sidebar-mini) Behavior */
        body.sidebar-collapse .modern-brand-header {
            padding: 12px 6px !important;
        }

        body.sidebar-collapse .brand-row-link {
            justify-content: center !important;
        }

        body.sidebar-collapse .brand-text-stack,
        body.sidebar-collapse .sidebar-section-label,
        body.sidebar-collapse .sidebar-user-meta,
        body.sidebar-collapse .btn-sidebar-logout {
            display: none !important;
        }

        body.sidebar-collapse .brand-logo-box {
            width: 38px;
            height: 38px;
            min-width: 38px;
        }

        body.sidebar-collapse .sidebar-user-footer {
            justify-content: center;
            padding: 10px 6px;
        }

        body.sidebar-collapse .sidebar.modern-sidebar-content {
            padding: 8px 6px !important;
        }

        body.sidebar-collapse .modern-nav-link {
            justify-content: center !important;
            padding: 9px 6px !important;
        }

        body.sidebar-collapse .nav-icon-box {
            margin-right: 0 !important;
        }

        .sidebar-fixed-bottom,
        body.sidebar-collapse .sidebar-fixed-bottom {
            display: none !important;
        }

        .theme-switch {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            margin-right: 14px;
            user-select: none;
        }

        .theme-switch input {
            display: none;
        }

        .theme-switch-slider {
            position: relative;
            width: 48px;
            height: 24px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .35);
            cursor: pointer;
            transition: .2s ease;
        }

        .theme-switch-slider::before {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #fff;
            transition: .2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .25);
        }

        .theme-switch input:checked + .theme-switch-slider {
            background: rgba(17, 24, 39, .85);
        }

        .theme-switch input:checked + .theme-switch-slider::before {
            transform: translateX(24px);
        }

        body.dark-mode {
            background-color: #111827;
            color: #e5e7eb;
        }

        body.dark-mode .content-wrapper,
        body.dark-mode .main-footer,
        body.dark-mode .modal-content {
            background-color: #111827 !important;
            color: #e5e7eb;
        }

        body.dark-mode .card,
        body.dark-mode .card-body,
        body.dark-mode .card-footer,
        body.dark-mode .modal-body,
        body.dark-mode .modal-footer,
        body.dark-mode .dropdown-menu {
            background-color: #1f2937 !important;
            color: #e5e7eb;
            border-color: #374151;
        }

        body.dark-mode .table,
        body.dark-mode .table td,
        body.dark-mode .table th,
        body.dark-mode label,
        body.dark-mode .text-dark,
        body.dark-mode .dropdown-item {
            color: #e5e7eb !important;
        }

        body.dark-mode .form-control,
        body.dark-mode .custom-select,
        body.dark-mode .select2-container--bootstrap4 .select2-selection {
            background-color: #111827 !important;
            color: #f9fafb !important;
            border-color: #4b5563 !important;
        }

        body.dark-mode .form-control[readonly],
        body.dark-mode textarea[readonly] {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
        }

        body.dark-mode .input-group-text,
        body.dark-mode .page-link {
            background-color: #374151 !important;
            color: #e5e7eb !important;
            border-color: #4b5563 !important;
        }

        body.dark-mode .table-bordered,
        body.dark-mode .table-bordered td,
        body.dark-mode .table-bordered th {
            border-color: #374151 !important;
        }

        body.dark-mode .dropdown-item:hover {
            background-color: #374151;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <script>
        if (localStorage.getItem('adminDarkMode') === '1') {
            document.body.classList.add('dark-mode');
        }
    </script>


    <div class="wrapper">

        <!-- Preloader -->
        {{-- <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="{{ asset('templates/img/LOGO_ICON_BEASISWA.png') }}" alt="AdminLTELogo"
                height="60" width="60">
        </div> --}}


        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-light bg-indigo">
            <ul class="navbar-nav d-flex align-items-center" style="margin-left: 5px;">
                <li class="nav-item">
                    <a class="nav-link text-white" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
                <!-- Portal Indicator (Static Display, Hidden Switcher) -->
                <li class="nav-item ml-2">
                    @if(($current_app_type ?? session('app_type', 'subsidi')) === 'komersil')
                        <div class="portal-badge-indicator font-weight-bold px-3 py-1 shadow-sm d-flex align-items-center text-white" style="border-radius: 20px; background: linear-gradient(135deg, #0284c7, #0369a1); border: 1px solid rgba(255,255,255,0.4); font-size: 11.5px; letter-spacing: 0.5px; cursor: default;">
                            <i class="fas fa-city mr-2 text-warning"></i> PORTAL KOMERSIL
                        </div>
                    @else
                        <div class="portal-badge-indicator font-weight-bold px-3 py-1 shadow-sm d-flex align-items-center text-white" style="border-radius: 20px; background: linear-gradient(135deg, #10b981, #059669); border: 1px solid rgba(255,255,255,0.4); font-size: 11.5px; letter-spacing: 0.5px; cursor: default;">
                            <i class="fas fa-home mr-2 text-warning"></i> PORTAL SUBSIDI
                        </div>
                    @endif
                </li>
            </ul>

            <ul class="navbar-nav ml-auto mr-3 d-flex align-items-center">
                <li class="nav-item">
                    <label class="theme-switch mb-0" title="Dark mode">
                        <i class="fas fa-sun"></i>
                        <input type="checkbox" id="darkModeSwitch">
                        <span class="theme-switch-slider"></span>
                        <i class="fas fa-moon"></i>
                    </label>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#"
                        id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <i class="fas fa-user-circle fa-2x mr-2 text-white"></i>
                        <span class="text-white">{{ Auth::user()->username }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="#" onclick="logoutConfirm(event)">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>

        </nav>
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo Header (Reference Horizontal Layout) -->
            @php
                $logo = \App\Models\PengaturanMedia::where('jenis_data', 'Logo Aplikasi')->where('stt_aktif', 1)->first();
                $konfigurasi = \App\Models\PengaturanProfil::first();
                $activeAppType = $current_app_type ?? session('app_type', 'subsidi');
            @endphp

            <div class="brand-link modern-brand-header">
                <a href="{{ route('beranda.index') }}" class="brand-row-link">
                    <div class="brand-logo-box">
                        @if($logo && !empty($logo->nama_file))
                            <img src="{{ asset('config_media/' . $logo->nama_file) }}" alt="Logo" class="brand-img"
                                onerror="this.onerror=null; this.src='https://subsidi.rkgroupproperti.com/config_media/{{ $logo->nama_file }}';">
                        @else
                            <div class="brand-fallback-icon">
                                <i class="fas fa-building"></i>
                            </div>
                        @endif
                    </div>
                    <div class="brand-text-stack">
                        <span class="brand-app-title">
                            {{ $activeAppType === 'komersil' ? 'PORTAL KOMERSIL' : 'PORTAL SUBSIDI' }}
                        </span>
                        <span class="brand-company-sub">
                            {{ $konfigurasi->nama_perusahaan ?? 'RK GROUP PROPERTY' }}
                        </span>
                        <span class="brand-portal-sub {{ $activeAppType === 'komersil' ? 'is-komersil' : 'is-subsidi' }}">
                            <i class="fas fa-circle" style="font-size: 6px;"></i>
                            {{ $activeAppType === 'komersil' ? 'Mode Komersil Aktif' : 'Mode Subsidi Aktif' }}
                        </span>
                    </div>
                </a>
            </div>

            <!-- Sidebar -->
            <div class="sidebar modern-sidebar-content">
                <!-- Sidebar Menu -->
                <nav class="mt-1">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">

                        @php
                            use Illuminate\Support\Str;
                            use Illuminate\Support\Facades\Route as RouteFacade;
                            $menus = session('getmenus');
                            if (empty($menus) || (is_countable($menus) && count($menus) === 0)) {
                                if (\Illuminate\Support\Facades\Auth::check()) {
                                    $menus = \App\Models\Menu::where('id_parent', 0)
                                        ->where('stt_aktif', 1)
                                        ->with(['children' => function($q) {
                                            $q->where('stt_aktif', 1)->orderBy('urutan', 'asc');
                                        }])
                                        ->orderBy('urutan', 'asc')
                                        ->get();
                                    session(['getmenus' => $menus]);
                                } else {
                                    $menus = collect();
                                }
                            }
                            $currentRoute = request()->route();
                            $currentRouteName = $currentRoute ? (string) $currentRoute->getName() : '';
                            $currentPrefix = $currentRouteName !== '' ? Str::before($currentRouteName, '.') : '';
                            $lastSidebarSection = null;
                        @endphp

                        @foreach ($menus as $menu)
                            @php
                                // Sembunyikan menu Dashboard sesuai permintaan
                                if (strtolower(trim($menu->title ?? '')) === 'dashboard' || ($menu->route_name ?? '') === 'dashboard.index') {
                                    continue;
                                }

                                $children = ($menu->children ?? collect())->filter(fn ($child) => !empty($child->route_name) && RouteFacade::has($child->route_name));
                                $children = $children->map(function ($child) {
                                    if ($child->id == 95 || $child->route_name == 'proses-marketing.index') {
                                        $child->urutan = 2;
                                    } elseif ($child->id == 86 || $child->route_name == 'proses-admin.index') {
                                        $child->urutan = 3;
                                    }
                                    return $child;
                                })->sortBy('urutan')->values();
                                $hasMenuRoute = !empty($menu->route_name) && RouteFacade::has($menu->route_name);

                                if (! $hasMenuRoute && $children->isEmpty()) {
                                    continue;
                                }

                                $menuTitleLower = strtolower(trim($menu->title ?? ''));
                                if (in_array($menuTitleLower, ['beranda', 'siteplan'])) {
                                    $sectionName = 'UTAMA';
                                } elseif (in_array($menuTitleLower, ['transaksi', 'mutasi transaksi', 'customer', 'legal'])) {
                                    $sectionName = 'OPERASIONAL';
                                } elseif (str_contains($menuTitleLower, 'keuangan')) {
                                    $sectionName = 'KEUANGAN';
                                } else {
                                    $sectionName = 'PENGATURAN & DATA';
                                }

                                $isActiveParent = false;
                                foreach ($children as $child) {
                                    $childPrefix = !empty($child->route_name) ? Str::before($child->route_name, '.') : '';
                                    if (
                                        !empty($child->route_name) && (
                                            request()->routeIs($child->route_name . '*') ||
                                            ($currentPrefix !== '' && $currentPrefix === $childPrefix)
                                        )
                                    ) {
                                        $isActiveParent = true;
                                        break;
                                    }
                                }
                            @endphp

                            @if ($sectionName !== $lastSidebarSection)
                                <li class="nav-header sidebar-section-label">{{ $sectionName }}</li>
                                @php $lastSidebarSection = $sectionName; @endphp
                            @endif

                            @if ($children->isEmpty())
                                @php
                                    $menuPrefix = !empty($menu->route_name) ? Str::before($menu->route_name, '.') : '';
                                    $isActiveSingle =
                                        !empty($menu->route_name) && (
                                            request()->routeIs($menu->route_name . '*') ||
                                            ($currentPrefix !== '' && $currentPrefix === $menuPrefix)
                                        );
                                @endphp
                                <li class="nav-item">
                                    <a href="{{ $hasMenuRoute ? route($menu->route_name) : '#' }}"
                                        class="nav-link modern-nav-link {{ $isActiveSingle ? 'active-gradient' : '' }}">
                                        <div class="nav-icon-box">
                                            <i class="fas {{ $menu->icon ?? 'fa-circle' }}"></i>
                                        </div>
                                        <p class="menu-title-text">{{ $menu->title }}</p>
                                    </a>
                                </li>
                            @else
                                <li class="nav-item has-treeview {{ $isActiveParent ? 'menu-open' : '' }}">
                                    <a href="#" class="nav-link modern-nav-link {{ $isActiveParent ? 'active-parent' : '' }}">
                                        <div class="nav-icon-box">
                                            <i class="fas {{ $menu->icon ?? 'fa-folder' }}"></i>
                                        </div>
                                        <p class="menu-title-text">
                                            {{ $menu->title }}
                                            <i class="right fas fa-angle-left angle-arrow"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview modern-treeview">
                                        @foreach ($children as $child)
                                            @php
                                                $childPrefix = !empty($child->route_name) ? Str::before($child->route_name, '.') : '';
                                                $isActiveChild =
                                                    !empty($child->route_name) && (
                                                        request()->routeIs($child->route_name . '*') ||
                                                        ($currentPrefix !== '' && $currentPrefix === $childPrefix)
                                                    );
                                            @endphp
                                            <li class="nav-item">
                                                <a href="{{ RouteFacade::has($child->route_name) ? route($child->route_name) : '#' }}"
                                                    class="nav-link modern-sublink {{ $isActiveChild ? 'active-sublink' : '' }}">
                                                    <span class="sublink-dot {{ $isActiveChild ? 'sublink-dot-active' : '' }}"></span>
                                                    <p class="sublink-title">{{ ($child->id == 95 || $child->route_name == 'proses-marketing.index') ? 'Pemberkasan Marketing' : $child->title }}</p>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endif
                        @endforeach

                        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST"
                            style="display: none;">
                        </form>
                    </ul>
                </nav>
            </div>
            <!-- /.sidebar -->

            <!-- Pinned Bottom User Profile Card -->
            @if(Auth::check())
                @php
                    $fullUserName = trim((string) (Auth::user()->surname ?: Auth::user()->username));
                    $nameParts = preg_split('/\s+/', $fullUserName);
                    $initials = count($nameParts) >= 2
                        ? strtoupper(mb_substr($nameParts[0], 0, 1) . mb_substr($nameParts[1], 0, 1))
                        : strtoupper(mb_substr($fullUserName, 0, 2));
                @endphp
                <div class="sidebar-user-footer">
                    <div class="sidebar-user-left">
                        <div class="user-initials-circle" title="{{ $fullUserName }}">
                            {{ $initials }}
                        </div>
                        <div class="sidebar-user-meta">
                            <div class="sidebar-user-name">{{ $fullUserName }}</div>
                            <div class="sidebar-user-role">{{ Auth::user()->role->role ?? 'Administrator' }}</div>
                        </div>
                    </div>
                    <a href="#" onclick="logoutConfirm(event)" class="btn-sidebar-logout" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            @endif
        </aside>

        @yield('content')

        <!-- /.content-wrapper -->

        <footer class="main-footer">
            <strong>Copyright &copy; 2026 di Kelola Tim Marcom RK GROUP Property</strong>
        </footer>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        if (typeof jQuery === 'undefined') {
            document.write('<script src="{{ asset('templates/plugins/jquery/jquery.min.js') }}"><\/script>');
        }
    </script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset('templates/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        if (typeof ($.fn.modal) === 'undefined') {
            document.write('<script src="{{ asset('templates/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"><\/script>');
        }
    </script>
    <!-- Select2 -->
    <script src="{{ asset('templates/plugins/select2/js/select2.full.min.js') }}"></script>
    <!-- ChartJS -->
    <script src="{{ asset('templates/plugins/chart.js/Chart.min.js') }}"></script>
    <!-- Sparkline -->
    <script src="{{ asset('templates/plugins/sparklines/sparkline.js') }}"></script>
    <!-- JQVMap -->
    <script src="{{ asset('templates/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{ asset('templates/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
    <!-- daterangepicker -->
    <script src="{{ asset('templates/plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/daterangepicker/daterangepicker.js') }}"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset('templates/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <!-- Summernote -->
    <script src="{{ asset('templates/plugins/summernote/summernote-bs4.min.js') }}"></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset('templates/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
    <!-- DataTables  & Plugins -->
    <script src="{{ asset('templates/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('templates/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('templates/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <!-- Page specific script -->
    <!-- AdminLTE App -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script>
        if (typeof ($.fn.Layout) === 'undefined') {
            document.write('<script src="{{ asset('templates/dist/js/adminlte.js') }}"><\/script>');
        }
    </script>
    <!-- AdminLTE for demo purposes -->
    {{-- <script src="{{ asset('templates/dist/js/demo.js') }}"></script> --}}
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="{{ asset('templates/dist/js/pages/dashboard.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="{{ asset('templates/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- Toastr -->
    <script src="{{ asset('templates/plugins/toastr/toastr.min.js') }}"></script>
    <!-- bs-custom-file-input -->
    <script src="{{ asset('templates/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>

    <!-- Summernote -->
    <script src="{{ asset('templates/plugins/summernote/summernote-bs4.min.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/fontawesome-iconpicker/3.2.0/js/fontawesome-iconpicker.min.js">
    </script>

    <script>
        var audio = new Audio('{{ asset('audio/notification.ogg') }}');

        function applyDarkMode(enabled) {
            document.body.classList.toggle('dark-mode', enabled);
            $('#darkModeSwitch').prop('checked', enabled);
            localStorage.setItem('adminDarkMode', enabled ? '1' : '0');
        }

        applyDarkMode(localStorage.getItem('adminDarkMode') === '1');

        $(document).on('change', '#darkModeSwitch', function() {
            applyDarkMode(this.checked);
        });

        function formatNumber(value) {
            return value ? value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") : '';
        }

        function unformatNumber(value) {
            return value ? parseInt(value.replace(/\./g, '')) : 0;
        }

        $(document).on('input', '.format-number', function() {
            let input = $(this).val().replace(/[^\d]/g, '');
            let formatted = input.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            $(this).val(formatted);
        });

        function previewFile(inputId, previewId) {
            $('#' + inputId).on('change', function() {
                const file = this.files[0];
                const previewDiv = $('#' + previewId);

                if (!file) {
                    previewDiv.html('<span style="color:#6c757d;">Tidak ada berkas</span>');
                    return;
                }

                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewDiv.html(`
                    <img src="${e.target.result}" style="max-width:100%; max-height:100%;">
                `);
                    };
                    reader.readAsDataURL(file);
                    return;
                }

                if (file.type === 'application/pdf') {
                    const pdfUrl = URL.createObjectURL(file);

                    previewDiv.html(`
                <div class="d-flex justify-content-center align-items-center h-100">
                    <a href="${pdfUrl}" target="_blank">
                        Lihat Berkas
                    </a>
                </div>
            `);
                    return;
                }

                previewDiv.html('<span style="color:#6c757d;">Tidak ada berkas</span>');
            });
        }

        function setPreview(imageName, folder, previewId) {
            const preview = $('#' + previewId);

            if (imageName) {
                let imageUrl = '/' + folder + '/' + imageName;
                preview.html(`<img src="${imageUrl}" style="max-height: 100%; max-width: 100%; object-fit: contain;" onerror="this.onerror=null; this.parentElement.innerHTML='<span style=\\'color:#dc3545; font-size:12px;\\'><i class=\\'fas fa-exclamation-triangle mr-1\\'></i> File belum ada</span>';">`);
            } else {
                preview.html('<span style="color: #6c757d;">Tidak ada berkas</span>');
            }
        }

        $(document).on('click', '.btn-lampiran', function() {
            let file = $(this).data('file');
            let ext = file.split('.').pop().toLowerCase();

            if (ext === 'pdf') {
                $('#modalLampiran .modal-dialog')
                    .removeClass('modal-sm')
                    .addClass('modal-lg');

                $('#modalLampiran .modal-body').html(`
                    <div class="text-center">
                        <iframe src="${file}" class="w-100" style="height:80vh;"></iframe>
                    </div>
                `);
            } else {
                $('#modalLampiran .modal-dialog')
                    .removeClass('modal-lg')
                    .addClass('modal-dialog-centered modal-dialog-scrollable');

                $('#modalLampiran .modal-body').html(`
                    <div class="d-flex justify-content-center">
                        <img src="${file}" class="img-fluid" style="max-height:90vh; object-fit:contain;">
                    </div>
                `);
            }

            $('#modalLampiran').modal('show');
        });

        function logoutConfirm(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan keluar dari sistem.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<span class="swal-btn-text">Ya, Logout!</span>',
                cancelButtonText: 'Batal',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-primary mx-2',
                    cancelButton: 'btn btn-secondary'
                },
                preConfirm: () => {
                    return new Promise((resolve) => {

                        const confirmBtn = Swal.getConfirmButton();
                        const btnText = confirmBtn.querySelector('.swal-btn-text');

                        btnText.innerHTML =
                            `<span class="spinner-border spinner-border-sm mx-2" role="status"></span> Logging out...`;
                        confirmBtn.disabled = true;

                        fetch('{{ route('refresh.csrf') }}')
                            .then(response => response.json())
                            .then(data => {
                                let form = document.getElementById('logout-form');
                                let tokenField = form.querySelector('input[name="_token"]');

                                if (!tokenField) {
                                    tokenField = document.createElement('input');
                                    tokenField.type = 'hidden';
                                    tokenField.name = '_token';
                                    form.appendChild(tokenField);
                                }

                                tokenField.value = data.token;

                                resolve();

                                form.submit();
                            })
                            .catch(() => {
                                confirmBtn.disabled = false;
                                btnText.innerHTML = `Ya, Logout!`;

                                Swal.showValidationMessage(
                                    `Gagal menghubungi server. Coba lagi.`
                                );
                            });
                    });
                }
            });
        }

        $(document).ready(function() {
            const successMsg = sessionStorage.getItem('success');
            if (successMsg) {
                audioSuccess.play();
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: successMsg,
                    showConfirmButton: false,
                    timer: 2000
                })
                sessionStorage.removeItem('success');
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
