<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pelanggan - SaDaBi Donuts Admin</title>

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets-admin/images/favicon.ico') }}">

  <!-- Local Third-Party Libraries -->
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets-admin/images/favicon.ico') }}">

  <!-- Local Third-Party Libraries -->
  <link rel="stylesheet" href="{{ asset('assets-admin/libs/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets-admin/libs/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets-admin/libs/apexcharts/apexcharts.css') }}">
  <link rel="stylesheet" href="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.css') }}">

  <!-- Main Design System & Custom Stylesheet -->
  <link rel="stylesheet" href="{{ asset('assets-admin/css/main.css') }}">

  <!-- Custom Theme Overrides -->
  
<style>
    :root {
        --pink: #ff85a2;
        --pink-dark: #f43f5e;
        --pink-light: #fff1f4;
        --green: #065f46;
        --text: #1f2937;
        --muted: #64748b;
        --border: #e2e8f0;
        --page-bg: #f7f8fc;
        --white: #ffffff;
    }

    /* Reset dan tampilan dasar */
    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    body {
        background: var(--page-bg);
        color: var(--text);
        font-family: "Inter", "Segoe UI", Arial, sans-serif;
        font-size: 14px;
        line-height: 1.6;
    }

    /* SIDEBAR */
    
/* ========================================
   PERBAIKAN SIDEBAR SA DABI DONUTS
======================================== */

/* Lebar dan posisi sidebar */
#sidebar,
.sidebar-wrapper {
    width: 260px !important;
    min-width: 260px !important;
    height: 100vh !important;
    min-height: 100vh;
    position: fixed !important;
    top: 0;
    left: 0;
    bottom: 0;
    display: flex !important;
    flex-direction: column !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    background: linear-gradient(
        180deg,
        #ff85a2 0%,
        #ff7899 100%
    ) !important;
    box-shadow: 4px 0 18px rgba(244, 63, 94, 0.07);
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,.45) transparent;
}

/* Logo Spark Admin */
.sidebar-brand {
    display: flex !important;
    align-items: center;
    gap: 10px;
    min-height: 90px;
    padding: 22px 24px !important;
    margin: 0 0 12px !important;
    text-decoration: none !important;
    white-space: nowrap;
}

.sidebar-brand i {
    font-size: 22px !important;
    color: #ffffff !important;
}

.sidebar-brand span {
    font-size: 21px !important;
    font-weight: 750 !important;
    letter-spacing: -.5px;
    color: #ffffff !important;
}

/* Area navigasi */
#sidebar > .flex-grow-1 {
    flex: 1 1 auto !important;
    min-height: 0;
    padding: 0 14px 16px;
    overflow-y: auto !important;
    overflow-x: hidden !important;
}

.sidebar-menu-section {
    padding: 8px 0 14px !important;
    margin-bottom: 8px;
}

.sidebar-menu-title {
    padding: 0 12px !important;
    margin: 10px 0 12px !important;
    font-size: 10px !important;
    font-weight: 750 !important;
    letter-spacing: 1.3px !important;
    color: rgba(255,255,255,.78) !important;
    text-transform: uppercase;
}

/* Daftar menu */
.sidebar-menu-list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
}

.sidebar-menu-item {
    list-style: none !important;
    margin: 0 0 5px !important;
    padding: 0 !important;
}

