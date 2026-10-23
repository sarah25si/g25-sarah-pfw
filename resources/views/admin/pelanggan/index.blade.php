@extends('layouts.admin.app')

@section('content')
    <!-- start main content -->
        <div class="customer-table-card">

            <div class="customer-table-header">
                <div>
                    <h5 class="customer-table-title">Daftar Pelanggan</h5>
                    <p class="customer-table-subtitle">
                        Informasi pelanggan yang terdaftar di SaDaBi.
                    </p>
                </div>

                <div class="customer-table-actions">
                    <div class="customer-search">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               id="search-pelanggan"
                               placeholder="Cari pelanggan..."
                               aria-label="Cari pelanggan">
                    </div>

                    <button type="button"
                            class="btn btn-outline-secondary btn-sm btn-export"
                            id="export-pelanggan">
                        <i class="bi bi-file-earmark-arrow-down"></i>
                        Export CSV
                    </button>

                    <a href="{{ route('pelanggan.create') }}" class="btn-sadabi">
                        <i class="bi bi-plus-lg"></i>
                        Tambah Pelanggan
                    </a>
                </div>
            </div>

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
                                <td>
                                    <span class="customer-id">
                                        #{{ $pelanggan->pelanggan_id }}
                                    </span>
                                </td>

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

                                <td>
                                    @if ($pelanggan->birthday)
                                        {{ \Illuminate\Support\Carbon::parse($pelanggan->birthday)->format('d-m-Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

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

                                <td class="customer-email">
                                    {{ $pelanggan->email }}
                                </td>

                                <td>
                                    {{ $pelanggan->phone ?: '-' }}
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('pelanggan.show', $pelanggan->pelanggan_id) }}"
                                           class="customer-action"
                                           title="Lihat detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('pelanggan.edit', $pelanggan->pelanggan_id) }}"
                                           class="customer-action"
                                           title="Edit pelanggan">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('pelanggan.destroy', $pelanggan->pelanggan_id) }}"
                                              method="POST"
                                              class="form-hapus-pelanggan d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="customer-action delete"
                                                    title="Hapus pelanggan">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="empty-row">
                                <td colspan="7" class="customer-empty">
                                    <i class="bi bi-people"></i>
                                    <div class="fw-semibold">Belum ada data pelanggan</div>
                                    <p class="mb-3">Silakan tambahkan pelanggan baru.</p>

                                    <a href="{{ route('pelanggan.create') }}"
                                       class="btn-sadabi">
                                        <i class="bi bi-plus-lg"></i>
                                        Tambah Pelanggan
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="customer-table-footer">
                <span id="customer-table-info">
                    Total {{ $dataPelanggan->count() }} pelanggan
                </span>
            </div>
            <!-- end main content -->
@endsection
