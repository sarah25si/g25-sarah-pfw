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
                        method="POST">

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

                            <!-- Foto Donat -->
                            <div class="col-md-6 mb-3">
                                <label for="foto" class="form-label-custom">
                                    Foto Donat (URL/Nama File)
                                </label>

                                <input
                                    type="text"
                                    name="foto"
                                    id="foto"
                                    class="form-control-custom @error('foto') is-invalid-custom @enderror"
                                    value="{{ old('foto', $donat->foto) }}"
                                    placeholder="Contoh: donat-cokelat.jpg">

                                @error('foto')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <!-- Preview foto saat ini jika berupa URL -->
                                @if ($donat->foto)
                                    <div id="fotoPreviewContainer">
                                        <img
                                            src="{{ $donat->foto }}"
                                            alt="Foto {{ $donat->nama_donat }}"
                                            class="donat-preview"
                                            id="fotoPreview"
                                            onerror="this.style.display='none'; document.getElementById('fotoPreviewError').style.display='block';">

                                        <div
                                            id="fotoPreviewError"
                                            class="donat-preview-placeholder">
                                            Foto tidak dapat ditampilkan sebagai URL langsung.
                                        </div>
                                    </div>
                                @endif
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
    @endsection
