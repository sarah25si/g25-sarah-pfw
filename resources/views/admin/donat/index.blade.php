@extends('layouts.admin.app')

@section('content')
    {{-- start main content --}}
    <main class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h1>Data Donat</h1>
                <p>Kelola data produk donat SaDaBi Donuts.</p>
            </div>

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

        {{-- Tabel Donat --}}
        <section class="content-card">

            {{-- Header Tabel --}}
            <div class="content-card-header">
                <h5>
                    <i
                        class="bi bi-circle me-2"
                        style="color: var(--sadabi-pink);"
                    ></i>
                    Daftar Donat
                </h5>

                <a href="{{ route('donat.create') }}" class="btn-sadabi">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Donat
                </a>
            </div>

            {{-- Pencarian dan Ekspor --}}
            <div class="table-toolbar">
                <div class="search-box">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        id="searchDonat"
                        placeholder="Cari nama donat..."
                    >
                </div>

                <button
                    type="button"
                    class="btn-export"
                    id="exportDonat"
                >
                    <i class="bi bi-download me-1"></i>
                    Ekspor CSV
                </button>
            </div>

            {{-- Tabel Data Donat --}}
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
                                {{-- Nomor --}}
                                <td>{{ $loop->iteration }}</td>

                                {{-- Foto Donat --}}
                                <td>
                                    @if ($donat->gambarUtamaUrl())
                                        <img
                                            src="{{ $donat->gambarUtamaUrl() }}"
                                            alt="{{ $donat->nama_donat }}"
                                            class="donat-photo"
                                            loading="lazy"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                        >

                                        <div
                                            class="donat-photo-placeholder"
                                            style="display: none;"
                                        >
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @else
                                        <div class="donat-photo-placeholder">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif

                                    @if ($donat->gambar->count() > 1)
                                        <small class="text-muted d-block">{{ $donat->gambar->count() }} gambar</small>
                                    @endif
                                </td>

                                {{-- Nama Donat --}}
                                <td>
                                    <span class="donat-name">
                                        {{ $donat->nama_donat }}
                                    </span>
                                </td>

                                {{-- Harga Donat --}}
                                <td>
                                    <span class="price-text">
                                        Rp {{ number_format((float) $donat->harga, 0, ',', '.') }}
                                    </span>
                                </td>

                                {{-- Stok Donat --}}
                                <td>
                                    @if ((int) $donat->stok <= 0)
                                        <span class="stock-badge stock-empty">
                                            Habis
                                        </span>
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

                                {{-- Aksi Donat --}}
                                <td>
                                    <div class="action-buttons">

                                        {{-- Tombol Edit --}}
                                        <a
                                            href="{{ route('donat.edit', $donat->donat_id) }}"
                                            class="btn-action btn-edit"
                                            title="Edit donat"
                                            aria-label="Edit {{ $donat->nama_donat }}"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- Tombol Hapus --}}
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
                            {{-- Data Kosong --}}
                            <tr id="empty-row">
                                <td colspan="6" class="empty-state text-center py-4">
                                    <i class="bi bi-emoji-smile display-6 text-muted"></i>

                                    <div class="fw-semibold mt-2">Belum ada data donat.</div>

                                    <div class="small text-muted mt-1">
                                        Klik tombol Tambah Donat untuk memasukkan data baru.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Total Data Donat --}}
            <div class="text-muted small mt-3" id="donatCount">
                Total {{ $dataDonat->count() }} data donat
            </div>

        </section>
    </main>
    {{-- end main content --}}
@endsection
