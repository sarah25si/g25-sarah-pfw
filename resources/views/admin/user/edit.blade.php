@extends('layouts.admin.app')

@section('content')
<div class="container-fluid">

    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit User</h2>
            <p class="text-muted mb-0">Form untuk memperbarui data user.</p>
        </div>
        <div>
            <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none me-1">Dashboard</a> /
            <a href="{{ route('user.index') }}" class="text-muted text-decoration-none me-1">User</a> /
            <span class="text-muted">Edit User</span>
        </div>
    </div>

    {{-- Card Form Edit --}}
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <form action="{{ route('user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                {{-- Kolom Kiri: Name & Email --}}
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" id="name"
                           class="form-control rounded-3 @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label fw-semibold">
                        Password <small class="text-muted fw-normal">(Kosongkan jika tidak diubah)</small>
                    </label>
                    <input type="password" name="password" id="password"
                           class="form-control rounded-3 @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" id="email"
                           class="form-control rounded-3 @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control rounded-3">
                </div>

                <div class="col-md-6 mb-3">
                    @php($akunSendiri = auth()->id() === $user->id)
                    <label for="role" class="form-label fw-semibold">
                        Role
                        @if ($akunSendiri)
                            <small class="text-muted fw-normal">(Role akun yang sedang login tidak bisa diubah)</small>
                        @endif
                    </label>
                    <select name="role" id="role"
                            class="form-select rounded-3 @error('role') is-invalid @enderror"
                            @disabled($akunSendiri)>
                        <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(old('role', $user->role) === \App\Models\User::ROLE_ADMIN)>Admin</option>
                        <option value="{{ \App\Models\User::ROLE_PELANGGAN }}" @selected(old('role', $user->role) === \App\Models\User::ROLE_PELANGGAN)>Pelanggan</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- Tombol Aksi --}}
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn text-white px-4 rounded-3" style="background-color: #384554;">
                    Update
                </button>
                <a href="{{ route('user.index') }}" class="btn btn-light border px-4 rounded-3">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
