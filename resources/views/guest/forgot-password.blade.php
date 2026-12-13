@extends('layouts.guest.app')

@section('title', 'Lupa Password')

@section('content')
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <h1 class="section-title position-relative text-center mb-5">Lupa Password</h1>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="bg-light rounded p-4 p-md-5">
                    <p class="text-muted">Masukkan email akun kamu. Kami akan mengirim link untuk membuat password baru.</p>

                    <form action="{{ route('password.email') }}" method="POST" novalidate>
                        @csrf
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="Email" autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-block py-2 mt-4">Kirim Link Reset</button>
                    </form>

                    <p class="text-center mt-4 mb-0">
                        <a href="{{ route('login') }}" class="text-secondary">Kembali ke Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
