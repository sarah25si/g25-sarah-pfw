@extends('layouts.admin.app')

@section('content')
        {{-- start main content --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Tambah Donat Baru</h1>
                <p class="page-subtitle">Formulir penginputan data menu donat SaDaBi Donuts.</p>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted-green">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('donat.index') }}"
                            class="text-decoration-none text-muted-green">Donat</a></li>
                    <li class="breadcrumb-item active text-main" aria-current="page">Tambah</li>
                </ol>
            </nav>
        </div>
        <!-- END: Page Header Banner -->

        <!-- START: Form Component Row Grid Layout -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="card border-light shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Input Data Donat</h5>
                        <a href="{{ route('donat.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>

                    {{-- Alert Error Validation Global --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi kesalahan input:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('donat.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Nama Donat -->
                            <div class="col-md-6 mb-3">
                                <label for="nama_donat" class="form-label-custom">Nama Donat <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nama_donat" id="nama_donat"
                                    class="form-control-custom @error('nama_donat') is-invalid-custom @enderror"
                                    value="{{ old('nama_donat') }}" required placeholder="Contoh: Donat Cokelat Meses">
                                @error('nama_donat')
                                    <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Harga -->
                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label-custom">Harga (Rp) <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="harga" id="harga"
                                    class="form-control-custom @error('harga') is-invalid-custom @enderror"
                                    value="{{ old('harga') }}" required placeholder="Contoh: 8000">
                                @error('harga')
                                    <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Stok -->
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label-custom">Stok <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="stok" id="stok"
                                    class="form-control-custom @error('stok') is-invalid-custom @enderror"
                                    value="{{ old('stok') }}" required placeholder="Contoh: 50">
                                @error('stok')
                                    <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Upload multiple file: gambar donat (boleh lebih dari satu) -->
                            <div class="col-12 mb-3">
                                <label for="gambar" class="form-label-custom">
                                    Gambar Donat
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

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">Simpan Donat</button>
                            <a href="{{ route('donat.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        {{-- end main content --}}

        <script>
            // Pratinjau semua gambar yang dipilih sebelum disimpan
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
