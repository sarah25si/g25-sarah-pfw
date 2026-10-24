@extends('layouts.admin.app')

@section('content')
    {{-- start main content --}}
    <main class="container-fluid py-4">

        {{-- Page Header --}}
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
                        <a href="{{ route('dashboard') }}" class="text-decoration-none">
                            Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Kategori
                    </li>
                </ol>
            </nav>
        </div>

        {{-- Kartu Tabel Kategori --}}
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
                        <input
                            type="text"
                            id="search-kategori"
                            placeholder="Cari kategori..."
                            aria-label="Cari kategori"
                        >
                    </div>

                    <button
                        type="button"
                        class="btn btn-outline-secondary btn-sm btn-export"
                        id="export-kategori"
                    >
                        <i class="bi bi-file-earmark-arrow-down"></i>
                        Export CSV
                    </button>

                    <a href="{{ route('kategori.create') }}" class="btn-sadabi">
                        <i class="bi bi-plus-lg"></i>
                        Tambah Kategori
                    </a>
                </div>
            </div>

            {{-- Tabel Data Kategori --}}
            <div class="category-table-wrapper">
                <table class="category-table" id="table-kategori">
                    <thead>
                        <tr>
                            <th style="width: 100px;">ID Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width: 120px;">Aksi</th>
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
                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('kategori.edit', $kategori->kategori_id) }}"
                                            class="category-action"
                                            title="Edit kategori"
                                            aria-label="Edit kategori"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Hapus --}}
                                        <form
                                            action="{{ route('kategori.destroy', $kategori->kategori_id) }}"
                                            method="POST"
                                            class="form-hapus-kategori d-inline"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="category-action delete"
                                                title="Hapus kategori"
                                                aria-label="Hapus kategori"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="empty-row">
                                <td colspan="4" class="category-empty text-center py-4">
                                    <i class="bi bi-tags display-6 text-muted"></i>

                                    <div class="fw-semibold mt-2">
                                        Belum ada data kategori
                                    </div>

                                    <p class="mb-3 text-muted">
                                        Silakan tambahkan kategori baru.
                                    </p>

                                    <a href="{{ route('kategori.create') }}" class="btn-sadabi">
                                        <i class="bi bi-plus-lg"></i>
                                        Tambah Kategori
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer Tabel --}}
            <div class="category-table-footer">
                <span id="category-table-info" class="text-muted">
                    Total {{ $dataKategori->count() }} kategori
                </span>
            </div>

        </div>
    </main>
    {{-- end main content --}}
@endsection