<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori - SaDaBi Donuts Admin</title>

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
        :root {
            --sadabi-pink: #F18DA2;
            --sadabi-pink-hover: #E5728B;
            --sadabi-pink-light: #FFF0F4;
            --sadabi-text: #343a40;
        }

       /* Sidebar */
        .sidebar-wrapper {
            background-color: var(--sadabi-pink) !important;
        }

        .sidebar-wrapper .sidebar-brand,
        .sidebar-wrapper .sidebar-brand span,
        .sidebar-wrapper .sidebar-menu-title,
        .sidebar-wrapper .sidebar-menu-link,
        .sidebar-wrapper .sidebar-menu-link i,
        .sidebar-wrapper .sidebar-profile-name,
        .sidebar-wrapper .sidebar-profile-email {
            color: #fff !important;
        }

        .sidebar-wrapper .sidebar-menu-title {
            color: #FFE5EC !important;
            opacity: .9;
        }

        .sidebar-wrapper .sidebar-menu-link:hover,
        .sidebar-wrapper .sidebar-menu-link.active {
            background-color: var(--sadabi-pink-hover) !important;
            color: #fff !important;
        }

        /* TOMBOL */
        .btn-dark,
        .btn-create,
        .btn-primary {
            background-color: var(--sadabi-pink) !important;
            border-color: var(--sadabi-pink) !important;
            color: #fff !important;
        }

        .btn-dark:hover,
        .btn-create:hover,
        .btn-primary:hover {
            background-color: var(--sadabi-pink-hover) !important;
            border-color: var(--sadabi-pink-hover) !important;
        }

        .btn-sadabi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 14px;
            color: #fff !important;
            background-color: var(--sadabi-pink);
            border: 1px solid var(--sadabi-pink);
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            white-space: nowrap;
        }

        .btn-sadabi:hover {
            background-color: var(--sadabi-pink-hover);
            border-color: var(--sadabi-pink-hover);
        }

        /* HEADER HALAMAN */
        .page-title {
            color: var(--sadabi-text);
        }

        .page-subtitle {
            color: #7b8490;
        }

        /* KARTU TABEL */
        .category-table-card {
            margin: 0 24px 24px;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .04);
        }

        .category-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 20px;
        }

        .category-table-title {
            margin: 0 0 5px;
            color: var(--sadabi-text);
            font-size: 18px;
            font-weight: 700;
        }

        .category-table-subtitle {
            margin: 0;
            color: #7b8490;
            font-size: 13px;
        }

        .category-table-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* PENCARIAN */
        .category-search {
            position: relative;
            width: 280px;
            max-width: 100%;
        }

        .category-search i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #89919b;
        }

        .category-search input {
            width: 100%;
            min-height: 40px;
            padding: 9px 12px 9px 36px;
            border: 1px solid #e4e7ec;
            border-radius: 7px;
            outline: none;
            background: #fff;
        }

        .category-search input:focus {
            border-color: var(--sadabi-pink);
            box-shadow: 0 0 0 3px rgba(241, 141, 162, .15);
        }

        /* TABEL */
        .category-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .category-table {
            width: 100%;
            min-width: 720px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .category-table thead th {
            padding: 14px 12px;
            background: var(--sadabi-pink-light);
            color: #555b64;
            border-top: 1px solid #f4d8df;
            border-bottom: 1px solid #f4d8df;
            text-align: left;
            white-space: nowrap;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .category-table thead th:first-child {
            border-radius: 8px 0 0 0;
        }

        .category-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }

        .category-table tbody td {
            padding: 14px 12px;
            border-bottom: 1px solid #f0f1f3;
            vertical-align: middle;
            font-size: 13px;
            color: #505761;
        }

        .category-table tbody tr:hover {
            background-color: #fff9fb;
        }

        .category-id {
            color: var(--sadabi-pink-hover);
            font-weight: 700;
            white-space: nowrap;
        }

        .category-name {
            color: #343a40;
            font-weight: 600;
        }

        .category-badge {
            display: inline-block;
            padding: 6px 11px;
            background: var(--sadabi-pink-light);
            color: #C94F70;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .category-description {
            min-width: 200px;
            max-width: 400px;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        /* TOMBOL AKSI */
        .category-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 31px;
            height: 31px;
            color: #667085;
            background: #fff;
            border: 1px solid #e8e9ec;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .category-action:hover {
            color: var(--sadabi-pink-hover);
            border-color: var(--sadabi-pink);
        }

        .category-action.delete {
            color: #dc3545;
        }

        .category-action.delete:hover {
            color: #fff;
            background: #dc3545;
            border-color: #dc3545;
        }

        /* FOOTER TABEL */
        .category-table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 18px;
            color: #7b8490;
            font-size: 13px;
        }

        .category-empty {
            padding: 38px 15px !important;
            text-align: center;
            color: #89919b !important;
        }

        .category-empty i {
            display: block;
            margin-bottom: 10px;
            color: var(--sadabi-pink);
            font-size: 35px;
        }

        .category-alert {
            margin: 0 24px 20px;
            border-left: 4px solid var(--sadabi-pink);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .category-table-card {
                margin: 0 12px 20px;
                padding: 14px;
            }

            .category-alert {
                margin-right: 12px;
                margin-left: 12px;
            }

            .category-table-header {
                align-items: stretch;
            }

            .category-table-actions {
                width: 100%;
            }

            .category-search {
                width: 100%;
            }

            .category-table-actions .btn-sadabi,
            .category-table-actions .btn-export {
                flex: 1;
            }

            
        }
    </style>
