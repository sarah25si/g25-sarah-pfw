<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Donat - SaDaBi Donuts Admin</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets-admin/images/favicon.ico') }}">

    <!-- Local Third-Party Libraries -->
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.css') }}">

    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets-admin/css/main.css') }}">

<style>
    :root {
    --pink: #ff85a2;
    --pink-active: #f43f5e;
    --pink-light: #fff1f4;
    --green: #065f46;
    --text-main: #1f2937;
    --text-muted: #64748b;
    --border-color: #e2e8f0;
    --page-background: #f7f8fc;
    }

    /* DASAR HALAMAN */
    body {
    margin: 0;
    background: var(--page-background);
    color: var(--text-main);
    font-family: "Inter", "Segoe UI", Arial, sans-serif;
    font-size: 14px;
    line-height: 1.6;
    }

    *,
    *::before,
    *::after {
    box-sizing: border-box;
    }

    /* SIDEBAR PINK */
    #sidebar,
    .sidebar-wrapper {
    position: fixed !important;
    top: 0;
    left: 0;
    bottom: 0;
    z-index: 1030;
    display: flex !important;
    flex-direction: column !important;
    width: 260px !important;
    min-width: 260px !important;
    height: 100vh !important;
    min-height: 100vh;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    background: linear-gradient(
    180deg,
    #ff85a2 0%,
    #ff7899 100%
    ) !important;
    box-shadow: 4px 0 18px rgba(244, 63, 94, 0.07);
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,.4) transparent;
    }

    /* LOGO */
    .sidebar-brand {
    display: flex !important;
    align-items: center;
    gap: 10px;
    min-height: 90px;
    padding: 22px 24px !important;
    margin: 0 0 10px !important;
    text-decoration: none !important;
    white-space: nowrap;
    }

    .sidebar-brand i,
    .sidebar-brand span {
    color: #ffffff !important;
    }

    .sidebar-brand i {
    font-size: 22px !important;
    }

    .sidebar-brand span {
    font-size: 21px !important;
    font-weight: 750 !important;
    letter-spacing: -.5px;
    }

    /* AREA MENU */
    #sidebar > .flex-grow-1 {
    flex: 1 1 auto !important;
    min-height: 0;
    padding: 0 14px 14px;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    }

    .sidebar-menu-section {
    padding: 8px 0 14px !important;
    margin-bottom: 8px;
    }

    .sidebar-menu-title {
    margin: 10px 0 12px !important;
    padding: 0 12px !important;
    color: rgba(255,255,255,.82) !important;
    font-size: 10px !important;
    font-weight: 750 !important;
    letter-spacing: 1.3px !important;
    text-transform: uppercase;
    }

    .sidebar-menu-list {
    padding: 0 !important;
    margin: 0 !important;
    list-style: none !important;
    }

    .sidebar-menu-item {
    padding: 0 !important;
    margin: 0 0 5px !important;
    list-style: none !important;
    }

    .sidebar-menu-link {
    display: flex !important;
    align-items: center !important;
    gap: 13px !important;
    width: 100%;
    min-height: 45px;
    padding: 11px 13px !important;
    border-radius: 10px !important;
    color: #ffffff !important;
    font-size: 13px !important;
    font-weight: 550 !important;
    text-decoration: none !important;
    white-space: nowrap;
    transition: background .2s ease, transform .2s ease;
    }

    .sidebar-menu-link i {
    width: 20px;
    flex-shrink: 0;
    font-size: 16px !important;
    text-align: center;
    }

    .sidebar-menu-link:hover {
    background: rgba(255,255,255,.18) !important;
    transform: translateX(2px);
    }

    .sidebar-menu-item .sidebar-menu-link.active {
    background: var(--pink-active) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 5px 12px rgba(190,24,93,.13);
    }

    /* Hilangkan indikator aktif bawaan yang berlebihan */
    .sidebar-menu-item .sidebar-menu-link.active::before {
    content: none !important;
    }

    /* PROFIL ADMIN SIDEBAR */
    .sidebar-profile {
    display: flex !important;
    align-items: center !important;
    gap: 11px !important;
    flex: 0 0 auto;
    min-width: 0;
    margin: 14px 14px 18px !important;
    padding: 12px !important;
    border: 1px solid rgba(255,255,255,.3) !important;
    border-radius: 13px !important;
    background: rgba(255,255,255,.18) !important;
    }

    .sidebar-profile-img {
    width: 40px !important;
    height: 40px !important;
    min-width: 40px;
    object-fit: cover;
    border: 2px solid rgba(255,255,255,.8);
    border-radius: 50% !important;
    }

    .sidebar-profile-info {
    min-width: 0;
    overflow: hidden;
    }

    .sidebar-profile-name {
    color: #ffffff !important;
    font-size: 12px !important;
    font-weight: 750 !important;
    }

    .sidebar-profile-email {
    color: #fff0f4 !important;
    font-size: 11px !important;
    overflow-wrap: anywhere;
    }

    /* KONTEN UTAMA */
    .main-wrapper {
    width: calc(100% - 260px) !important;
    min-width: 0;
    min-height: 100vh;
    margin-left: 260px !important;
    padding: 0 28px;
    padding-top: 0 !important;
    background: var(--page-background);
    }

    /* NAVBAR ATAS - LEBIH RINGKAS */
    .navbar-custom {
    position: relative;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 18px;
    min-height: 66px !important;
    padding: 8px 0 !important;
    margin-top: 0 !important;
    margin-bottom: 18px !important;
    border-bottom: 1px solid var(--border-color);
    background: transparent;
    }

    .navbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
    }

    .navbar-search-wrapper {
    display: flex;
    align-items: center;
    width: min(100%, 460px);
    min-width: 120px;
    margin: 0 auto;
    }

    .navbar-search-input {
    width: 100%;
    min-height: 42px;
    padding: 10px 16px;
    border: 1px solid var(--border-color);
    border-radius: 24px;
    background: #ffffff;
    outline: none;
    }

    .navbar-search-input:focus {
    border-color: var(--pink-active);
    box-shadow: 0 0 0 3px rgba(244,63,94,.09);
    }

    .navbar-actions {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    margin-left: auto;
    }

    .navbar-profile-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 7px 10px;
    border: 1px solid transparent;
    border-radius: 12px;
    background: transparent;
    color: var(--text-main);
    }

    .navbar-profile-btn:hover {
    border-color: var(--border-color);
    background: #ffffff;
    }

    .navbar-profile-img {
    width: 38px;
    height: 38px;
    object-fit: cover;
    border-radius: 50%;
    }

    .navbar-profile-name {
    font-size: 13px;
    font-weight: 700;
    }

    .dropdown-menu-profile {
    min-width: 190px;
    padding: 8px !important;
    border: 1px solid var(--border-color) !important;
    border-radius: 12px !important;
    background: #ffffff;
    box-shadow: 0 12px 30px rgba(15,23,42,.10) !important;
    }

    .dropdown-menu-profile .dropdown-header {
    padding: 9px 12px;
    color: var(--text-muted);
    font-size: 11px;
    font-weight: 750;
    text-transform: uppercase;
    }

    .dropdown-menu-profile .dropdown-item {
    padding: 10px 12px;
    border-radius: 8px;
    }

    /* JUDUL HALAMAN */
    .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-top: 0 !important;
    margin-bottom: 22px !important;
    }

    .page-title {
    margin: 0 0 7px !important;
    color: #172033;
    font-size: clamp(23px, 2vw, 29px);
    font-weight: 750;
    line-height: 1.35;
    letter-spacing: -.5px;
    }

    .page-subtitle {
    margin: 0;
    color: var(--text-muted);
    font-size: 13px;
    line-height: 1.7;
    }

    /* BREADCRUMB HORIZONTAL */
    .page-header nav {
    flex-shrink: 0;
    }

    .page-header .breadcrumb {
    display: flex !important;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: 0;
    padding: 0;
    margin: 0 !important;
    list-style: none !important;
    background: transparent;
    font-size: 12px;
    }

    .page-header .breadcrumb-item {
    display: inline-flex;
    align-items: center;
    list-style: none !important;
    }

    .page-header .breadcrumb-item + .breadcrumb-item::before {
    float: none;
    padding: 0 8px;
    color: #a0a9b8;
    content: "/";
    }

    .page-header .breadcrumb-item a {
    color: var(--text-muted) !important;
    }

    .page-header .breadcrumb-item.active {
    color: var(--pink-active) !important;
    }

    /* KARTU FORM */
    .main-wrapper .card {
    padding: 28px !important;
    border: 1px solid #edf0f5 !important;
    border-radius: 18px !important;
    background: #ffffff;
    box-shadow: 0 8px 30px rgba(15,23,42,.045) !important;
    }

    .card-title {
    margin: 0;
    color: #172033;
    font-size: 19px;
    font-weight: 750;
    }

    /* HEADER KARTU DAN TOMBOL KEMBALI */
    .main-wrapper .card > .d-flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    padding-bottom: 18px;
    margin-bottom: 24px !important;
    border-bottom: 1px solid #f0f2f7;
    }

    /* FORM DONAT: DUA KOLOM */
    .main-wrapper .card form > .row {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    column-gap: 24px;
    row-gap: 20px;
    margin: 0 !important;
    }

    .main-wrapper .card form > .row > [class*="col-"] {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0;
    padding: 0 !important;
    margin: 0 !important;
    }

    /* LABEL */
    .form-label-custom {
    display: block;
    margin-bottom: 8px;
    color: #334155;
    font-size: 13px;
    font-weight: 650;
    }

    .text-danger {
    color: var(--pink-active) !important;
    }

    /* INPUT */
    .form-control-custom,
    .form-select-custom {
    display: block;
    width: 100%;
    min-height: 46px;
    padding: 11px 14px;
    border: 1px solid #dfe4ec;
    border-radius: 10px;
    background-color: #ffffff;
    color: #263244;
    font-family: inherit;
    font-size: 14px;
    line-height: 1.5;
    outline: none;
    box-shadow: none;
    transition: border-color .2s ease, box-shadow .2s ease;
    }

    .form-control-custom::placeholder,
    .form-select-custom::placeholder {
    color: #a0a9b8;
    opacity: 1;
    }

    .form-control-custom:hover,
    .form-select-custom:hover {
    border-color: #f5a0b5;
    }

    .form-control-custom:focus,
    .form-select-custom:focus {
    border-color: var(--pink-active);
    background-color: #ffffff;
    box-shadow: 0 0 0 4px rgba(244,63,94,.10);
    }

    .form-control-custom.is-invalid-custom,
    .form-select-custom.is-invalid-custom {
    border-color: #dc3545;
    }

    .form-feedback-custom {
    margin-top: 6px;
    font-size: 12px;
    }

    .invalid-custom {
    color: #dc3545;
    }

    /* ALERT VALIDASI */
    .main-wrapper .alert {
    padding: 16px 18px;
    margin-bottom: 24px;
    border-radius: 12px;
    }

    /* TOMBOL */
    .main-wrapper .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 42px;
    padding: 10px 17px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 650;
    text-decoration: none;
    transition: background .2s ease, border-color .2s ease;
    }

    .main-wrapper .btn-primary {
    border: 1px solid var(--green) !important;
    background: var(--green) !important;
    color: #ffffff !important;
    }

    .main-wrapper .btn-primary:hover {
    border-color: #064e3b !important;
    background: #064e3b !important;
    box-shadow: 0 4px 10px rgba(6,95,70,.15);
    }

    .main-wrapper .btn-outline-secondary {
    border: 1px solid #d8dee8 !important;
    background: #ffffff;
    color: #475569 !important;
    }

    .main-wrapper .btn-outline-secondary:hover {
    border-color: #aab4c3 !important;
    background: #f8fafc;
    }

    /* AKSI SIMPAN DAN BATAL */
    .main-wrapper .card form > .mt-4 {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 22px;
    margin-top: 28px !important;
    border-top: 1px solid #f0f2f7;
    }

    .main-wrapper .card form > .mt-4 .btn {
    margin: 0 !important;
    }

    /* FOOTER DI TENGAH */
    .footer-custom {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100%;
    padding: 22px 15px;
    margin-top: 28px;
    border-top: 1px solid var(--border-color);
    text-align: center;
    }

    .footer-left {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-wrap: wrap;
    gap: 12px;
    width: 100%;
    text-align: center;
    }

    .footer-logo {
    color: #263244;
    font-weight: 700;
    }

    .footer-copy {
    color: var(--text-muted);
    font-size: 13px;
    }

    .footer-separator {
    color: #cbd5e1;
    }

    /* TABLET */
    @media (max-width: 1199.98px) {
    #sidebar,
    .sidebar-wrapper {
    width: 240px !important;
    min-width: 240px !important;
    }

    .main-wrapper {
    width: calc(100% - 240px) !important;
    margin-left: 240px !important;
    padding-right: 22px;
    padding-left: 22px;
    }

    .main-wrapper .card {
    padding: 24px !important;
    }
    }

    /* HP */
    @media (max-width: 767.98px) {
    #sidebar,
    .sidebar-wrapper {
    width: 260px !important;
    min-width: 260px !important;
    z-index: 1050;
    }

    .main-wrapper {
    width: 100% !important;
    margin-left: 0 !important;
    padding-right: 15px;
    padding-left: 15px;
    }

    .navbar-custom {
    min-height: 62px !important;
    gap: 8px;
    margin-bottom: 18px !important;
    }

    .navbar-search-wrapper {
    display: none;
    }

    .page-header {
    align-items: flex-start;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 20px !important;
    }

    .page-header .breadcrumb {
    justify-content: flex-start;
    }

    .page-title {
    font-size: 23px;
    }

    .page-subtitle {
    font-size: 13px;
    }

    .main-wrapper .card {
    padding: 19px !important;
    border-radius: 14px !important;
    }

    .main-wrapper .card form > .row {
    grid-template-columns: minmax(0, 1fr);
    row-gap: 18px;
    }

    .main-wrapper .card form > .mt-4 {
    align-items: stretch;
    }

    .main-wrapper .card form > .mt-4 .btn {
    flex: 1 1 auto;
    }

    .footer-left {
    flex-direction: column;
    gap: 5px;
    }

    .footer-separator {
    display: none;
    }
    }
