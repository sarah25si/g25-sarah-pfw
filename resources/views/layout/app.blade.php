<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaDaBi Admin</title>

    <!-- Bootstrap 5 CSS & Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- CSS Bawaan Template -->
    <link rel="stylesheet" href="{{ asset('assets/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/main.css') }}">

    <style>
        .sidebar-wrapper { background-color: #F18DA2 !important; }
        .sidebar-wrapper .sidebar-brand span,
        .sidebar-wrapper .sidebar-menu-title,
        .sidebar-wrapper .sidebar-menu-link { color: #ffffff !important; }
        .sidebar-wrapper .sidebar-menu-title { color: #FFE5EC !important; opacity: 0.8; }
        .sidebar-wrapper .sidebar-menu-link:hover,
        .sidebar-wrapper .sidebar-menu-link.active { background-color: #E5728B !important; color: #ffffff !important; }
        .sidebar-wrapper .sidebar-menu-link i { color: #ffffff !important; }
    </style>
</head>
<body>

  <!-- SIDEBAR PUSAT -->
  <div class="sidebar-wrapper" id="sidebar">
    <a href="/admin" class="sidebar-brand d-flex align-items-center gap-2">
      <img src="{{ asset('assets-guest/img/logo-sadabi.jpeg') }}" alt="Logo SaDaBi" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover;">
      <span>SaDaBi Admin</span>
    </a>

    <div class="flex-grow-1 overflow-y-auto">
      <!-- Menu Utama -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu</div>
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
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
          <li class="sidebar-menu-item">
            <a href="{{ route('pelanggan.index') }}" class="sidebar-menu-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" title="Pelanggan">
              <i class="bi bi-people-fill"></i>
              <span>Pelanggan</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="{{ route('donat.index') }}" class="sidebar-menu-link {{ request()->routeIs('donat.*') ? 'active' : '' }}" title="Donat">
              <i class="bi bi-bag-fill"></i>
              <span>Donat</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="{{ route('kategori.index') }}" class="sidebar-menu-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" title="Kategori">
              <i class="bi bi-tags-fill"></i>
              <span>Kategori</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Profile Footer -->
    <div class="sidebar-profile">
      <img src="{{ asset('assets-admin/images/profil-admin.jpeg') }}" alt="Administrator" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover;">
      <div class="sidebar-profile-info">
        <div class="sidebar-profile-name">Administrator</div>
        <div class="sidebar-profile-email">admin@email.com</div>
      </div>
    </div>
  </div>

  <!-- MAIN CONTENT AREA -->
  <div class="main-wrapper">
    <!-- Bagian ini akan diisi oleh halaman pelanggan, donat, kategori, dll -->
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('assets/flatpickr/flatpickr.min.js') }}"></script>
  <script src="{{ asset('assets/js/dashboard.js') }}"></script>
</body>
</html>