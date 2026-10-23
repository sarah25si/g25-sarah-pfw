@extends('layouts.admin.app')

@section('content')
{{-- start main content --}}
        <div class="page-header">

            <div>
                <h1 class="page-title">Tambah Kategori Baru</h1>
                <p class="page-subtitle">
                    Formulir penginputan data kategori donat SaDaBi Donuts.
                </p>
            </div>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">

                    <li class="breadcrumb-item">
                        <a
                            href="{{ route('kategori.index') }}"
                            class="text-decoration-none text-muted-green">
                            Home
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a
                            href="{{ route('kategori.index') }}"
                            class="text-decoration-none text-muted-green">
                            Kategori
                        </a>
                    </li>

                    <li class="breadcrumb-item active text-main" aria-current="page">
                        Tambah
                    </li>

                </ol>
            </nav>

        </div>
        <!-- END: Page Header Banner -->


        <!-- START: Form Component Row Grid Layout -->
        <div class="row g-4 mb-4">
            <div class="col-12">

                <div class="card border-light shadow-sm p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title mb-0">Input Data Kategori</h5>

                        <a
                            href="{{ route('kategori.index') }}"
                            class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>

                    <!-- Alert Error Validation Global -->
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

                    <!-- FORM KATEGORI -->
                    <form action="{{ route('kategori.store') }}" method="POST">
                        @csrf

                        <div class="row">

                            <!-- Nama Kategori -->
                            <div class="col-md-6 mb-3">

                                <label for="nama_kategori" class="form-label-custom">
                                    Nama Kategori
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="nama_kategori"
                                    id="nama_kategori"
                                    class="form-control-custom @error('nama_kategori') is-invalid-custom @enderror"
                                    value="{{ old('nama_kategori') }}"
                                    required
                                    placeholder="Contoh: Donat Ring, Donat Bomboloni">

                                @error('nama_kategori')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- Deskripsi Kategori -->
                            <div class="col-md-6 mb-3">

                                <label for="deskripsi" class="form-label-custom">
                                    Deskripsi Kategori
                                    <span class="text-muted fw-normal">(Opsional)</span>
                                </label>

                                <textarea
                                    name="deskripsi"
                                    id="deskripsi"
                                    rows="4"
                                    class="form-control-custom @error('deskripsi') is-invalid-custom @enderror"
                                    placeholder="Tuliskan deskripsi singkat mengenai kategori donat ini...">{{ old('deskripsi') }}</textarea>

                                @error('deskripsi')
                                    <div class="form-feedback-custom invalid-custom">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <!-- Tombol mengikuti file asli Tambah Kategori -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">Simpan Donat</button>
                            <a href="{{ route('donat.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>

                    </form>
                    <!-- END FORM KATEGORI -->

                </div>
            </div>
        </div>
        {{-- end main content --}}
@endsection