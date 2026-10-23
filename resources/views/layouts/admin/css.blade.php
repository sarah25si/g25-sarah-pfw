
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

        /* Tombol pink */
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
        }

        .btn-sadabi:hover {
            background-color: var(--sadabi-pink-hover);
            border-color: var(--sadabi-pink-hover);
        }

        /* Area konten */
        .page-title {
            color: var(--sadabi-text);
        }

        .page-subtitle {
            color: #7b8490;
        }

        .customer-table-card {
            margin: 0 24px 24px;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .04);
        }

        /* Header tabel */
        .customer-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 20px;
        }

        .customer-table-title {
            margin: 0 0 5px;
            color: var(--sadabi-text);
            font-size: 18px;
            font-weight: 700;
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

        /* Pencarian */
        .customer-search {
            position: relative;
            width: 280px;
            max-width: 100%;
        }

        .customer-search i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #89919b;
        }

        .customer-search input {
            width: 100%;
            min-height: 40px;
            padding: 9px 12px 9px 36px;
            border: 1px solid #e4e7ec;
            border-radius: 7px;
            outline: none;
            background: #fff;
        }

        .customer-search input:focus {
            border-color: var(--sadabi-pink);
            box-shadow: 0 0 0 3px rgba(241, 141, 162, .15);
        }

        /* Tabel */
        .customer-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .customer-table {
            width: 100%;
            min-width: 900px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .customer-table thead th {
            padding: 14px 12px;
            background: #FFF0F4;
            color: #555b64;
            border-top: 1px solid #f4d8df;
            border-bottom: 1px solid #f4d8df;
            text-align: left;
            white-space: nowrap;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .customer-table thead th:first-child {
            border-radius: 8px 0 0 0;
        }

        .customer-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }

        .customer-table tbody td {
            padding: 14px 12px;
            border-bottom: 1px solid #f0f1f3;
            vertical-align: middle;
            font-size: 13px;
            color: #505761;
        }

        .customer-table tbody tr:hover {
            background-color: #fff9fb;
        }

        .customer-id {
            color: var(--sadabi-pink-hover);
            font-weight: 700;
            white-space: nowrap;
        }

        .customer-name {
            color: #343a40;
            font-weight: 600;
        }

        .customer-email {
            overflow-wrap: anywhere;
        }

        .customer-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            background: #FFE5EC;
            color: #C94F70;
            font-size: 14px;
            font-weight: 700;
        }

        .customer-name-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .customer-gender {
            display: inline-block;
            padding: 5px 10px;
            background: #FFF0F4;
            color: #C94F70;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Tombol aksi */
        .customer-action {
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

        .customer-action:hover {
            color: var(--sadabi-pink-hover);
            border-color: var(--sadabi-pink);
        }

        .customer-action.delete {
            color: #dc3545;
        }

        .customer-action.delete:hover {
            color: #fff;
            background: #dc3545;
            border-color: #dc3545;
        }

        /* Footer tabel */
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

        .customer-empty {
            padding: 38px 15px !important;
            text-align: center;
            color: #89919b !important;
        }

        .customer-empty i {
            display: block;
            margin-bottom: 10px;
            color: var(--sadabi-pink);
            font-size: 35px;
        }

        .customer-alert {
            margin: 0 24px 20px;
            border-left: 4px solid var(--sadabi-pink);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .customer-table-card {
                margin: 0 12px 20px;
                padding: 14px;
            }

            .customer-alert {
                margin-right: 12px;
                margin-left: 12px;
            }

            .customer-table-header {
                align-items: stretch;
            }

            .customer-table-actions {
                width: 100%;
            }

            .customer-search {
                width: 100%;
            }

            .customer-table-actions .btn-sadabi,
            .customer-table-actions .btn-export {
                flex: 1;
            }
            
        }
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

     <style>
        /* Background utama Sidebar */
        .sidebar-wrapper {
            background-color: #F18DA2 !important; /* Pink utama guest */
        }

        /* Warna teks brand, judul menu, dan link navbar */
        .sidebar-wrapper .sidebar-brand span,
        .sidebar-wrapper .sidebar-menu-title,
        .sidebar-wrapper .sidebar-menu-link {
            color: #ffffff !important;
        }

        /* Subtitle / Judul Kategori Menu (MENU, COMPONENTS, PAGES) */
        .sidebar-wrapper .sidebar-menu-title {
            color: #FFE5EC !important;
            opacity: 0.8;
        }

        /* Warna menu saat di-hover atau sedang aktif */
        .sidebar-wrapper .sidebar-menu-link:hover,
        .sidebar-wrapper .sidebar-menu-link.active {
            background-color: #E5728B !important; /* Pink aksen lebih tua */
            color: #ffffff !important;
        }

        /* Warna ikon di sidebar */
        .sidebar-wrapper .sidebar-menu-link i {
            color: #ffffff !important;
        }
        /* Mengubah Banner Hijau (Stat Card 1) menjadi Pink SaDaBi */
        .card.alert-green-card,
        .alert-green-card {
            background-color: #F18DA2 !important;
        }

        /* Badge "Update" di dalam banner */
        .alert-green-badge {
            background-color: #E5728B !important;
            color: #ffffff !important;
        }

        /* Teks tanggal & deskripsi di dalam banner */
        .alert-green-date,
        .alert-green-text,
        .alert-green-link {
            color: #ffffff !important;
        }

        /* Tombol + Create di Topbar Header */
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

<style>
        /* Background utama Sidebar */
        .sidebar-wrapper {
            background-color: #F18DA2 !important; /* Pink utama guest */
        }

        /* Warna teks brand, judul menu, dan link navbar */
        .sidebar-wrapper .sidebar-brand span,
        .sidebar-wrapper .sidebar-menu-title,
        .sidebar-wrapper .sidebar-menu-link {
            color: #ffffff !important;
        }

        /* Subtitle / Judul Kategori Menu (MENU, COMPONENTS, PAGES) */
        .sidebar-wrapper .sidebar-menu-title {
            color: #FFE5EC !important;
            opacity: 0.8;
        }

        /* Warna menu saat di-hover atau sedang aktif */
        .sidebar-wrapper .sidebar-menu-link:hover,
        .sidebar-wrapper .sidebar-menu-link.active {
            background-color: #E5728B !important; /* Pink aksen lebih tua */
            color: #ffffff !important;
        }

        /* Warna ikon di sidebar */
        .sidebar-wrapper .sidebar-menu-link i {
            color: #ffffff !important;
        }
        /* Mengubah Banner Hijau (Stat Card 1) menjadi Pink SaDaBi */
        .card.alert-green-card,
        .alert-green-card {
            background-color: #F18DA2 !important;
        }

        /* Badge "Update" di dalam banner */
        .alert-green-badge {
            background-color: #E5728B !important;
            color: #ffffff !important;
        }

        /* Teks tanggal & deskripsi di dalam banner */
        .alert-green-date,
        .alert-green-text,
        .alert-green-link {
            color: #ffffff !important;
        }

        /* Tombol + Create di Topbar Header */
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