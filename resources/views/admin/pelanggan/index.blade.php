@extends('layouts.admin.app')

@section('content')
    {{-- start main content --}}
    <main class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h1>Data Pelanggan</h1>
                <p>Kelola data pelanggan SaDaBi Donuts.</p>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Pelanggan
                    </li>
                </ol>
            </nav>
        </div>

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup"
                ></button>
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi kesalahan.</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Tutup"
                ></button>
            </div>
        @endif

        {{-- Tabel Pelanggan --}}
        <section class="customer-table-card">

            {{-- Header Tabel dan Aksi --}}
            <div class="customer-table-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h5 class="customer-table-title mb-1">
                        Daftar Pelanggan
                    </h5>

                    <p class="customer-table-subtitle text-muted mb-0">
                        Informasi pelanggan yang terdaftar di SaDaBi.
                    </p>
                </div>

                <div class="customer-table-actions d-flex align-items-center gap-2 ms-auto">
                    {{-- Pencarian --}}
                    <div class="customer-search">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            id="search-pelanggan"
                            placeholder="Cari pelanggan..."
                            aria-label="Cari pelanggan"
                        >
                    </div>

                    {{-- Ekspor CSV --}}
                    <button
                        type="button"
                        class="btn btn-outline-secondary btn-sm btn-export text-nowrap"
                        id="export-pelanggan"
                    >
                        <i class="bi bi-file-earmark-arrow-down"></i>
                        Export CSV
                    </button>

                    {{-- Tambah Pelanggan --}}
                    <a
                        href="{{ route('pelanggan.create') }}"
                        class="btn-sadabi text-nowrap"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Tambah Pelanggan
                    </a>
                </div>
            </div>

            {{-- Tabel Data Pelanggan --}}
            <div class="customer-table-wrapper">
                <table class="customer-table" id="table-pelanggan">
                    <thead>
                        <tr>
                            <th>ID Pelanggan</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal Lahir</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dataPelanggan as $pelanggan)
                            <tr>
                                {{-- ID Pelanggan --}}
                                <td>
                                    <span class="customer-id">
                                        #{{ $pelanggan->pelanggan_id }}
                                    </span>
                                </td>

                                {{-- Nama Pelanggan --}}
                                <td>
                                    <div class="customer-name-cell">
                                        <span class="customer-avatar">
                                            {{ strtoupper(substr($pelanggan->first_name ?? 'P', 0, 1)) }}{{ strtoupper(substr($pelanggan->last_name ?? '', 0, 1)) }}
                                        </span>

                                        <div>
                                            <div class="customer-name">
                                                {{ $pelanggan->first_name }}
                                                {{ $pelanggan->last_name }}
                                            </div>

                                            <small class="text-muted">
                                                ID: {{ $pelanggan->pelanggan_id }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                {{-- Tanggal Lahir --}}
                                <td>
                                    @if ($pelanggan->birthday)
                                        {{ \Illuminate\Support\Carbon::parse($pelanggan->birthday)->format('d-m-Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Jenis Kelamin --}}
                                <td>
                                    @if ($pelanggan->gender)
                                        <span class="customer-gender">
                                            @switch($pelanggan->gender)
                                                @case('Male')
                                                    Laki-laki
                                                    @break

                                                @case('Female')
                                                    Perempuan
                                                    @break

                                                @default
                                                    {{ $pelanggan->gender }}
                                            @endswitch
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Email --}}
                                <td class="customer-email">
                                    {{ $pelanggan->email }}
                                </td>

                                {{-- Nomor Telepon --}}
                                <td>
                                    {{ $pelanggan->phone ?: '-' }}
                                </td>

                                {{-- Aksi Pelanggan --}}
                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        {{-- Lihat Detail --}}
                                        <a
                                            href="{{ route('pelanggan.show', $pelanggan->pelanggan_id) }}"
                                            class="customer-action"
                                            title="Lihat detail"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        {{-- Edit Pelanggan --}}
                                        <a
                                            href="{{ route('pelanggan.edit', $pelanggan->pelanggan_id) }}"
                                            class="customer-action"
                                            title="Edit pelanggan"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Hapus Pelanggan --}}
                                        <form
                                            action="{{ route('pelanggan.destroy', $pelanggan->pelanggan_id) }}"
                                            method="POST"
                                            class="form-hapus-pelanggan d-inline"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="customer-action delete"
                                                title="Hapus pelanggan"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            {{-- Data Pelanggan Kosong --}}
                            <tr id="empty-row">
                                <td colspan="7" class="customer-empty text-center py-4">
                                    <i class="bi bi-people display-6 text-muted"></i>

                                    <div class="fw-semibold mt-2">
                                        Belum ada data pelanggan
                                    </div>

                                    <p class="mb-3 text-muted">
                                        Silakan tambahkan pelanggan baru.
                                    </p>

                                    <a
                                        href="{{ route('pelanggan.create') }}"
                                        class="btn-sadabi"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                        Tambah Pelanggan
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer Tabel --}}
            <div class="customer-table-footer mt-3">
                <span id="customer-table-info" class="text-muted">
                    Total {{ $dataPelanggan->count() }} pelanggan
                </span>
            </div>

        </section>
    </main>
    {{-- end main content --}}
@endsection
