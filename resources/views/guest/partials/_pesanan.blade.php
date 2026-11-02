{{-- Partial: daftar pesanan terbaru (data dari Eloquent). Variabel: $dataPesanan --}}
<div class="row">
    @forelse ($dataPesanan as $pesanan)
        @php
            $kelasStatus = match ($pesanan->status) {
                'Selesai' => 'badge-success',
                'Dibatalkan' => 'badge-danger',
                default => 'badge-warning',
            };
        @endphp
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="bg-light rounded p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="font-weight-bold mb-0">Pesanan #{{ $pesanan->pesanan_id }}</h5>
                    <span class="badge {{ $kelasStatus }} px-3 py-2">{{ $pesanan->status }}</span>
                </div>
                <p class="mb-1">
                    <i class="fa fa-user text-secondary mr-2"></i>
                    {{ $pesanan->pelanggan?->first_name }} {{ $pesanan->pelanggan?->last_name }}
                </p>
                <p class="mb-1">
                    <i class="fa fa-calendar-alt text-secondary mr-2"></i>
                    {{ $pesanan->tanggal_pesan->format('d M Y') }}
                </p>
                @if ($pesanan->catatan)
                    <p class="mb-0 text-muted">
                        <i class="fa fa-comment-dots text-secondary mr-2"></i>{{ $pesanan->catatan }}
                    </p>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted">Belum ada pesanan.</div>
    @endforelse
</div>
