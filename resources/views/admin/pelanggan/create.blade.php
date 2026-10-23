@extends('layouts.admin.app')

@section('content')
  {{-- start main content --}}
  <div class="main-wrapper">

    <!-- START: Page Header Banner -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Tambah Pelanggan Baru</h1>
        <p class="page-subtitle">Formulir pendaftaran dan penginputan data pelanggan SaDaBi Donuts.</p>
      </div>
      <nav aria-label="breadcrumb">
        
      </nav>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Form Component Row Grid Layout -->
    
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="card-title mb-1">Input Data Pelanggan</h5>
        <p class="text-muted mb-0">
            Lengkapi informasi pelanggan di bawah ini.
        </p>
    </div>

    <a href="{{ route('pelanggan.index') }}"
       class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
        Kembali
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

          <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf
            
            <div class="row">
              <!-- Nama Depan -->
              <div class="col-md-6 mb-3">
                <label for="first_name" class="form-label-custom">Nama Depan <span class="text-danger">*</span></label>
                <input type="text" name="first_name" id="first_name" class="form-control-custom @error('first_name') is-invalid-custom @enderror" value="{{ old('first_name') }}" required placeholder="Masukkan nama depan">
                @error('first_name')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- Nama Belakang -->
              <div class="col-md-6 mb-3">
                <label for="last_name" class="form-label-custom">Nama Belakang <span class="text-danger">*</span></label>
                <input type="text" name="last_name" id="last_name" class="form-control-custom @error('last_name') is-invalid-custom @enderror" value="{{ old('last_name') }}" required placeholder="Masukkan nama belakang">
                @error('last_name')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- Email -->
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label-custom">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" class="form-control-custom @error('email') is-invalid-custom @enderror" value="{{ old('email') }}" required placeholder="name@example.com">
                @error('email')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- No. Telepon / HP -->
              <div class="col-md-6 mb-3">
                <label for="phone" class="form-label-custom">No. Telepon / HP</label>
                <input type="text" name="phone" id="phone" class="form-control-custom @error('phone') is-invalid-custom @enderror" value="{{ old('phone') }}" placeholder="08123456789">
                @error('phone')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- Tanggal Lahir -->
              <div class="col-md-6 mb-3">
                <label for="birthday" class="form-label-custom">Tanggal Lahir</label>
                <input type="date" name="birthday" id="birthday" class="form-control-custom @error('birthday') is-invalid-custom @enderror" value="{{ old('birthday') }}">
                @error('birthday')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>

              <!-- Jenis Kelamin -->
              <div class="col-md-6 mb-3">
                <label for="gender" class="form-label-custom">Jenis Kelamin</label>
                <select name="gender" id="gender" class="form-select-custom @error('gender') is-invalid-custom @enderror">
                  <option value="">-- Pilih Jenis Kelamin --</option>
                  <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male (Laki-laki)</option>
                  <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female (Perempuan)</option>
                  <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other (Lainnya)</option>
                </select>
                @error('gender')
                  <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="mt-4">
              <button type="submit" class="btn btn-primary me-2">Simpan Pelanggan</button>
              <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
          </form>

        </div>
      </div>
    </div>
    {{-- end main content --}}
    @endsection
