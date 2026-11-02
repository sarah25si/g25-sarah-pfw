{{-- Form bersama untuk create & edit Detail Pesanan. Variabel: $detail (opsional), $dataPesanan, $dataDonat --}}
@php
    $detail = $detail ?? null;
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="pesanan_id" class="form-label-custom">Pesanan <span class="text-danger">*</span></label>
        <select name="pesanan_id" id="pesanan_id"
            class="form-control-custom @error('pesanan_id') is-invalid-custom @enderror" required>
            <option value="">-- Pilih pesanan --</option>
            @foreach ($dataPesanan as $pesanan)
                <option value="{{ $pesanan->pesanan_id }}"
                    @selected(old('pesanan_id', $detail?->pesanan_id) == $pesanan->pesanan_id)>
                    #{{ $pesanan->pesanan_id }} - {{ $pesanan->first_name }} {{ $pesanan->last_name }}
                    ({{ \Carbon\Carbon::parse($pesanan->tanggal_pesan)->format('d/m/Y') }})
                </option>
            @endforeach
        </select>
        @error('pesanan_id')
            <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="donat_id" class="form-label-custom">Donat <span class="text-danger">*</span></label>
        <select name="donat_id" id="donat_id"
            class="form-control-custom @error('donat_id') is-invalid-custom @enderror" required>
            <option value="">-- Pilih donat --</option>
            @foreach ($dataDonat as $donat)
                <option value="{{ $donat->donat_id }}"
                    @selected(old('donat_id', $detail?->donat_id) == $donat->donat_id)>
                    {{ $donat->nama_donat }} - Rp {{ number_format($donat->harga, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
        @error('donat_id')
            <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="jumlah" class="form-label-custom">Jumlah <span class="text-danger">*</span></label>
        <input type="number" name="jumlah" id="jumlah" min="1"
            class="form-control-custom @error('jumlah') is-invalid-custom @enderror"
            value="{{ old('jumlah', $detail?->jumlah) }}" required placeholder="Contoh: 3">
        @error('jumlah')
            <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
        @enderror
        <div class="small text-muted mt-1">Harga satuan dan subtotal dihitung otomatis dari harga donat.</div>
    </div>
</div>
