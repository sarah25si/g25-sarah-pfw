@extends('layouts.admin.app')

@section('title', 'Detail Pesanan')

@section('content')
    <main class="container-fluid py-4">

        <div class="page-header">
            <div>
                <h1>Detail Pesanan</h1>
                <p>Kelola item donat pada setiap pesanan (Query Builder).</p>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Pesanan</li>
                </ol>
            </nav>
        </div>

        <section class="content-card">
            <div class="content-card-header">
                <h5>
                    <i class="bi bi-list-check me-2" style="color: var(--sadabi-pink);"></i>
                    Daftar Detail Pesanan
                </h5>

                <a href="{{ route('detail_pesanan.create') }}" class="btn-sadabi">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Detail
                </a>
            </div>

            <div class="table-responsive">
                <table class="table" id="table-detail-pesanan">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Donat</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dataDetail as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>#{{ $detail->pesanan_id }} ({{ \Carbon\Carbon::parse($detail->tanggal_pesan)->format('d/m/Y') }})</td>
                                <td>{{ $detail->first_name }} {{ $detail->last_name }}</td>
                                <td><span class="donat-name">{{ $detail->nama_donat }}</span></td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td><span class="price-text">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('detail_pesanan.edit', $detail->detail_id) }}"
                                            class="btn-action btn-edit" title="Edit detail"
                                            aria-label="Edit detail {{ $detail->detail_id }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('detail_pesanan.destroy', $detail->detail_id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus detail pesanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Hapus detail"
                                                aria-label="Hapus detail {{ $detail->detail_id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty-state text-center py-4">
                                    <i class="bi bi-emoji-smile display-6 text-muted"></i>
                                    <div class="fw-semibold mt-2">Belum ada detail pesanan.</div>
                                    <div class="small text-muted mt-1">
                                        Klik tombol Tambah Detail untuk memasukkan data baru.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if ($dataDetail->isNotEmpty())
                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-end">Total keseluruhan</th>
                                <th colspan="2">Rp {{ number_format($dataDetail->sum('subtotal'), 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <div class="text-muted small mt-3">Total {{ $dataDetail->count() }} data detail pesanan</div>
        </section>
    </main>
@endsection
