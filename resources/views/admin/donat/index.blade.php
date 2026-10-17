<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Donat - SaDaBi Donuts Admin</title>

    <link rel="icon" type="image/png" href="{{ asset('assets-admin/images/favicon.ico') }}">

  <!-- Local Third-Party Libraries -->
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets-admin/images/favicon.ico') }}">

  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- Bootstrap 5 CSS & Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    {{-- CSS: SAMAKAN DENGAN CREATE.BLADE.PHP --}}
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/main.css') }}">

    <style>
    /* =========================================
       TEMA WARNA SADABI
    ========================================= */
    :root {
        --sadabi-pink: #F18DA2;
        --sadabi-pink-hover: #E5728B;
        --sadabi-pink-light: #FFF0F4;
        --sadabi-text: #343a40;
    }

    body {
        background: #f8f9fc;
    }

    /* =========================================
       SIDEBAR PINK SADABI (PAKSA ATURAN PENTING)
    ========================================= */
    .sidebar-wrapper,
    #sidebar {
        background-color: var(--sadabi-pink) !important;
        background: var(--sadabi-pink) !important;
    }

    .sidebar-wrapper a,
    .sidebar-wrapper a:hover,
    .sidebar-wrapper a:focus,
    .sidebar-wrapper a:active {
        text-decoration: none !important;
    }

    .sidebar-wrapper .sidebar-brand,
    .sidebar-wrapper .sidebar-brand span,
    .sidebar-wrapper .sidebar-menu-title,
    .sidebar-wrapper .sidebar-menu-link,
    .sidebar-wrapper .sidebar-menu-link i,
    .sidebar-wrapper .sidebar-profile-name,
    .sidebar-wrapper .sidebar-profile-email {
        color: #ffffff !important;
    }

    .sidebar-wrapper .sidebar-menu-title {
        color: #FFE5EC !important;
        opacity: .9;
    }

    /* Menu Aktif & Hover di Sidebar */
    .sidebar-wrapper .sidebar-menu-link:hover,
    .sidebar-wrapper .sidebar-menu-link.active,
    .sidebar-menu-link.active {
        background-color: var(--sadabi-pink-hover) !important;
        color: #ffffff !important;
    }

    .sidebar-wrapper .sidebar-menu-link.active i {
        color: #ffffff !important;
    }

    /* =========================================
       HEADER HALAMAN
    ========================================= */
    .page-header {
        margin-bottom: 24px;
    }

    .page-header h1,
    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: var(--sadabi-text);
        margin-bottom: 6px;
    }

    .page-header p,
    .page-subtitle {
        color: #7b8490;
        margin-bottom: 12px;
    }

    .breadcrumb a {
        color: var(--sadabi-pink-hover);
        text-decoration: none;
    }

    /* =========================================
       KARTU TABEL DONAT
    ========================================= */
    .content-card,
    .customer-table-card {
        margin: 0 24px 24px;
        padding: 24px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .04);
    }

    .content-card-header,
    .customer-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 22px;
    }

    .content-card-header h5,
    .customer-table-title {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 5px;
        color: var(--sadabi-text);
    }

    .customer-table-subtitle {
        margin: 0;
        color: #7b8490;
        font-size: 13px;
    }

    .customer-table-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* =========================================
       TOMBOL-TOMBOL
    ========================================= */
    .btn-dark,
    .btn-create,
    .btn-primary,
    .btn-sadabi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        color: #fff !important;
        background-color: var(--sadabi-pink) !important;
        border: 1px solid var(--sadabi-pink) !important;
        border-radius: 8px;
        text-decoration: none !important;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-dark:hover,
    .btn-create:hover,
    .btn-primary:hover,
    .btn-sadabi:hover {
        background-color: var(--sadabi-pink-hover) !important;
        border-color: var(--sadabi-pink-hover) !important;
        color: #fff !important;
    }

    .btn-export {
        background: #fff;
        border: 1px solid #dee2e6;
        color: #495057;
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 14px;
    }

    .btn-export:hover {
        background: var(--sadabi-pink-light);
        color: var(--sadabi-pink-hover);
    }

    /* =========================================
       PENCARIAN
    ========================================= */
    .table-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .search-box,
    .customer-search {
        position: relative;
        max-width: 320px;
        width: 100%;
    }

    .search-box input,
    .customer-search input {
        width: 100%;
        min-height: 40px;
        padding: 9px 12px 9px 36px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        outline: none;
        background: #fff;
    }

    .search-box input:focus,
    .customer-search input:focus {
        border-color: var(--sadabi-pink);
        box-shadow: 0 0 0 3px rgba(241, 141, 162, 0.15);
    }

    .search-box i,
    .customer-search i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #89919b;
    }

    /* =========================================
       TABEL DONAT
    ========================================= */
    .table-responsive,
    .customer-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #edf0f4;
        border-radius: 10px;
    }

    .table,
    .customer-table {
        width: 100%;
        margin-bottom: 0;
        vertical-align: middle;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th,
    .customer-table thead th {
        background: var(--sadabi-pink-light);
        color: #555b64;
        font-size: 12px;
        font-weight: 700;
        padding: 14px 16px;
        white-space: nowrap;
        text-transform: uppercase;
        border-top: 1px solid #f4d8df;
        border-bottom: 1px solid #f4d8df;
    }

    .table tbody td,
    .customer-table tbody td {
        padding: 14px 16px;
        color: #505761;
        font-size: 13px;
        border-bottom: 1px solid #f0f1f3;
        vertical-align: middle;
    }

    .table tbody tr:hover,
    .customer-table tbody tr:hover {
        background-color: #fff9fb;
    }

    /* komponen foto donat & badge stok */
    .donat-photo {
        width: 58px;
        height: 58px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #f0e5e8;
        background: var(--sadabi-pink-light);
    }

    .donat-photo-placeholder {
        width: 58px;
        height: 58px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--sadabi-pink-light);
        color: var(--sadabi-pink-hover);
        font-size: 23px;
    }

    .stock-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #e9f8ef;
        color: #24864a;
        font-size: 12px;
        font-weight: 600;
    }

    /* =========================================
       TOMBOL AKSI
    ========================================= */
    .action-buttons {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .btn-action,
    .customer-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid #e8e9ec;
        background: #fff;
        color: #667085;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-edit:hover,
    .customer-action:hover {
        color: var(--sadabi-pink-hover);
        border-color: var(--sadabi-pink);
    }

    .btn-delete,
    .customer-action.delete {
        background: #ffe8e8;
        color: #c0392b;
        border-color: transparent;
    }

    .btn-delete:hover,
    .customer-action.delete:hover {
        background: #dc3545;
        color: #fff;
        border-color: #dc3545;
    }

    /* FOOTER TABEL */
    .customer-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 18px;
        color: #7b8490;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .content-card,
        .customer-table-card {
            margin: 0 12px 20px;
            padding: 16px;
        }

        .search-box,
        .customer-search {
            max-width: 100%;
            width: 100%;
        }
    }
