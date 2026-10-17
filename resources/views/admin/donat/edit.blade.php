<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Donat - SaDaBi Donuts Admin</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets-admin/images/favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- Bootstrap 5 CSS & Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Local Third-Party Libraries -->
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.css') }}">

    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets-admin/css/main.css') }}">

    <style>
        /* Background utama Sidebar */
        .sidebar-wrapper {
            background-color: #F18DA2 !important;
        }

        /* Warna teks brand, judul menu, dan link navbar */
        .sidebar-wrapper .sidebar-brand span,
        .sidebar-wrapper .sidebar-menu-title,
        .sidebar-wrapper .sidebar-menu-link {
            color: #ffffff !important;
        }

        /* Subtitle / Judul Kategori Menu */
        .sidebar-wrapper .sidebar-menu-title {
            color: #FFE5EC !important;
            opacity: 0.8;
        }

        /* Hilangkan underline pada sidebar */
        .sidebar-wrapper a,
        .sidebar-wrapper a:hover,
        .sidebar-wrapper a:focus,
        .sidebar-wrapper a:active {
            text-decoration: none !important;
        }

        /* Warna menu saat di-hover atau sedang aktif */
        .sidebar-wrapper .sidebar-menu-link:hover,
        .sidebar-wrapper .sidebar-menu-link.active {
            background-color: #E5728B !important;
            color: #ffffff !important;
        }

        /* Warna ikon di sidebar */
        .sidebar-wrapper .sidebar-menu-link i {
            color: #ffffff !important;
        }

        /* Banner hijau menjadi pink SaDaBi */
        .card.alert-green-card,
        .alert-green-card {
            background-color: #F18DA2 !important;
        }

        /* Badge Update */
        .alert-green-badge {
            background-color: #E5728B !important;
            color: #ffffff !important;
        }

        /* Teks banner */
        .alert-green-date,
        .alert-green-text,
        .alert-green-link {
            color: #ffffff !important;
        }

        /* Tombol Create dan Primary */
        .btn-create,
        a.btn-create,
        button.btn-create,
        .topbar .btn-dark,
        a.btn[class*="btn-dark"],
        .btn-dark,
        .btn-primary {
            background-color: #F18DA2 !important;
            border-color: #F18DA2 !important;
            color: #ffffff !important;
        }

        .btn-dark:hover,
        .btn-create:hover,
        .btn-primary:hover {
            background-color: #E5728B !important;
            border-color: #E5728B !important;
            color: #ffffff !important;
        }

        /* Warna judul dan breadcrumb */
        .page-title {
            color: #343a40;
        }

        .page-subtitle {
            color: #7b8490;
        }

        .text-muted-green {
            color: #7b8490 !important;
        }

        .text-main {
            color: #343a40 !important;
        }

        /* Form input mengikuti tema pink */
        .form-control-custom:focus {
            border-color: #F18DA2 !important;
            box-shadow: 0 0 0 3px rgba(241, 141, 162, 0.15) !important;
            outline: none;
        }

        .form-control-custom.is-invalid-custom {
            border-color: #dc3545 !important;
        }

        /* Preview foto donat */
        .donat-preview {
            display: block;
            max-width: 150px;
            max-height: 150px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #f4d8df;
            margin-top: 10px;
        }

        .donat-preview-placeholder {
            display: none;
            color: #C94F70;
            font-size: 13px;
            margin-top: 8px;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar-wrapper" id="sidebar">

        <!-- Brand Logo / Identity -->
        <a href="{{ route('dashboard') }}"
            class="sidebar-brand d-flex align-items-center gap-2">
            <img
                src="{{ asset('assets-guest/img/logo-sadabi.jpeg') }}"
                alt="Logo SaDaBi"
                class="rounded-circle"
                style="width: 30px; height: 30px; object-fit: cover;">
            <span>SaDaBi Admin</span>
        </a>

        <!-- Navigation Menu -->
        <div class="flex-grow-1 overflow-y-auto">

            <!-- Menu Utama -->
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Menu</div>

                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('dashboard') }}"
                            class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            title="Dashboard">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Master Data -->
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Master Data</div>

                <ul class="sidebar-menu-list">

                    <!-- Pelanggan -->
                    <li class="sidebar-menu-item">
                        <a href="{{ route('pelanggan.index') }}"
                            class="sidebar-menu-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}"
                            title="Pelanggan">
                            <i class="bi bi-people-fill"></i>
                            <span>Pelanggan</span>
                        </a>
                    </li>

                    <!-- Donat -->
                    <li class="sidebar-menu-item">
                        <a href="{{ route('donat.index') }}"
                            class="sidebar-menu-link {{ request()->routeIs('donat.*') ? 'active' : '' }}"
                            title="Donat">
                            <i class="bi bi-bag-fill"></i>
                            <span>Donat</span>
                        </a>
                    </li>

                    <!-- Kategori -->
                    <li class="sidebar-menu-item">
                        <a href="{{ route('kategori.index') }}"
                            class="sidebar-menu-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}"
                            title="Kategori">
                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori</span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>

        <!-- Sidebar Profile -->
        <div class="sidebar-profile">
            <img
                src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
                alt="Administrator"
                class="rounded-circle"
                style="width: 38px; height: 38px; object-fit: cover;">

            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">SaDaBi Admin</div>
                <div class="sidebar-profile-email">admin@email.com</div>
            </div>
        </div>

    </div>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">

        <!-- TOP NAVBAR -->
        <header class="navbar-custom">

            <div class="navbar-left">
                <button
                    class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                    id="desktop-sidebar-toggle"
                    aria-label="Minimize Sidebar">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>

                <button
                    class="sidebar-toggle-btn me-2"
                    id="sidebar-toggle"
                    aria-label="Toggle Navigation">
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
                            onerror="this.onerror=null; this.src='{{ asset('assets-admin/images/avatar.png') }}';">

                        <span class="navbar-profile-name d-none d-md-inline">
                            Welcome Admin!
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

        <!-- PAGE HEADER -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Edit Donat</h1>
                <p class="page-subtitle">
                    Formulir edit data menu donat SaDaBi Donuts.
                </p>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"
                            class="text-decoration-none text-muted-green">
                            Home
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('donat.index') }}"
                            class="text-decoration-none text-muted-green">
                            Donat
                        </a>
                    </li>

                    <li class="breadcrumb-item active text-main" aria-current="page">
                        Edit
                    </li>
                </ol>
            </nav>
        </div>

        <!-- FORM EDIT DONAT -->
        <div class="row g-4 mb-4">
            <div class="col-12">

                <div class="card border-light shadow-sm p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Edit Data Donat</h5>

                        <a href="{{ route('donat.index') }}"
                            class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>

                    <!-- Alert Error Validation -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi kesalahan input:</strong>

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

                    <!-- Form mengarah ke route update -->
                    <form
                        action="{{ route('donat.update', $donat->donat_id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            <!-- Nama Donat -->
                            <div class="col-md-6 mb-3">
                                <label for="nama_donat" class="form-label-custom">
                                    Nama Donat
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="nama_donat"
                                    id="nama_donat"
                                    class="form-control-custom @error('nama_donat') is-invalid-custom @enderror"
                                    value="{{ old('nama_donat', $donat->nama_donat) }}"
                                    required
                                    maxlength="100"
                                    placeholder="Contoh: Donat Cokelat Meses">

                                @error('nama_donat')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Harga -->
                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label-custom">
                                    Harga (Rp)
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="harga"
                                    id="harga"
                                    class="form-control-custom @error('harga') is-invalid-custom @enderror"
                                    value="{{ old('harga', $donat->harga) }}"
                                    required
                                    min="0"
                                    step="any"
                                    placeholder="Contoh: 8000">

                                @error('harga')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Stok -->
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label-custom">
                                    Stok
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="stok"
                                    id="stok"
                                    class="form-control-custom @error('stok') is-invalid-custom @enderror"
                                    value="{{ old('stok', $donat->stok) }}"
                                    required
                                    min="0"
                                    step="1"
                                    placeholder="Contoh: 50">

                                @error('stok')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Foto Donat -->
                            <div class="col-md-6 mb-3">
                                <label for="foto" class="form-label-custom">
                                    Foto Donat (URL/Nama File)
                                </label>

                                <input
                                    type="text"
                                    name="foto"
                                    id="foto"
                                    class="form-control-custom @error('foto') is-invalid-custom @enderror"
                                    value="{{ old('foto', $donat->foto) }}"
                                    placeholder="Contoh: donat-cokelat.jpg">

                                @error('foto')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <!-- Preview foto saat ini jika berupa URL -->
                                @if ($donat->foto)
                                    <div id="fotoPreviewContainer">
                                        <img
                                            src="{{ $donat->foto }}"
                                            alt="Foto {{ $donat->nama_donat }}"
                                            class="donat-preview"
                                            id="fotoPreview"
                                            onerror="this.style.display='none'; document.getElementById('fotoPreviewError').style.display='block';">

                                        <div
                                            id="fotoPreviewError"
                                            class="donat-preview-placeholder">
                                            Foto tidak dapat ditampilkan sebagai URL langsung.
                                        </div>
                                    </div>
                                @endif
                            </div>

                        </div>

                        <!-- Tombol Simpan -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bi bi-save me-1"></i>
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('donat.index') }}"
                                class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>

</body>
</html>