</head>

<body>

    <!-- SIDEBAR: SAMA DENGAN HALAMAN PELANGGAN -->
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

    <!-- MAIN CONTENT: STRUKTUR SAMA DENGAN PELANGGAN -->
    <div class="main-wrapper">

        <!-- NAVBAR -->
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

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2"
                        aria-labelledby="profile-dropdown">

                        <li class="dropdown-header text-uppercase fw-bold text-muted">
                            Welcome!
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

        <!-- HEADER HALAMAN -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Data Kategori</h1>
                <p class="page-subtitle">
                    Kelola data kategori SaDaBi Donuts.
                </p>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"
                           class="text-decoration-none">
                            Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        Kategori
                    </li>
                </ol>
            </nav>
        </div>

        <!-- ALERT SUKSES -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show category-alert"
                 role="alert">

                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        <!-- ALERT ERROR -->
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show category-alert"
                 role="alert">

                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        <!-- ALERT VALIDASI -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show category-alert"
                 role="alert">

                <strong>Terjadi kesalahan:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        <!-- KARTU TABEL KATEGORI -->
        <div class="category-table-card">

            <div class="category-table-header">
                <div>
                    <h5 class="category-table-title">Daftar Kategori</h5>

                    <p class="category-table-subtitle">
                        Informasi kategori produk SaDaBi.
                    </p>
                </div>

                <div class="category-table-actions">

                    <div class="category-search">
                        <i class="bi bi-search"></i>

                        <input type="text"
                               id="search-kategori"
                               placeholder="Cari kategori..."
                               aria-label="Cari kategori">
                    </div>

                    <button type="button"
                            class="btn btn-outline-secondary btn-sm btn-export"
                            id="export-kategori">

                        <i class="bi bi-file-earmark-arrow-down"></i>
                        Export CSV
                    </button>

                    <a href="{{ route('kategori.create') }}"
                       class="btn-sadabi">

                        <i class="bi bi-plus-lg"></i>
                        Tambah Kategori
                    </a>

                </div>
            </div>

            <!-- TABEL -->
            <div class="category-table-wrapper">
                <table class="category-table" id="table-kategori">

                    <thead>
                        <tr>
                            <th style="width:100px;">ID Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width:120px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($dataKategori as $kategori)
                            <tr>

                                <td>
                                    <span class="category-id">
                                        #{{ $kategori->kategori_id }}
                                    </span>
                                </td>

                                <td class="category-name-cell">
                                    <span class="category-badge">
                                        <i class="bi bi-tag-fill me-1"></i>
                                        <span class="category-name">
                                            {{ $kategori->nama_kategori }}
                                        </span>
                                    </span>
                                </td>

                                <td class="category-description">
                                    {{ $kategori->deskripsi ?: '-' }}
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        <!-- EDIT -->
                                        <a href="{{ route('kategori.edit', $kategori->kategori_id) }}"
                                           class="category-action"
                                           title="Edit kategori"
                                           aria-label="Edit kategori">

                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <!-- HAPUS -->
                                        <form action="{{ route('kategori.destroy', $kategori->kategori_id) }}"
                                              method="POST"
                                              class="form-hapus-kategori d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="category-action delete"
                                                    title="Hapus kategori"
                                                    aria-label="Hapus kategori">

                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr id="empty-row">
                                <td colspan="4" class="category-empty">

                                    <i class="bi bi-tags"></i>

                                    <div class="fw-semibold">
                                        Belum ada data kategori
                                    </div>

                                    <p class="mb-3">
                                        Silakan tambahkan kategori baru.
                                    </p>

                                    <a href="{{ route('kategori.create') }}"
                                       class="btn-sadabi">

                                        <i class="bi bi-plus-lg"></i>
                                        Tambah Kategori
                                    </a>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <!-- FOOTER TABEL -->
            <div class="category-table-footer">
                <span id="category-table-info">
                    Total {{ $dataKategori->count() }} kategori
                </span>
            </div>

        </div>

        <!-- FOOTER DASHBOARD -->
        
            

    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assets-admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets-admin/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/dashboard.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('search-kategori');
            const table = document.getElementById('table-kategori');
            const info = document.getElementById('category-table-info');
            const exportButton = document.getElementById('export-kategori');

            // PENCARIAN KATEGORI
            function filterTable() {
                const keyword = searchInput.value.toLowerCase().trim();
                const rows = table.querySelectorAll('tbody tr:not(#empty-row)');
                let visible = 0;

                rows.forEach(function (row) {
                    const matches = row.innerText.toLowerCase().includes(keyword);

                    row.style.display = matches ? '' : 'none';

                    if (matches) {
                        visible++;
                    }
                });

                if (info) {
                    info.textContent = keyword
                        ? 'Menampilkan ' + visible + ' kategori'
                        : 'Total ' + rows.length + ' kategori';
                }
            }

            searchInput.addEventListener('input', filterTable);

            // KONFIRMASI HAPUS
            document.querySelectorAll('.form-hapus-kategori').forEach(function (form) {
                form.addEventListener('submit', function (event) {

                    const confirmed = confirm(
                        'Apakah kamu yakin ingin menghapus kategori ini?'
                    );

                    if (!confirmed) {
                        event.preventDefault();
                    }
                });
            });

            // EXPORT CSV
            exportButton.addEventListener('click', function () {

                const rows = Array.from(table.querySelectorAll('tr'))
                    .filter(function (row) {
                        return row.style.display !== 'none';
                    });

                const csv = rows.map(function (row) {

                    return Array.from(row.querySelectorAll('th, td'))
                        .slice(0, 3)
                        .map(function (cell) {

                            const value = cell.innerText
                                .replace(/\s+/g, ' ')
                                .trim()
                                .replace(/"/g, '""');

                            return '"' + value + '"';
                        })
                        .join(',');

                }).join('\r\n');

                const blob = new Blob(
                    ['\uFEFF' + csv],
                    { type: 'text/csv;charset=utf-8;' }
                );

                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = 'data-kategori.csv';

                document.body.appendChild(link);
                link.click();
                link.remove();

                URL.revokeObjectURL(url);
            });

        });
    </script>

</body>
</html>
