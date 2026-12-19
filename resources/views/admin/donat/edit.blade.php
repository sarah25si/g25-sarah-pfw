@extends('layouts.admin.app')

@section('content')
        {{-- start main content --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Edit Donat</h1>
                <p class="page-subtitle">
                    Formulir edit data menu donat SaDaBi Donuts.
                </p>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"
                            class="text-decoration-none text-muted-green">
                            Home
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('donat.index') }}"
                            class="text-decoration-none text-muted-green">
                            Donat
                        </a>
                    </li>

                    <li class="breadcrumb-item active text-main" aria-current="page">
                        Edit
                    </li>
                </ol>
            </nav>
        </div>

        <!-- FORM EDIT DONAT -->
        <div class="row g-4 mb-4">
            <div class="col-12">

                <div class="card border-light shadow-sm p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Edit Data Donat</h5>

                        <a href="{{ route('donat.index') }}"
                            class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>

                    <!-- Alert Error Validation -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi kesalahan input:</strong>

                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close">
                            </button>
                        </div>
                    @endif

                    <!-- Form mengarah ke route update -->
                    <form
                        action="{{ route('donat.update', $donat->donat_id) }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="row">

                            <!-- Nama Donat -->
                            <div class="col-md-6 mb-3">
                                <label for="nama_donat" class="form-label-custom">
                                    Nama Donat
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="nama_donat"
                                    id="nama_donat"
                                    class="form-control-custom @error('nama_donat') is-invalid-custom @enderror"
                                    value="{{ old('nama_donat', $donat->nama_donat) }}"
                                    required
                                    maxlength="100"
                                    placeholder="Contoh: Donat Cokelat Meses">

                                @error('nama_donat')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Harga -->
                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label-custom">
                                    Harga (Rp)
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="harga"
                                    id="harga"
                                    class="form-control-custom @error('harga') is-invalid-custom @enderror"
                                    value="{{ old('harga', $donat->harga) }}"
                                    required
                                    min="0"
                                    step="any"
                                    placeholder="Contoh: 8000">

                                @error('harga')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Stok -->
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label-custom">
                                    Stok
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="stok"
                                    id="stok"
                                    class="form-control-custom @error('stok') is-invalid-custom @enderror"
                                    value="{{ old('stok', $donat->stok) }}"
                                    required
                                    min="0"
                                    step="1"
                                    placeholder="Contoh: 50">

                                @error('stok')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Gambar donat yang sudah ada -->
                            @if ($donat->gambar->isNotEmpty())
                                <div class="col-12 mb-3">
                                    <label class="form-label-custom">Gambar Saat Ini <small class="text-muted">(centang untuk menghapus)</small></label>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach ($donat->gambar as $gambar)
                                            <div class="text-center">
                                                <img src="{{ $gambar->url() }}" alt="Gambar {{ $donat->nama_donat }}"
                                                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                                <div class="form-check mt-1">
                                                    <input class="form-check-input" type="checkbox" name="hapus_gambar[]"
                                                        value="{{ $gambar->gambar_id }}" id="hapus{{ $gambar->gambar_id }}">
                                                    <label class="form-check-label small" for="hapus{{ $gambar->gambar_id }}">Hapus</label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Tambah gambar baru (multiple file) -->
                            <div class="col-12 mb-3">
                                <label for="gambar" class="form-label-custom">
                                    Tambah Gambar
                                    <small class="text-muted">(boleh pilih lebih dari satu, maks 5 file @ 2 MB)</small>
                                </label>
                                <input type="file" name="gambar[]" id="gambar" multiple accept="image/*"
                                    class="form-control-custom @error('gambar') is-invalid-custom @enderror">
                                @error('gambar')
                                    <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                                @enderror
                                <div id="previewGambar" class="d-flex flex-wrap gap-2 mt-2"></div>
                            </div>

                        </div>

                        <!-- Tombol Simpan -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bi bi-save me-1"></i>
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('donat.index') }}"
                                class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
    {{-- end main content --}}

    <script>
        // Pratinjau gambar baru yang dipilih sebelum disimpan
        document.getElementById('gambar').addEventListener('change', function () {
            const wadah = document.getElementById('previewGambar');
            wadah.innerHTML = '';

            Array.from(this.files).forEach(function (file) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.cssText = 'width:90px;height:90px;object-fit:cover;border-radius:8px;';
                wadah.appendChild(img);
            });
        });
    </script>
    @endsection
