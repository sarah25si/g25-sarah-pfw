{{-- Form bersama untuk create & edit Pesanan. Variabel: $pesanan (opsional), $dataPelanggan, $daftarStatus --}}
@php
    $pesanan = $pesanan ?? null;
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="pelanggan_id" class="form-label-custom">Pelanggan <span class="text-danger">*</span></label>
        <select name="pelanggan_id" id="pelanggan_id"
            class="form-control-custom @error('pelanggan_id') is-invalid-custom @enderror" required>
            <option value="">-- Pilih pelanggan --</option>
            @foreach ($dataPelanggan as $pelanggan)
                <option value="{{ $pelanggan->pelanggan_id }}"
                    @selected(old('pelanggan_id', $pesanan?->pelanggan_id) == $pelanggan->pelanggan_id)>
                    {{ $pelanggan->first_name }} {{ $pelanggan->last_name }}
                </option>
            @endforeach
        </select>
        @error('pelanggan_id')
            <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="tanggal_pesan" class="form-label-custom">Tanggal Pesan <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_pesan" id="tanggal_pesan"
            class="form-control-custom @error('tanggal_pesan') is-invalid-custom @enderror"
            value="{{ old('tanggal_pesan', $pesanan?->tanggal_pesan?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
            required>
        @error('tanggal_pesan')
            <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="status" class="form-label-custom">Status <span class="text-danger">*</span></label>
        <select name="status" id="status"
            class="form-control-custom @error('status') is-invalid-custom @enderror" required>
            @foreach ($daftarStatus as $status)
                <option value="{{ $status }}" @selected(old('status', $pesanan?->status ?? 'Diproses') === $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')
            <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="catatan" class="form-label-custom">Catatan</label>
        <input type="text" name="catatan" id="catatan"
            class="form-control-custom @error('catatan') is-invalid-custom @enderror"
            value="{{ old('catatan', $pesanan?->catatan) }}" placeholder="Contoh: Tanpa topping">
        @error('catatan')
            <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
        @enderror
    </div>
</div>
