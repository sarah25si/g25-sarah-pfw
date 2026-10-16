
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Kategori - SaDaBi Donuts Admin</title>

    <link rel="icon" href="{{ asset('assets-admin/images/favicon.ico') }}">

    <!-- Bootstrap -->
    <link rel="stylesheet"
        href="{{ asset('assets-admin/libs/bootstrap/css/bootstrap.min.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="{{ asset('assets-admin/libs/bootstrap-icons/bootstrap-icons.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet"
        href="{{ asset('assets-admin/css/main.css') }}">

    <style>
        :root {
            --pink: #ff85a2;
            --pink-dark: #f43f5e;
            --pink-hover: #e83254;
            --pink-soft: #fff1f4;
            --text-dark: #1f2937;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --background: #f7f8fc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text-dark);
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar-wrapper {
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            width: 270px !important;
            height: 100vh;
            display: flex !important;
            flex-direction: column;
            padding: 24px 18px 18px !important;
            overflow: hidden;
            background: var(--pink) !important;
            color: #fff !important;
            border-radius: 0 !important;
            z-index: 1050;
            box-shadow: 3px 0 15px rgba(31, 41, 55, 0.04);
        }

        .sidebar-brand {
            display: flex !important;
            align-items: center;
            gap: 10px;
            min-height: 52px;
            margin: 0 0 28px !important;
            padding: 0 16px !important;
            color: #fff !important;
            text-decoration: none !important;
            font-size: 22px;
            font-weight: 800;
        }

        .sidebar-brand i {
            font-size: 23px;
        }

        .sidebar-wrapper .flex-grow-1 {
            min-height: 0;
            overflow-y: auto !important;
            overflow-x: hidden;
            scrollbar-width: thin;
        }

        .sidebar-menu-section {
            margin-bottom: 24px;
        }

        .sidebar-menu-title {
            padding: 0 16px;
            margin: 0 0 10px;
            color: rgba(255, 255, 255, 0.72) !important;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-menu-list {
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .sidebar-menu-item {
            list-style: none !important;
            position: relative;
            margin-bottom: 5px;
        }

        .sidebar-menu-item::before {
            content: "";
            position: absolute;
            left: -18px;
            top: 15%;
            height: 70%;
            width: 4px;
            background: transparent;
            border-radius: 0 5px 5px 0;
        }

        .sidebar-menu-item:has(.sidebar-menu-link.active)::before {
            background: #ffcf4a;
        }

        .sidebar-menu-link {
            display: flex !important;
            align-items: center;
            gap: 13px;
            min-height: 46px;
            padding: 11px 15px !important;
            border-radius: 11px !important;
            color: rgba(255, 255, 255, 0.94) !important;
            text-decoration: none !important;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .sidebar-menu-link i {
            width: 19px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-menu-link:hover {
            background: rgba(255, 255, 255, 0.16) !important;
            color: #fff !important;
        }

        .sidebar-menu-link.active {
            background: var(--pink-dark) !important;
            color: #fff !important;
            font-weight: 700;
            box-shadow: 0 5px 12px rgba(194, 24, 63, 0.12);
        }

        .sidebar-profile {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: auto;
            padding: 13px 12px !important;
            border: 1px solid rgba(255, 255, 255, 0.30);
            border-radius: 13px !important;
            background: rgba(255, 255, 255, 0.16) !important;
        }

        .sidebar-profile-img {
            width: 43px !important;
            height: 43px !important;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.75);
            background: #fff;
        }

        .sidebar-profile-info {
            min-width: 0;
        }

        .sidebar-profile-name {
            color: #fff !important;
            font-weight: 700;
            font-size: 13px;
        }

        .sidebar-profile-email {
            color: rgba(255, 255, 255, 0.88) !important;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main-wrapper {
            min-height: 100vh;
            width: calc(100% - 270px) !important;
            margin-left: 270px !important;
            padding: 0 28px !important;
            display: flex;
            flex-direction: column;
            background: var(--background);
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar-custom {
            position: relative;
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 78px !important;
            height: auto !important;
            margin: 0 -28px 0 !important;
            padding: 13px 28px !important;
            background: #fff !important;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 8px rgba(31, 41, 55, 0.025);
            z-index: 20;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .btn-desktop-toggle,
        .sidebar-toggle-btn {
            width: 39px;
            height: 39px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            color: var(--text-dark);
            cursor: pointer;
        }

        .navbar-search-wrapper {
            position: relative;
            flex: 1;
            max-width: 480px;
            margin: 0 auto;
        }

        .navbar-search-input {
            width: 100%;
            height: 42px;
            padding: 0 44px 0 18px;
            border: 1px solid var(--border);
            border-radius: 25px;
            background: #f8fafc;
            outline: none;
            font-size: 13px;
        }

        .navbar-search-input:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(255, 133, 162, 0.14);
        }

        .navbar-search-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--text-muted);
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .navbar-profile-btn {
            display: flex !important;
            align-items: center;
            gap: 10px;
            padding: 8px 12px !important;
            border: 1px solid var(--border) !important;
            border-radius: 12px !important;
            background: #fff !important;
            color: var(--text-dark) !important;
            font-size: 13px;
            font-weight: 700;
        }

        .navbar-profile-btn::after {
            display: none !important;
        }

        .navbar-profile-img {
            width: 38px !important;
            height: 38px !important;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--pink-soft);
        }

        .navbar-profile-caret {
            font-size: 11px;
            color: var(--text-muted);
        }

        .dropdown-menu-profile {
            min-width: 190px;
            padding: 8px !important;
            margin-top: 8px !important;
            border: 1px solid var(--border) !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 30px rgba(31, 41, 55, 0.10);
        }

        .dropdown-menu-profile .dropdown-header {
            padding: 10px 12px;
            color: var(--text-muted);
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
        }

        .dropdown-menu-profile .dropdown-item {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
        }

        .dropdown-menu-profile .dropdown-item:hover {
            background: var(--pink-soft);
        }

        /* =========================
           PAGE HEADER
        ========================= */

        .page-header {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin: 0 !important;
            padding: 27px 0 23px !important;
            border-bottom: 1px solid var(--border);
        }

        .page-title {
            margin: 0 0 5px !important;
            color: var(--text-dark) !important;
            font-size: 27px !important;
            font-weight: 800 !important;
            line-height: 1.3;
        }

        .page-subtitle {
            margin: 0 !important;
            color: var(--text-muted) !important;
            font-size: 13px;
        }

        .page-header nav {
            margin-left: auto;
        }

        .page-header .breadcrumb {
            display: flex !important;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
            margin: 0 !important;
            padding: 0 !important;
            list-style: none !important;
            background: transparent !important;
            font-size: 12px;
        }

        .page-header .breadcrumb-item {
            display: inline-flex;
            align-items: center;
            list-style: none !important;
            color: var(--text-muted);
        }

        .page-header .breadcrumb-item + .breadcrumb-item::before {
            float: none !important;
            padding-right: 5px;
            color: #94a3b8;
            content: "/" !important;
        }

        .page-header .breadcrumb-item a {
            color: var(--pink-dark) !important;
            text-decoration: none;
        }

        /* =========================
           FORM CARD
        ========================= */

        .category-content {
            flex: 1;
            padding: 25px 0 30px;
        }

        .category-card {
            width: 100%;
            padding: 27px !important;
            background: #fff !important;
            border: 1px solid #edf0f5 !important;
            border-radius: 18px !important;
            box-shadow: 0 7px 25px rgba(31, 41, 55, 0.045) !important;
        }

        .category-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding-bottom: 18px;
            margin-bottom: 22px;
            border-bottom: 1px solid #f0f2f6;
        }

        .category-card-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .category-title-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--pink-soft);
            color: var(--pink-dark);
            font-size: 20px;
        }

        .category-card-title h5 {
            margin: 0 0 3px !important;
            color: var(--text-dark);
            font-size: 17px;
            font-weight: 750;
        }

        .category-card-title p {
            margin: 0;
            color: var(--text-muted);
            font-size: 12px;
        }

        /* =========================
           FORM INPUTS
        ========================= */

        .form-label-custom {
            display: block;
            margin-bottom: 7px !important;
            color: #374151 !important;
            font-size: 13px !important;
            font-weight: 650 !important;
        }

        .form-control-custom {
            display: block;
            width: 100%;
            min-height: 46px;
            padding: 11px 14px !important;
            border: 1px solid #dfe4ec !important;
            border-radius: 10px !important;
            background: #fff !important;
            color: var(--text-dark) !important;
            font-family: inherit;
            font-size: 13px !important;
            line-height: 1.5;
            box-shadow: none !important;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        textarea.form-control-custom {
            min-height: 125px;
            resize: vertical;
        }

        .form-control-custom::placeholder {
            color: #a0a9b7 !important;
            opacity: 1;
        }

        .form-control-custom:focus {
            border-color: var(--pink) !important;
            background: #fff !important;
            box-shadow: 0 0 0 3px rgba(255, 133, 162, 0.16) !important;
            outline: none;
        }

        .is-invalid-custom {
            border-color: #dc3545 !important;
        }

        .form-feedback-custom {
            margin-top: 5px;
            font-size: 12px;
        }

        .invalid-custom {
            color: #dc3545;
        }

        /* =========================
           BUTTONS
        ========================= */

        .btn-pink {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 41px;
            padding: 9px 17px;
            border: 1px solid var(--pink-dark);
            border-radius: 9px;
            background: var(--pink-dark);
            color: #fff;
            text-decoration: none;
            font-family: inherit;
            font-size: 13px;
            font-weight: 650;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-pink:hover {
            border-color: var(--pink-hover);
            background: var(--pink-hover);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            padding: 8px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #fff;
            color: #475569;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            border-color: var(--pink);
            background: var(--pink-soft);
            color: var(--pink-dark);
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 41px;
            padding: 9px 17px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #fff;
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-cancel:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
            color: #1f2937;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 5px;
            margin-top: 12px;
        }

        /* =========================
           FOOTER
        ========================= */

        .footer-custom {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            width: 100%;
            min-height: 65px;
            margin: auto 0 0 !important;
            padding: 17px 10px !important;
            border-top: 1px solid var(--border);
            background: transparent !important;
        }

        .footer-left {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            flex-wrap: wrap;
            gap: 13px;
            text-align: center;
        }

        .footer-logo {
            color: var(--text-dark);
            font-size: 13px;
            font-weight: 750;
        }

        .footer-logo i {
            color: var(--pink-dark);
            margin-right: 5px;
        }

        .footer-separator {
            color: #cbd5e1;
        }

        .footer-copy {
            color: var(--text-muted);
            font-size: 12px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (min-width: 1200px) {
            .sidebar-toggle-btn {
                display: none !important;
            }
        }

        @media (max-width: 1199.98px) {
            .sidebar-wrapper {
                transform: translateX(-100%);
                transition: transform 0.25s ease;
            }

            .sidebar-wrapper.show {
                transform: translateX(0);
            }

            .main-wrapper {
                width: 100% !important;
                margin-left: 0 !important;
            }

            .sidebar-toggle-btn {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
            }
        }

        @media (max-width: 767.98px) {
            .main-wrapper {
                padding: 0 16px !important;
            }

            .navbar-custom {
                margin: 0 -16px !important;
                padding: 12px 16px !important;
                gap: 10px;
            }

            .navbar-search-wrapper {
                max-width: none;
            }

            .navbar-search-input {
                height: 38px;
                padding-left: 12px;
                font-size: 12px;
            }

            .navbar-profile-btn {
                padding: 5px !important;
                border: none !important;
            }

            .navbar-profile-img {
                width: 34px !important;
                height: 34px !important;
            }

            .navbar-profile-caret {
                display: none;
            }

            .page-header {
                align-items: flex-start;
                padding: 22px 0 !important;
            }

            .page-title {
                font-size: 23px !important;
            }

            .category-content {
                padding-top: 18px;
            }

            .category-card {
                padding: 18px !important;
                border-radius: 14px !important;
            }

            .category-card-header {
                align-items: flex-start;
            }

            .footer-left {
                gap: 8px;
            }
        }

        @media (max-width: 420px) {
            .navbar-search-wrapper {
                display: none;
            }

            .page-title {
                font-size: 21px !important;
            }

            .category-card {
                padding: 15px !important;
            }

            .form-actions > * {
                flex: 1;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar-wrapper" id="sidebar">

        <a href="{{ route('kategori.index') }}" class="sidebar-brand">
            <i class="bi bi-asterisk"></i>
            <span>Spark Admin</span>
        </a>

        <div class="flex-grow-1">

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Menu</div>

                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="#" class="sidebar-menu-link" title="Dashboard">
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
                        <a href="{{ route('pelanggan.index') }}"
                           class="sidebar-menu-link"
                           title="Pelanggan">
                            <i class="bi bi-people-fill"></i>
                            <span>Pelanggan</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('donat.index') }}"
                           class="sidebar-menu-link"
                           title="Donat">
                            <i class="bi bi-box-seam"></i>
                            <span>Donat</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('kategori.index') }}"
                           class="sidebar-menu-link active"
                           title="Kategori">
                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori</span>
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Profil Sidebar -->
        <div class="sidebar-profile">
            <img
                src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
                alt="Administrator"
                class="sidebar-profile-img"
                onerror="this.onerror=null;this.src='{{ asset('assets-admin/images/avatar.png') }}';">

            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">SaDabi Admin</div>
                <div class="sidebar-profile-email">admin@email.com</div>
            </div>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-wrapper">

        <!-- NAVBAR -->
        <header class="navbar-custom">

            <div class="navbar-left">
                <button
                    type="button"
                    class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-2"
                    id="desktop-sidebar-toggle"
                    aria-label="Minimize Sidebar">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>

                <button
                    type="button"
                    class="sidebar-toggle-btn"
                    id="sidebar-toggle"
                    aria-label="Toggle Navigation">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="navbar-search-wrapper">
                <input
                    type="text"
                    class="navbar-search-input"
                    placeholder="Cari sesuatu di Spark..."
                    id="main-search"
                    aria-label="Pencarian">

                <button type="button" class="navbar-search-btn" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            <div class="navbar-actions">
                <div class="dropdown">
                    <button
                        class="navbar-profile-btn dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="profile-dropdown">

                        <img
                            src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
                            alt="Foto Administrator"
                            class="navbar-profile-img"
                            onerror="this.onerror=null;this.src='{{ asset('assets-admin/images/avatar.png') }}';">

                        <span class="navbar-profile-name d-none d-md-inline">
                            Administrator
                        </span>

                        <i class="bi bi-chevron-down navbar-profile-caret"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile"
                        aria-labelledby="profile-dropdown">

                        <li class="dropdown-header">SaDaBi Admin</li>

                        <li>
                            <span class="dropdown-item-text small text-muted">
                                admin@email.com
                            </span>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger" href="#">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

        </header>

        <!-- PAGE HEADER -->
        <section class="page-header">

            <div>
                <h1 class="page-title">Tambah Kategori Baru</h1>

                <p class="page-subtitle">
                    Formulir penginputan data kategori donat SaDaBi Donuts.
                </p>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('kategori.index') }}">Home</a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('kategori.index') }}">Kategori</a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        Tambah
                    </li>
                </ol>
            </nav>

        </section>

        <!-- FORM CONTENT -->
        <section class="category-content">

            <div class="category-card">

                <div class="category-card-header">

                    <div class="category-card-title">
                        <div class="category-title-icon">
                            <i class="bi bi-tags-fill"></i>
                        </div>

                        <div>
                            <h5>Input Data Kategori</h5>
                            <p>Lengkapi informasi kategori donat di bawah ini.</p>
                        </div>
                    </div>

                    <a href="{{ route('kategori.index') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                </div>

                <!-- Error Validasi -->
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show"
                         role="alert">

                        <strong>
                            <i class="bi bi-exclamation-circle me-1"></i>
                            Terdapat kesalahan input.
                        </strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                        </button>
                    </div>
                @endif

                <!-- FORM KATEGORI -->
                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="nama_kategori" class="form-label-custom">
                            Nama Kategori
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="nama_kategori"
                            id="nama_kategori"
                            class="form-control-custom @error('nama_kategori') is-invalid-custom @enderror"
                            value="{{ old('nama_kategori') }}"
                            placeholder="Contoh: Donat Ring, Donat Bomboloni"
                            required
                            autofocus>

                        @error('nama_kategori')
                            <div class="form-feedback-custom invalid-custom">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label-custom">
                            Deskripsi Kategori
                            <span class="text-muted fw-normal">(Opsional)</span>
                        </label>

                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            rows="4"
                            class="form-control-custom @error('deskripsi') is-invalid-custom @enderror"
                            placeholder="Tuliskan deskripsi singkat mengenai kategori donat ini...">{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <div class="form-feedback-custom invalid-custom">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-pink">
                            <i class="bi bi-check-circle"></i>
                            Simpan Kategori
                        </button>

                        <a href="{{ route('kategori.index') }}" class="btn-cancel">
                            <i class="bi bi-x-circle"></i>
                            Batal
                        </a>
                    </div>

                </form>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="footer-custom">
            <div class="footer-left">

                <span class="footer-logo">
                    <i class="bi bi-asterisk"></i>
                    Spark Admin
                </span>

                <span class="footer-separator">|</span>

                <span class="footer-copy">
                    &copy; 2026 SaDaBi Donuts Admin Panel
                </span>

            </div>
        </footer>

    </main>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const mobileToggle = document.getElementById('sidebar-toggle');
            const desktopToggle = document.getElementById('desktop-sidebar-toggle');

            // Buka/tutup sidebar di layar kecil
            if (mobileToggle && sidebar) {
                mobileToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                });
            }

            // Tutup sidebar saat pengguna mengeklik area di luar sidebar
            document.addEventListener('click', function (event) {
                if (
                    window.innerWidth < 1200 &&
                    sidebar &&
                    mobileToggle &&
                    !sidebar.contains(event.target) &&
                    !mobileToggle.contains(event.target)
                ) {
                    sidebar.classList.remove('show');
                }
            });

            // Minimalkan sidebar pada desktop
            if (desktopToggle && sidebar) {
                desktopToggle.addEventListener('click', function () {
                    const collapsed = sidebar.classList.toggle('sidebar-collapsed');
                    const main = document.querySelector('.main-wrapper');

                    if (collapsed) {
                        sidebar.style.width = '82px';
                        sidebar.style.paddingLeft = '10px';
                        sidebar.style.paddingRight = '10px';

                        if (main) {
                            main.style.marginLeft = '82px';
                            main.style.width = 'calc(100% - 82px)';
                        }

                        sidebar.querySelectorAll(
                            '.sidebar-brand span, .sidebar-menu-title, ' +
                            '.sidebar-menu-link span, .sidebar-profile-info'
                        ).forEach(function (element) {
                            element.style.display = 'none';
                        });
                    } else {
                        sidebar.style.width = '';
                        sidebar.style.paddingLeft = '';
                        sidebar.style.paddingRight = '';

                        if (main) {
                            main.style.marginLeft = '';
                            main.style.width = '';
                        }

                        sidebar.querySelectorAll(
                            '.sidebar-brand span, .sidebar-menu-title, ' +
                            '.sidebar-menu-link span, .sidebar-profile-info'
                        ).forEach(function (element) {
                            element.style.display = '';
                        });
                    }
                });
            }
        });
    </script>

</body>
</html>