</style>
</head>

<body>

    {{-- SIDEBAR --}}
    <div class="sidebar-wrapper" id="sidebar">

        <a href="{{ route('dashboard') }}"
           class="sidebar-brand d-flex align-items-center gap-2">
            <img src="{{ asset('assets-guest/img/logo-sadabi.jpeg') }}"
                 alt="Logo SaDaBi"
                 class="rounded-circle"
                 style="width:30px;height:30px;object-fit:cover;">
            <span>SaDaBi Admin</span>
        </a>

        <div class="flex-grow-1 overflow-y-auto">

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Menu</div>
                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('dashboard') }}"
                           class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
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
                           class="sidebar-menu-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i>
                            <span>Pelanggan</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('donat.index') }}"
                           class="sidebar-menu-link {{ request()->routeIs('donat.*') ? 'active' : '' }}">
                            <i class="bi bi-bag-fill"></i>
                            <span>Donat</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('kategori.index') }}"
                           class="sidebar-menu-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori</span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>

        <div class="sidebar-profile">
            <img src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
                 alt="Administrator"
                 class="rounded-circle"
                 style="width:38px;height:38px;object-fit:cover;">

            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">SaDaBi Admin</div>
                <div class="sidebar-profile-email">admin@email.com</div>
            </div>
        </div>
    </div>

    {{-- KONTEN UTAMA --}}
    <div class="main-wrapper">

        <header class="navbar-custom">
           <div class="navbar-left">

                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                        id="desktop-sidebar-toggle"
                        aria-label="Minimize Sidebar">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>

                <button class="sidebar-toggle-btn me-2"
                        id="sidebar-toggle"
                        aria-label="Toggle Navigation">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="navbar-actions ms-auto">
                <div class="dropdown">
                    <button class="navbar-profile-btn dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            id="profile-dropdown">
                        <img src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
                             alt="Profile Image"
                             class="navbar-profile-img">
                        <span class="navbar-profile-name d-none d-md-inline ms-2">
                            Welcome Admin!
                        </span>
                    </button>
            </div>
        </header>

        <main class="container-fluid py-4">

            <div class="page-header">
                <h1>Data Donat</h1>
                <p>Kelola data produk donat SaDaBi Donuts.</p>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Donat
                        </li>
                    </ol>
                </nav>
            </div>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Terjadi kesalahan.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            {{-- TABEL DONAT --}}
            <section class="content-card">

                <div class="content-card-header">
                    <h5><i class="bi bi-circle me-2" style="color: var(--sadabi-pink);"></i>Daftar Donat</h5>

                    <a href="{{ route('donat.create') }}" class="btn-sadabi">
                        <i class="bi bi-plus-lg"></i>
                        Tambah Donat
                    </a>
                </div>

                <div class="table-toolbar">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchDonat" placeholder="Cari nama donat...">
                    </div>

                    <button type="button" class="btn-export" id="exportDonat">
                        <i class="bi bi-download me-1"></i>
                        Ekspor CSV
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table" id="table-donat">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Foto</th>
                                <th>Nama Donat</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($dataDonat as $donat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        @if ($donat->foto)
                                            <img
                                                src="{{ $donat->foto }}"
                                                alt="{{ $donat->nama_donat }}"
                                                class="donat-photo"
                                                loading="lazy"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                            >
                                            <div class="donat-photo-placeholder" style="display: none;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @else
                                            <div class="donat-photo-placeholder">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="donat-name">{{ $donat->nama_donat }}</span>
                                    </td>

                                    <td>
                                        <span class="price-text">
                                            Rp {{ number_format((float) $donat->harga, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ((int) $donat->stok <= 0)
                                            <span class="stock-badge stock-empty">Habis</span>
                                        @elseif ((int) $donat->stok <= 5)
                                            <span class="stock-badge stock-low">
                                                {{ $donat->stok }} tersisa
                                            </span>
                                        @else
                                            <span class="stock-badge">
                                                {{ $donat->stok }} tersedia
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="action-buttons">
                                            <a
                                                href="{{ route('donat.edit', $donat->donat_id) }}"
                                                class="btn-action btn-edit"
                                                title="Edit donat"
                                                aria-label="Edit {{ $donat->nama_donat }}"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form
                                                action="{{ route('donat.destroy', $donat->donat_id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus donat {{ addslashes($donat->nama_donat) }}?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn-action btn-delete"
                                                    title="Hapus donat"
                                                    aria-label="Hapus {{ $donat->nama_donat }}"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="bi bi-emoji-smile"></i>
                                        <div>Belum ada data donat.</div>
                                        <div class="small mt-1">Klik tombol Tambah Donat untuk memasukkan data baru.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-muted small mt-3" id="donatCount">
                    Total {{ $dataDonat->count() }} data donat
                </div>

            </section>

        </main>

    

    </div>

    <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchDonat');
            const table = document.getElementById('table-donat');
            const exportButton = document.getElementById('exportDonat');
            const countLabel = document.getElementById('donatCount');

            if (!searchInput || !table) return;

            const rows = Array.from(table.querySelectorAll('tbody tr'));
            const originalRows = rows.filter(row => row.cells.length > 1);
            const totalRows = originalRows.filter(row => !row.querySelector('.empty-state')).length;

            searchInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                let visibleCount = 0;

                originalRows.forEach(function (row) {
                    const isMatch = row.innerText.toLowerCase().includes(keyword);
                    row.style.display = isMatch ? '' : 'none';

                    if (isMatch) visibleCount++;
                });

                if (countLabel) {
                    countLabel.textContent = 'Menampilkan ' + visibleCount + ' dari ' + totalRows + ' data donat';
                }
            });

            if (exportButton) {
                exportButton.addEventListener('click', function () {
                    const visibleRows = Array.from(table.querySelectorAll('tbody tr'))
                        .filter(row => row.style.display !== 'none' && !row.querySelector('.empty-state'));

                    const headers = Array.from(table.querySelectorAll('thead th'))
                        .slice(0, 5)
                        .map(cell => cell.innerText.trim());

                    const csvRows = [headers];

                    visibleRows.forEach(function (row) {
                        const cells = Array.from(row.querySelectorAll('td')).slice(0, 5);

                        csvRows.push(cells.map(function (cell, index) {
                            let value = cell.innerText.trim().replace(/\s+/g, ' ');

                            if (index === 1) {
                                const img = cell.querySelector('img');
                                value = img ? img.alt : 'Tidak ada foto';
                            }

                            return '"' + value.replace(/"/g, '""') + '"';
                        }));
                    });

                    const csvContent = '\uFEFF' + csvRows
                        .map(row => row.map(value => {
                            const text = String(value);
                            return text.startsWith('"') ? text : '"' + text.replace(/"/g, '""') + '"';
                        }).join(','))
                        .join('\r\n');

                    const blob = new Blob([csvContent], {
                        type: 'text/csv;charset=utf-8;'
                    });

                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');

                    link.href = url;
                    link.download = 'data-donat.csv';
                    document.body.appendChild(link);
                    link.click();
                    link.remove();

                    URL.revokeObjectURL(url);
                });
            }
        });
    </script>

</body>
</html>