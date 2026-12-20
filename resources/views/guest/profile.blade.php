@extends('layouts.guest.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h1 class="section-title position-relative text-center mb-5">Profil Saya</h1>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @error('profile_picture')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <div class="bg-light rounded p-4 p-md-5">
                    <p class="text-muted mb-4">Perbarui foto profil Anda (Single File Upload).</p>

                    <div class="row align-items-center">
                        {{-- Foto saat ini + identitas --}}
                        <div class="col-md-4 text-center mb-4 mb-md-0">
                            <img id="previewFoto" src="{{ $user->fotoUrl() }}" alt="Foto {{ $user->name }}"
                                 class="rounded-circle border"
                                 style="width: 160px; height: 160px; object-fit: cover;">
                            <h5 class="mt-3 mb-0">{{ $user->name }}</h5>
                            <div class="text-muted small">{{ $user->email }}</div>
                            <span class="badge badge-secondary mt-1">{{ $user->roleLabel() }}</span>
                        </div>

                        {{-- Form upload --}}
                        <div class="col-md-8">
                            <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="profile_picture">Pilih Foto Baru</label>
                                    <input type="file" name="profile_picture" id="profile_picture"
                                           accept="image/*" class="form-control-file">
                                    <small class="text-muted">Format jpeg, png, jpg, gif, webp. Maksimal 2 MB.</small>
                                </div>
                                <button type="submit" class="btn btn-primary">Upload Foto</button>
                            </form>

                            @if ($user->profile_picture)
                                <form action="{{ route('profile.photo.destroy') }}" method="POST" class="mt-2"
                                      onsubmit="return confirm('Hapus foto profil?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Foto</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Pratinjau foto sebelum diupload
    document.getElementById('profile_picture').addEventListener('change', function () {
        if (this.files && this.files[0]) {
            document.getElementById('previewFoto').src = URL.createObjectURL(this.files[0]);
        }
    });
</script>
@endsection
