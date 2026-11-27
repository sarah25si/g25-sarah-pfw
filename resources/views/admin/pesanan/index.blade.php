@extends('layouts.admin.app')

@section('title', 'Pesanan')

@section('content')
    <main class="container-fluid py-4">

        <div class="page-header">
            <div>
                <h1>Data Pesanan</h1>
                <p>Kelola pesanan pelanggan SaDaBi Donuts (Eloquent ORM).</p>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pesanan</li>
                </ol>
            </nav>
        </div>

        <section class="content-card">
            <div class="content-card-header">
                <h5>
                    <i class="bi bi-receipt me-2" style="color: var(--sadabi-pink);"></i>
                    Daftar Pesanan
                </h5>

                <a href="{{ route('pesanan.create') }}" class="btn-sadabi">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Pesanan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table" id="table-pesanan">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pelanggan</th>
                            <th>Tanggal Pesan</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dataPesanan as $pesanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pesanan->pelanggan?->first_name }} {{ $pesanan->pelanggan?->last_name }}</td>
                                <td>{{ $pesanan->tanggal_pesan->format('d/m/Y') }}</td>
                                <td>
                                    @php
                                        $kelasStatus = match ($pesanan->status) {
                                            'Selesai' => 'stock-badge',
                                            'Dibatalkan' => 'stock-badge stock-empty',
                                            default => 'stock-badge stock-low',
                                        };
                                    @endphp
                                    <span class="{{ $kelasStatus }}">{{ $pesanan->status }}</span>
                                </td>
                                <td>{{ $pesanan->catatan ?: '-' }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('pesanan.edit', $pesanan->pesanan_id) }}"
                                            class="btn-action btn-edit" title="Edit pesanan"
                                            aria-label="Edit pesanan {{ $pesanan->pesanan_id }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('pesanan.destroy', $pesanan->pesanan_id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pesanan ini? Detail pesanan di dalamnya juga ikut terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Hapus pesanan"
                                                aria-label="Hapus pesanan {{ $pesanan->pesanan_id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state text-center py-4">
                                    <i class="bi bi-emoji-smile display-6 text-muted"></i>
                                    <div class="fw-semibold mt-2">Belum ada data pesanan.</div>
                                    <div class="small text-muted mt-1">
                                        Klik tombol Tambah Pesanan untuk memasukkan data baru.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-muted small mt-3">Total {{ $dataPesanan->count() }} data pesanan</div>
        </section>
    </main>
@endsection
