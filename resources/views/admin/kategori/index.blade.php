@extends('layouts.admin.app')

@section('content')
        {{-- start main content --}}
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
        {{-- end main content --}}
        @endsection