</style>
</head>

<body>

    <!-- START: Sidebar Component -->
    <div class="sidebar-wrapper" id="sidebar">
        <a href="{{ route('donat.index') }}" class="sidebar-brand">
            <i class="bi bi-asterisk"></i>
            <span>Spark Admin</span>
        </a>

        <div class="flex-grow-1 overflow-y-auto">
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Menu</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="#" class="sidebar-menu-link" title="Overview">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Master Data</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('pelanggan.index') }}" class="sidebar-menu-link" title="Pelanggan">
                            <i class="bi bi-people-fill"></i>
                            <span>Pelanggan</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('donat.index') }}" class="sidebar-menu-link active" title="Donat">
                            <i class="bi bi-box-seam"></i>
                            <span>Donat</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('kategori.index') }}" class="sidebar-menu-link" title="Kategori">
                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        
<div class="sidebar-profile">
    <img
        src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
        alt="Administrator"
        class="sidebar-profile-img"
        onerror="this.onerror=null; this.src='{{ asset('assets-admin/images/avatar.png') }}';"
    >

    <div class="sidebar-profile-info">
        <div class="sidebar-profile-name">SaDaBi Admin</div>
        <div class="sidebar-profile-email">admin@email.com</div>
    </div>
</div>

        </div>
    </div>
    <!-- END: Sidebar Component -->

    <!-- START: Main Content Area -->
    <div class="main-wrapper">

        <!-- START: Top Navbar Component -->
        <header class="navbar-custom">
            <div class="navbar-left">
                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                    id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>
                <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
                    <i class="bi bi-list"></i>
                </button>
            </div>


      
