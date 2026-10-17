<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - SaDaBi Donuts Admin</title>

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

        /* Mengubah Banner Hijau menjadi Pink SaDaBi */
        .card.alert-green-card,
        .alert-green-card {
            background-color: #F18DA2 !important;
        }

        /* Badge Update di dalam banner */
        .alert-green-badge {
            background-color: #E5728B !important;
            color: #ffffff !important;
        }

        /* Teks tanggal dan deskripsi di dalam banner */
        .alert-green-date,
        .alert-green-text,
        .alert-green-link {
            color: #ffffff !important;
        }

        /* Tombol Create di Topbar Header */
        .btn-create,
        a.btn-create,
        button.btn-create,
        .topbar .btn-dark,
        a.btn[class*="btn-dark"],
        .btn-dark {
            background-color: #F18DA2 !important;
            border-color: #F18DA2 !important;
            color: #ffffff !important;
        }

        .btn-dark:hover,
        .btn-create:hover {
            background-color: #E5728B !important;
            border-color: #E5728B !important;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar-wrapper" id="sidebar">

        <!-- Brand Logo / Identity -->
        <a href="/admin" class="sidebar-brand d-flex align-items-center gap-2">
            <img
                src="{{ asset('assets-guest/img/logo-sadabi.jpeg') }}"
                alt="Logo SaDaBi"
                class="rounded-circle"
                style="width: 30px; height: 30px; object-fit: cover;">
            <span>SaDaBi Admin</span>
        </a>

        <!-- Navigation Menu -->
        <div class="flex-grow-1 overflow-y-auto">

            <!-- Group: Menu Utama -->
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Menu</div>

                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a
                            href="{{ route('dashboard') }}"
                            class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            title="Dashboard">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Group: Master Data -->
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Master Data</div>

                <ul class="sidebar-menu-list">

                    <!-- Menu Pelanggan -->
                    <li class="sidebar-menu-item">
                        <a
                            href="{{ route('pelanggan.index') }}"
                            class="sidebar-menu-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}"
                            title="Pelanggan">
                            <i class="bi bi-people-fill"></i>
                            <span>Pelanggan</span>
                        </a>
                    </li>

                    <!-- Menu Donat -->
                    <li class="sidebar-menu-item">
                        <a
                            href="{{ route('donat.index') }}"
                            class="sidebar-menu-link {{ request()->routeIs('donat.*') ? 'active' : '' }}"
                            title="Donat">
                            <i class="bi bi-bag-fill"></i>
                            <span>Donat</span>
                        </a>
                    </li>

                    <!-- Menu Kategori -->
                    <li class="sidebar-menu-item">
                        <a
                            href="{{ route('kategori.index') }}"
                            class="sidebar-menu-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}"
                            title="Kategori">
                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori</span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>

        <!-- Sidebar Profile Card -->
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
    <!-- END SIDEBAR -->


    <!-- START: Main Content Area -->
    <div class="main-wrapper">

        <!-- START: Top Navbar Component -->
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
        <!-- END: Top Navbar Component -->


        <!-- START: Page Header Banner -->
        <div class="page-header">

            <div>
                <h1 class="page-title">Edit Kategori</h1>
                <p class="page-subtitle">
                    Formulir edit data kategori donat SaDaBi Donuts.
                </p>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">

                    <li class="breadcrumb-item">
                        <a
                            href="{{ route('dashboard') }}"
                            class="text-decoration-none text-muted-green">
                            Home
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a
                            href="{{ route('kategori.index') }}"
                            class="text-decoration-none text-muted-green">
                            Kategori
                        </a>
                    </li>

                    <li class="breadcrumb-item active text-main" aria-current="page">
                        Edit
                    </li>

                </ol>
            </nav>

        </div>
        <!-- END: Page Header Banner -->


        <!-- START: Form Component Row Grid Layout -->
        <div class="row g-4 mb-4">
            <div class="col-12">

                <div class="card border-light shadow-sm p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Edit Data Kategori</h5>

                        <a
                            href="{{ route('kategori.index') }}"
                            class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>

                    <!-- Alert Error Validation Global -->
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

                    <!-- FORM EDIT KATEGORI -->
                    <form action="{{ route('kategori.update', $kategori->kategori_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            <!-- Nama Kategori -->
                            <div class="col-md-6 mb-3">

                                <label for="nama_kategori" class="form-label-custom">
                                    Nama Kategori
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="nama_kategori"
                                    id="nama_kategori"
                                    class="form-control-custom @error('nama_kategori') is-invalid-custom @enderror"
                                    value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                                    required
                                    maxlength="100"
                                    placeholder="Contoh: Donat Ring, Donat Bomboloni">

                                @error('nama_kategori')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- Deskripsi Kategori -->
                            <div class="col-md-6 mb-3">

                                <label for="deskripsi" class="form-label-custom">
                                    Deskripsi Kategori
                                    <span class="text-muted fw-normal">(Opsional)</span>
                                </label>

                                <textarea
                                    name="deskripsi"
                                    id="deskripsi"
                                    rows="4"
                                    class="form-control-custom @error('deskripsi') is-invalid-custom @enderror"
                                    placeholder="Tuliskan deskripsi singkat mengenai kategori donat ini...">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

                                @error('deskripsi')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <!-- Tombol Aksi -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>

                    </form>
                    <!-- END FORM EDIT KATEGORI -->

                </div>
            </div>
        </div>
        <!-- END: Form Component Row Grid Layout -->


        <!-- END: Footer Component -->

    </div>
    <!-- END: Main Content Area -->


    <!-- Bootstrap JS -->
    <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- ApexCharts -->
    <script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Flatpickr -->
    <script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- Dashboard JS -->
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>

</body>

</html>
