{{-- Partial: daftar produk donat (tabel donat + gambar hasil upload admin). Variabel: $dataDonat --}}
@forelse ($dataDonat as $donat)
    @php
        $daftarGambar = $donat->gambar->map(fn ($g) => $g->url());
        // Urutan: gambar upload pertama -> kolom lama 'foto' -> gambar contoh bawaan template
        $gambarUtama = $daftarGambar->first()
            ?? ($donat->foto ?: asset('assets-guest/img/product-' . (($loop->index % 5) + 1) . '.jpg'));
    @endphp
    <div class="product-item d-flex flex-column align-items-center text-center bg-light rounded py-5 px-3">
        <div class="bg-primary mt-n5 py-3 px-3" style="min-width: 80px;">
            <h5 class="font-weight-bold text-white mb-0">Rp {{ number_format((float) $donat->harga, 0, ',', '.') }}</h5>
        </div>
        <div class="position-relative bg-primary rounded-circle mt-n3 mb-4 p-3" style="width: 150px; height: 150px;">
            <img class="produk-utama rounded-circle w-100 h-100" src="{{ $gambarUtama }}"
                 alt="{{ $donat->nama_donat }}" style="object-fit: cover;">
        </div>
        <h5 class="font-weight-bold mb-3">{{ $donat->nama_donat }}</h5>

        {{-- Lebih dari 1 gambar: tampilkan thumbnail, klik untuk mengganti gambar utama --}}
        @if ($daftarGambar->count() > 1)
            <div class="d-flex justify-content-center flex-wrap mb-3">
                @foreach ($daftarGambar as $url)
                    <img src="{{ $url }}" alt="{{ $donat->nama_donat }}" class="rounded-circle m-1"
                         style="width: 36px; height: 36px; object-fit: cover; cursor: pointer;"
                         onclick="this.closest('.product-item').querySelector('.produk-utama').src = this.src">
                @endforeach
            </div>
        @endif

        <a href="#" class="btn btn-sm btn-secondary">Order Now</a>
    </div>
@empty
    <div class="text-center text-muted w-100 py-5">Belum ada produk.</div>
@endforelse
