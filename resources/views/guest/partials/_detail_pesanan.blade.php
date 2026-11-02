{{-- Partial: tabel detail pesanan (data dari Query Builder). Variabel: $dataDetail --}}
<div class="table-responsive">
    <table class="table table-striped bg-light mb-0">
        <thead class="bg-primary text-white">
            <tr>
                <th>Pesanan</th>
                <th>Pelanggan</th>
                <th>Donat</th>
                <th class="text-center">Jumlah</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dataDetail as $detail)
                <tr>
                    <td>#{{ $detail->pesanan_id }}</td>
                    <td>{{ $detail->first_name }} {{ $detail->last_name }}</td>
                    <td>{{ $detail->nama_donat }}</td>
                    <td class="text-center">{{ $detail->jumlah }}</td>
                    <td class="text-right">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada detail pesanan.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($dataDetail->isNotEmpty())
            <tfoot>
                <tr class="font-weight-bold">
                    <td colspan="5" class="text-right">Total</td>
                    <td class="text-right">Rp {{ number_format($dataDetail->sum('subtotal'), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>