<div class="navbar-actions">
    <div class="dropdown ms-2">
        <button
            class="navbar-profile-btn dropdown-toggle"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            id="profile-dropdown">

            <img
                src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
                alt="Profile Image"
                class="navbar-profile-img"
                onerror="this.onerror=null; this.src='{{ asset('assets-admin/images/avatar.png') }}';"
            >

            <span class="navbar-profile-name d-none d-md-inline">
                Administrator
            </span>

            <i class="bi bi-chevron-down navbar-profile-caret"></i>
        </button>

        <ul
            class="dropdown-menu dropdown-menu-end dropdown-menu-profile"
            aria-labelledby="profile-dropdown">

            <li class="dropdown-header">Welcome !</li>

            <li>
                <a class="dropdown-item text-danger" href="#">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>
</div>

        </header>
        <!-- END: Top Navbar Component -->

        <!-- START: Page Header Banner -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Tambah Donat Baru</h1>
                <p class="page-subtitle">Formulir penginputan data menu donat SaDaBi Donuts.</p>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted-green">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('donat.index') }}"
                            class="text-decoration-none text-muted-green">Donat</a></li>
                    <li class="breadcrumb-item active text-main" aria-current="page">Tambah</li>
                </ol>
            </nav>
        </div>
        <!-- END: Page Header Banner -->

        <!-- START: Form Component Row Grid Layout -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="card border-light shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Input Data Donat</h5>
                        <a href="{{ route('donat.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>

                    {{-- Alert Error Validation Global --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi kesalahan input:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('donat.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Nama Donat -->
                            <div class="col-md-6 mb-3">
                                <label for="nama_donat" class="form-label-custom">Nama Donat <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nama_donat" id="nama_donat"
                                    class="form-control-custom @error('nama_donat') is-invalid-custom @enderror"
                                    value="{{ old('nama_donat') }}" required placeholder="Contoh: Donat Cokelat Meses">
                                @error('nama_donat')
                                    <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Harga -->
                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label-custom">Harga (Rp) <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="harga" id="harga"
                                    class="form-control-custom @error('harga') is-invalid-custom @enderror"
                                    value="{{ old('harga') }}" required placeholder="Contoh: 8000">
                                @error('harga')
                                    <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Stok -->
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label-custom">Stok <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="stok" id="stok"
                                    class="form-control-custom @error('stok') is-invalid-custom @enderror"
                                    value="{{ old('stok') }}" required placeholder="Contoh: 50">
                                @error('stok')
                                    <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Foto / Nama File -->
                            <div class="col-md-6 mb-3">
                                <label for="foto" class="form-label-custom">Foto Donat (URL/Nama File)</label>
                                <input type="text" name="foto" id="foto"
                                    class="form-control-custom @error('foto') is-invalid-custom @enderror"
                                    value="{{ old('foto') }}" placeholder="Contoh: donat-cokelat.jpg">
                                @error('foto')
                                    <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">Simpan Donat</button>
                            <a href="{{ route('donat.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        <!-- END: Form Component Row Grid Layout -->

        <!-- START: Footer Component -->
        <footer class="footer-custom">
            <div class="footer-left">
                <span class="footer-logo"><i class="bi bi-asterisk"></i> Spark Admin</span>
                <span class="footer-separator">|</span>
                <span class="footer-copy">&copy; 2026 SaDaBi Donuts Admin Panel</span>
            </div>
        </footer>
        <!-- END: Footer Component -->

    </div>
    <!-- END: Main Content Area -->

    <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>
</body>

</html>