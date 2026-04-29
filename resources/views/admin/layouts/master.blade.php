<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'لوحة التحكم') &mdash; {{ $settings->site_name ?? 'المتجر' }}</title>

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap/css/bootstrap.min.css') }}">

    <!-- Font Awesome 5 - LOCAL (no internet needed) -->
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/fontawesome/css/all.min.css') }}">


    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/jqvmap/dist/jqvmap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/summernote/summernote-bs4.css') }}">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/bootstrap-iconpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap-daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/select2/dist/css/select2.min.css') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/rtl.css') }}">

    <!-- Admin Custom Enhancements -->
    <style>
        /* ====== Arabic Font - ONLY for text, NEVER for icons ====== */
        body, p, h1, h2, h3, h4, h5, h6, span, a, div,
        .nav-link, .card-header, .btn, label,
        .form-control, .table td, .table th,
        .breadcrumb-item, .section-header h1,
        .menu-header, .dropdown-item {
            font-family: 'Tajawal', sans-serif;
        }
        /* CRITICAL: never override FA icon elements */
        .fa, .fas, .far, .fab, .fal,
        .fa-solid, .fa-regular, .fa-brands,
        [class^="fa-"], [class*=" fa-"] {
            font-family: 'Font Awesome 5 Free' !important;
        }

        /* ========= Sidebar ========= */
        .main-sidebar {
            background: linear-gradient(180deg, #1a1f36 0%, #16213e 50%, #0f3460 100%) !important;
            box-shadow: 4px 0 20px rgba(0,0,0,0.3);
        }

        .sidebar-brand a {
            font-family: 'Tajawal', sans-serif !important;
            font-size: 22px !important;
            font-weight: 800 !important;
            color: #fff !important;
            letter-spacing: 1px;
        }

        /* Sidebar menu items - BIGGER FONT */
        .sidebar-menu > li > a {
            font-size: 15px !important;
            font-weight: 600 !important;
            padding: 13px 20px !important;
            color: #c8d6e5 !important;
            transition: all 0.25s ease;
            border-radius: 8px;
            margin: 2px 8px;
        }

        .sidebar-menu > li > a:hover,
        .sidebar-menu > li.active > a {
            background: rgba(255,255,255,0.1) !important;
            color: #ffffff !important;
            padding-right: 26px !important;
        }

        .sidebar-menu > li > a i {
            font-size: 16px !important;
            width: 24px;
            margin-left: 10px;
            color: #74b9ff;
        }

        .sidebar-menu > li > a span {
            font-size: 14.5px !important;
            font-weight: 600;
        }

        .menu-header {
            font-size: 11px !important;
            font-weight: 700 !important;
            letter-spacing: 1.5px;
            color: #74b9ff !important;
            text-transform: uppercase;
            padding: 18px 20px 6px !important;
        }

        /* Dropdown sub-items */
        .sidebar-menu .dropdown-menu li a {
            font-size: 13.5px !important;
            font-weight: 500 !important;
            color: #a8b8cc !important;
            padding: 9px 20px 9px 16px !important;
        }

        .sidebar-menu .dropdown-menu li a:hover {
            color: #ffffff !important;
            background: rgba(255,255,255,0.08) !important;
        }

        .sidebar-menu .dropdown-menu li a i {
            font-size: 13px !important;
            color: #74b9ff;
            margin-left: 8px;
        }

        /* ========= Navbar ========= */
        .navbar-bg {
            background: linear-gradient(90deg, #1a1f36, #0f3460) !important;
            height: 65px;
        }

        .navbar {
            background: linear-gradient(90deg, #1a1f36, #0f3460) !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.2);
        }

        .navbar .nav-link,
        .navbar-nav .nav-link,
        .navbar .form-inline .nav-link {
            color: #c8d6e5 !important;
            font-size: 14px !important;
            font-weight: 600 !important;
        }

        /* ========= Cards ========= */
        .card {
            border: none !important;
            border-radius: 14px !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.13) !important;
        }

        .card-header {
            border-radius: 14px 14px 0 0 !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            background: linear-gradient(90deg, #1a1f36, #0f3460) !important;
            color: #fff !important;
            border-bottom: none !important;
            padding: 16px 20px !important;
        }

        .card-body {
            padding: 20px !important;
        }

        /* ========= Stat Cards ========= */
        .card.card-statistic-1,
        .card.card-statistic-2 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: #fff !important;
            border-radius: 14px !important;
        }

        .card-statistic-1 .card-icon, .card-statistic-2 .card-icon {
            opacity: 0.4;
        }

        /* ========= Buttons ========= */
        .btn {
            font-family: 'Tajawal', sans-serif !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            padding: 8px 20px !important;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            border: none !important;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5) !important;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24) !important;
            border: none !important;
        }

        .btn-success {
            background: linear-gradient(135deg, #00b894, #00cec9) !important;
            border: none !important;
        }

        .btn-warning {
            background: linear-gradient(135deg, #fdcb6e, #e17055) !important;
            border: none !important;
            color: #fff !important;
        }

        /* ========= Tables ========= */
        .table {
            font-size: 14px !important;
            font-family: 'Tajawal', sans-serif !important;
        }

        .table thead th {
            background: linear-gradient(90deg, #1a1f36, #0f3460) !important;
            color: #fff !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            border: none !important;
            padding: 14px 16px !important;
        }

        .table tbody tr:hover {
            background: #f0f4ff !important;
        }

        .table tbody td {
            vertical-align: middle !important;
            padding: 12px 16px !important;
            border-color: #f0f0f0 !important;
        }

        /* ========= Images in Tables ========= */
        .table img {
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #e9ecef;
        }

        /* Fix broken images with placeholder */
        img[src=""], img:not([src]) {
            visibility: hidden;
        }

        /* ========= Form Controls ========= */
        .form-control, .form-select {
            font-family: 'Tajawal', sans-serif !important;
            font-size: 14px !important;
            border-radius: 8px !important;
            border: 1.5px solid #e0e6f0 !important;
            padding: 10px 14px !important;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea !important;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15) !important;
        }

        label {
            font-size: 14px !important;
            font-weight: 600 !important;
            color: #495057;
            margin-bottom: 6px;
        }

        /* ========= Section Title ========= */
        .section-header h1 {
            font-size: 22px !important;
            font-weight: 800 !important;
            color: #1a1f36;
        }

        /* ========= Breadcrumb ========= */
        .breadcrumb-item, .breadcrumb-item a {
            font-size: 13.5px !important;
            font-weight: 500 !important;
        }

        /* ========= Badges ========= */
        .badge {
            font-size: 12px !important;
            font-weight: 600 !important;
            padding: 5px 10px !important;
            border-radius: 6px !important;
        }

        /* ========= Main Content ========= */
        .main-content {
            background: #f4f6fc !important;
        }

        /* ========= Page Header ========= */
        .section-header {
            margin-bottom: 25px;
        }

        /* ========= Alerts ========= */
        .alert {
            border-radius: 10px !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            border: none !important;
        }
    </style>

    @stack('styles')
    @vite(['resources/js/app.js'])
</head>

<body dir="rtl">
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <!-- Navbar Content -->
            @include('admin.layouts.navbar')
            <!-- Navbar Content End-->

            <!-- sidebar Content -->
            @include('admin.layouts.sidebar')
            <!-- sidebar Content -->

            <!-- Main Content -->
            <div class="main-content">
                @yield('content')
            </div>

        </div>
    </div>

    @include('admin.layouts.scripts')

</body>

</html>
