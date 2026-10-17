<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Pelanggan - SaDaBi Donuts Admin</title>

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

  <!-- Custom Theme Overrides -->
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
  <!-- END: Sidebar Component -->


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

      <!-- Profil Navbar Kanan Atas -->
      <div class="navbar-actions ms-auto">
        <div class="dropdown">

          <button
            class="navbar-profile-btn dropdown-toggle"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            id="profile-dropdown">

            <img
              src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
              alt="Profile Image"
              class="navbar-profile-img">

            <span class="navbar-profile-name d-none d-md-inline ms-2">
              Welcome Admin!
            </span>
          </button>

          <ul
            class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2"
            aria-labelledby="profile-dropdown">

            <li class="dropdown-header text-uppercase fs-11 fw-bold text-muted">
              WELCOME !
            </li>

            <li>
              <a class="dropdown-item text-danger" href="#">
                <i class="bi bi-box-arrow-right me-1"></i>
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
        <h1 class="page-title">Edit Pelanggan</h1>
        <p class="page-subtitle">
          Formulir edit data pelanggan SaDaBi Donuts.
        </p>
      </div>

      <nav aria-label="breadcrumb">
      </nav>

    </div>
    <!-- END: Page Header Banner -->


    <!-- START: Form Component Row Grid Layout -->
    <div class="row g-4 mb-4">
      <div class="col-12">

        <div class="card border-light shadow-sm p-4">

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
              <h5 class="card-title mb-1">Edit Data Pelanggan</h5>
              <p class="text-muted mb-0">
                Lengkapi informasi pelanggan di bawah ini.
              </p>
            </div>

            <a
              href="{{ route('pelanggan.index') }}"
              class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-arrow-left"></i>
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

          <!-- FORM EDIT PELANGGAN -->
          <form action="{{ route('pelanggan.update', $pelanggan->pelanggan_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

              <!-- Nama Depan -->
              <div class="col-md-6 mb-3">
                <label for="first_name" class="form-label-custom">
                  Nama Depan <span class="text-danger">*</span>
                </label>

                <input
                  type="text"
                  name="first_name"
                  id="first_name"
                  class="form-control-custom @error('first_name') is-invalid-custom @enderror"
                  value="{{ old('first_name', $pelanggan->first_name) }}"
                  maxlength="100"
                  required
                  placeholder="Masukkan nama depan">

                @error('first_name')
                  <div class="form-feedback-custom invalid-custom">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              <!-- Nama Belakang -->
              <div class="col-md-6 mb-3">
                <label for="last_name" class="form-label-custom">
                  Nama Belakang <span class="text-danger">*</span>
                </label>

                <input
                  type="text"
                  name="last_name"
                  id="last_name"
                  class="form-control-custom @error('last_name') is-invalid-custom @enderror"
                  value="{{ old('last_name', $pelanggan->last_name) }}"
                  maxlength="100"
                  required
                  placeholder="Masukkan nama belakang">

                @error('last_name')
                  <div class="form-feedback-custom invalid-custom">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              <!-- Email -->
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label-custom">
                  Email <span class="text-danger">*</span>
                </label>

                <input
                  type="email"
                  name="email"
                  id="email"
                  class="form-control-custom @error('email') is-invalid-custom @enderror"
                  value="{{ old('email', $pelanggan->email) }}"
                  required
                  placeholder="name@example.com">

                @error('email')
                  <div class="form-feedback-custom invalid-custom">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              <!-- No. Telepon / HP -->
              <div class="col-md-6 mb-3">
                <label for="phone" class="form-label-custom">
                  No. Telepon / HP
                </label>

                <input
                  type="text"
                  name="phone"
                  id="phone"
                  class="form-control-custom @error('phone') is-invalid-custom @enderror"
                  value="{{ old('phone', $pelanggan->phone) }}"
                  maxlength="20"
                  placeholder="08123456789">

                @error('phone')
                  <div class="form-feedback-custom invalid-custom">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              <!-- Tanggal Lahir -->
              <div class="col-md-6 mb-3">
                <label for="birthday" class="form-label-custom">
                  Tanggal Lahir
                </label>

                <input
                  type="date"
                  name="birthday"
                  id="birthday"
                  class="form-control-custom @error('birthday') is-invalid-custom @enderror"
                  value="{{ old('birthday', $pelanggan->birthday ? \Illuminate\Support\Carbon::parse($pelanggan->birthday)->format('Y-m-d') : '') }}">

                @error('birthday')
                  <div class="form-feedback-custom invalid-custom">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              <!-- Jenis Kelamin -->
              <div class="col-md-6 mb-3">
                <label for="gender" class="form-label-custom">
                  Jenis Kelamin
                </label>

                <select
                  name="gender"
                  id="gender"
                  class="form-select-custom @error('gender') is-invalid-custom @enderror">

                  <option value="">-- Pilih Jenis Kelamin --</option>

                  <option
                    value="Male"
                    {{ old('gender', $pelanggan->gender) == 'Male' ? 'selected' : '' }}>
                    Male (Laki-laki)
                  </option>

                  <option
                    value="Female"
                    {{ old('gender', $pelanggan->gender) == 'Female' ? 'selected' : '' }}>
                    Female (Perempuan)
                  </option>

                  <option
                    value="Other"
                    {{ old('gender', $pelanggan->gender) == 'Other' ? 'selected' : '' }}>
                    Other (Lainnya)
                  </option>

                </select>

                @error('gender')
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

              <a
                href="{{ route('pelanggan.index') }}"
                class="btn btn-outline-secondary">
                Batal
              </a>
            </div>

          </form>
          <!-- END FORM EDIT PELANGGAN -->

        </div>
      </div>
    </div>
    <!-- END: Form Component Row Grid Layout -->


    <!-- START: Footer Component -->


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