.sidebar-menu-link {
    position: relative;
    display: flex !important;
    align-items: center !important;
    gap: 13px !important;
    min-height: 45px;
    width: 100%;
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

/* Menu aktif */
.sidebar-menu-item .sidebar-menu-link.active {
    background: #f43f5e !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 5px 12px rgba(190,24,93,.13);
}

/* Hilangkan indikator hijau bawaan */
.sidebar-menu-item .sidebar-menu-link.active::before {
    content: none !important;
}

/* Kartu profil administrator di bawah */
.sidebar-profile {
    flex: 0 0 auto;
    display: flex !important;
    align-items: center !important;
    gap: 11px !important;
    width: auto;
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
    line-height: 1.5;
}

.sidebar-profile-email {
    color: #fff0f4 !important;
    font-size: 11px !important;
    overflow-wrap: anywhere;
    line-height: 1.5;
}

/* Pastikan konten utama tidak tertutup sidebar */
.main-wrapper {
    margin-left: 260px !important;
    width: calc(100% - 260px) !important;
    min-width: 0;
}

/* Responsif untuk layar kecil */
@media (max-width: 1199.98px) {
    #sidebar,
    .sidebar-wrapper {
        width: 240px !important;
        min-width: 240px !important;
    }

    .main-wrapper {
        margin-left: 240px !important;
        width: calc(100% - 240px) !important;
    }
}

@media (max-width: 767.98px) {
    #sidebar,
    .sidebar-wrapper {
        width: 260px !important;
        min-width: 260px !important;
        z-index: 1050;
    }

    .main-wrapper {
        margin-left: 0 !important;
        width: 100% !important;
    }
}


    /* HEADER ATAS */
    .navbar-custom {
        min-height: 76px;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 16px;
        padding: 14px 0 !important;
        margin-bottom: 28px;
        background: transparent;
        border-bottom: 1px solid var(--border);
    }

    .navbar-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .navbar-actions {
        margin-left: auto !important;
    }

    .navbar-profile-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        color: var(--text);
    }

    .navbar-profile-btn:hover {
        background: var(--pink-light);
    }

    .navbar-profile-img {
        width: 38px;
        height: 38px;
        object-fit: cover;
        border-radius: 50%;
    }

    .navbar-profile-name {
        font-weight: 650;
        font-size: 14px;
    }

    .dropdown-menu {
        padding: 8px;
        border: 1px solid var(--border) !important;
        border-radius: 12px !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .10) !important;
    }

    .dropdown-item {
        padding: 10px 12px;
        border-radius: 8px;
    }

    /* JUDUL HALAMAN */
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin: 0 0 26px;
    }

    .page-title {
        margin: 0 0 8px !important;
        color: #172033;
        font-size: clamp(23px, 2.2vw, 30px);
        line-height: 1.3;
        font-weight: 750;
        letter-spacing: -.6px;
    }

    .page-subtitle {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.7;
    }

    /* KARTU FORM */
    .main-wrapper .card {
        padding: 30px !important;
        border: 1px solid #edf0f5 !important;
        border-radius: 18px !important;
        background: var(--white);
        box-shadow: 0 8px 30px rgba(15, 23, 42, .045) !important;
    }

    .card-title {
        color: #172033;
        font-size: 19px;
        font-weight: 750;
    }

    /* JUDUL FORM DAN TOMBOL KEMBALI */
    .main-wrapper .card > .d-flex {
        gap: 14px;
        flex-wrap: wrap;
        padding-bottom: 18px;
        margin-bottom: 24px !important;
        border-bottom: 1px solid #f0f2f7;
    }

    /* PAKSA FORM MENJADI DUA KOLOM DI DESKTOP */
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

    /* LABEL INPUT */
    .form-label-custom {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .text-danger {
        color: var(--pink-dark) !important;
    }

    /* INPUT DAN SELECT */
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

    .form-control-custom::placeholder {
        color: #a0a9b8;
    }

    .form-control-custom:hover,
    .form-select-custom:hover {
        border-color: #f5a0b5;
    }

    .form-control-custom:focus,
    .form-select-custom:focus {
        border-color: var(--pink-dark);
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(244, 63, 94, .10);
    }

    .form-control-custom.is-invalid-custom,
    .form-select-custom.is-invalid-custom {
        border-color: #dc3545;
    }

    .form-control-custom.is-invalid-custom:focus,
    .form-select-custom.is-invalid-custom:focus {
        box-shadow: 0 0 0 4px rgba(220, 53, 69, .10);
    }

    .form-feedback-custom {
        margin-top: 6px;
        font-size: 12px;
    }

    .invalid-custom {
        color: #dc3545;
    }

    /* ALERT VALIDASI */
    .alert {
        padding: 16px 18px;
        border-radius: 12px;
        margin-bottom: 24px;
    }

    .alert ul {
        padding-left: 20px;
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
        background: var(--green) !important;
        border: 1px solid var(--green) !important;
        color: #ffffff !important;
    }

    .main-wrapper .btn-primary:hover {
        background: #064e3b !important;
        border-color: #064e3b !important;
        box-shadow: 0 4px 10px rgba(6, 95, 70, .15);
    }

    .main-wrapper .btn-outline-secondary {
        background: #ffffff;
        border: 1px solid #d8dee8 !important;
        color: #475569 !important;
    }

    .main-wrapper .btn-outline-secondary:hover {
        background: #f8fafc;
        border-color: #aab4c3 !important;
    }

    /* AREA AKSI FORM */
    .main-wrapper .card form > .mt-4 {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-top: 28px !important;
        padding-top: 22px;
        border-top: 1px solid #f0f2f7;
    }

    .main-wrapper .card form > .mt-4 .btn {
        margin: 0 !important;
    }

    /* FOOTER */
    
/* Footer rata tengah */
.footer-custom {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    width: 100%;
    padding: 22px 15px;
    margin-top: 28px;
    border-top: 1px solid #e2e8f0;
    text-align: center;
}

.footer-left {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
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
    color: #64748b;
    font-size: 13px;
}

.footer-separator {
    color: #cbd5e1;
}

/* Tampilan HP */
@media (max-width: 576px) {
    .footer-left {
        flex-direction: column;
        gap: 5px;
    }

    .footer-separator {
        display: none;
    }
}


    /* TABLET */
    @media (max-width: 1199.98px) {
        .main-wrapper {
            padding-right: 22px;
            padding-left: 22px;
        }

        .main-wrapper .card {
            padding: 24px !important;
        }
    }

    /* HP */
    @media (max-width: 767.98px) {
        .main-wrapper {
            padding: 0 15px;
        }

        .navbar-custom {
            min-height: 64px;
            margin-bottom: 22px;
        }

        .page-header {
            margin-bottom: 20px;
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

        .main-wrapper .card > .d-flex {
            align-items: flex-start !important;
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
            gap: 8px;
        }

        .footer-separator {
            display: none;
        }
    }

    /* HP KECIL */
    @media (max-width: 420px) {
        .main-wrapper {
            padding: 0 12px;
        }

        .main-wrapper .card {
            padding: 16px !important;
        }

        .card-title {
            font-size: 17px;
        }

        .navbar-profile-name {
            font-size: 12px;
        }
    }

    /* Naikkan posisi bagian atas halaman */
.navbar-custom {
    margin-top: -8px !important;
    margin-bottom: 18px !important;
    min-height: 65px !important;
    padding-top: 8px !important;
    padding-bottom: 8px !important;
}

/* Naikkan judul halaman */
.page-header {
    margin-top: -8px !important;
    margin-bottom: 20px !important;
}

/* Kurangi jarak atas konten utama */
.main-wrapper {
    padding-top: 0 !important;
}
</style>

</head>
  <!-- Custom Theme Accent Styling (Pink Soft Sidebar & Hijau Dark Button) -->
  <style>
    /* Sidebar Pink Soft */
    #sidebar, .sidebar-wrapper {
      background-color: #ff85a2 !important;
    }

    .sidebar-brand span, .sidebar-brand i {
      color: #ffffff !important;
      font-weight: 700;
    }

    .sidebar-menu-title {
      color: #ffe4e6 !important;
    }

    .sidebar-menu-link {
      color: #ffffff !important;
    }

    .sidebar-menu-link:hover {
      background-color: rgba(255, 255, 255, 0.2) !important;
    }

    /* Menu Aktif Pink Merah Muda Tegas */
    .sidebar-menu-item .sidebar-menu-link.active {
      background-color: #f43f5e !important;
      color: #ffffff !important;
    }

    /* Profil Sidebar Kiri Bawah (Dinaikkan Pas Dekat Footer Sidebar) */
    .sidebar-profile {
      background-color: rgba(255, 255, 255, 0.2) !important;
      border-radius: 12px;
      margin: 10px 12px 18px 12px !important;
      padding: 10px 12px;
    }

    .sidebar-profile-name {
      color: #ffffff !important;
      font-weight: 600;
    }

    .sidebar-profile-email {
      color: #ffe4e6 !important;
    }

    /* Tombol Utama Hijau Dark */
    .btn-primary {
      background-color: #064e3b !important;
      border-color: #064e3b !important;
      color: #ffffff !important;
      font-weight: 600;
    }

    .btn-primary:hover {
      background-color: #022c22 !important;
      border-color: #022c22 !important;
    }

    /* Kerapian Header Navbar */
    .navbar-custom {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
  </style>
</head>

<body>

  <!-- START: Sidebar Component -->
  <div class="sidebar-wrapper" id="sidebar">
    <a href="{{ route('pelanggan.index') }}" class="sidebar-brand">
      <i class="bi bi-asterisk"></i>
      <span>SaDaBi Admin</span>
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
            <a href="{{ route('pelanggan.index') }}" class="sidebar-menu-link active" title="Pelanggan">
              <i class="bi bi-people-fill"></i>
              <span>Pelanggan</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="{{ route('donat.index') }}" class="sidebar-menu-link" title="Donat">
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

    <!-- Profil Sidebar Kiri Bawah -->
    <!-- Profil Sidebar Kiri Bawah -->
    <div class="sidebar-profile">
      <img src="{{ asset('assets-admin/images/profil-admin.jpeg') }}" alt="Administrator" class="sidebar-profile-img"
        onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
      <div class="sidebar-profile-info">
        <div class="sidebar-profile-name">SaDabi Admin</div>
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
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3" id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
          <i class="bi bi-chevron-bar-left"></i>
        </button>
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
          <i class="bi bi-list"></i>
        </button>
      </div>

      <!-- Profil Navbar Kanan Atas Rapi -->
      <div class="navbar-actions ms-auto">
        <div class="dropdown">
          <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="profile-dropdown">
            <img src="{{ asset('assets-admin/images/profil-admin.jpeg') }}" alt="Profile Image" class="navbar-profile-img">
            <span class="navbar-profile-name d-none d-md-inline ms-2">SaDabi Admin</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="profile-dropdown">
            <li class="dropdown-header text-uppercase fs-11 fw-bold text-muted">WELCOME !</li>
            <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right me-1"></i> Logout</a></li>
          </ul>
        </div>
      </div>
    </header>
    <!-- END: Top Navbar Component -->

    <!-- START: Page Header Banner -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Tambah Pelanggan Baru</h1>
        <p class="page-subtitle">Formulir pendaftaran dan penginputan data pelanggan SaDaBi Donuts.</p>
      </div>
      <nav aria-label="breadcrumb">
        
      </nav>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Form Component Row Grid Layout -->
    
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="card-title mb-1">Input Data Pelanggan</h5>
        <p class="text-muted mb-0">
            Lengkapi informasi pelanggan di bawah ini.
        </p>
    </div>

    <a href="{{ route('pelanggan.index') }}"
       class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
        Kembali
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

          <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf
            
            <div class="row">
              <!-- Nama Depan -->
              <div class="col-md-6 mb-3">
                <label for="first_name" class="form-label-custom">Nama Depan <span class="text-danger">*</span></label>
                <input type="text" name="first_name" id="first_name" class="form-control-custom @error('first_name') is-invalid-custom @enderror" value="{{ old('first_name') }}" required placeholder="Masukkan nama depan">
                @error('first_name')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- Nama Belakang -->
              <div class="col-md-6 mb-3">
                <label for="last_name" class="form-label-custom">Nama Belakang <span class="text-danger">*</span></label>
                <input type="text" name="last_name" id="last_name" class="form-control-custom @error('last_name') is-invalid-custom @enderror" value="{{ old('last_name') }}" required placeholder="Masukkan nama belakang">
                @error('last_name')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- Email -->
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label-custom">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" class="form-control-custom @error('email') is-invalid-custom @enderror" value="{{ old('email') }}" required placeholder="name@example.com">
                @error('email')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- No. Telepon / HP -->
              <div class="col-md-6 mb-3">
                <label for="phone" class="form-label-custom">No. Telepon / HP</label>
                <input type="text" name="phone" id="phone" class="form-control-custom @error('phone') is-invalid-custom @enderror" value="{{ old('phone') }}" placeholder="08123456789">
                @error('phone')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- Tanggal Lahir -->
              <div class="col-md-6 mb-3">
                <label for="birthday" class="form-label-custom">Tanggal Lahir</label>
                <input type="date" name="birthday" id="birthday" class="form-control-custom @error('birthday') is-invalid-custom @enderror" value="{{ old('birthday') }}">
                @error('birthday')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- Jenis Kelamin -->
              <div class="col-md-6 mb-3">
                <label for="gender" class="form-label-custom">Jenis Kelamin</label>
                <select name="gender" id="gender" class="form-select-custom @error('gender') is-invalid-custom @enderror">
                  <option value="">-- Pilih Jenis Kelamin --</option>
                  <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male (Laki-laki)</option>
                  <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female (Perempuan)</option>
                  <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other (Lainnya)</option>
                </select>
                @error('gender')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="mt-4">
              <button type="submit" class="btn btn-primary me-2">Simpan Pelanggan</button>
              <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary">Batal</a>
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

  <!-- Local Third-Party Libraries Script dependencies -->
  <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>

  <!-- Local dashboard interactions controller -->
  <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>
</body>

</html>