@extends('layouts.guest.app')

@section('title', 'Login')

@section('content')
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <h1 class="section-title position-relative text-center mb-5">Login</h1>

                {{-- Alert jika registrasi berhasil --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                {{-- Alert jika login gagal --}}
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="bg-light rounded p-4 p-md-5">
                    <form action="{{ route('login.process') }}" method="POST" novalidate>
                        @csrf
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username"
                                class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username') }}" placeholder="Username" autofocus>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-right">
                            <a href="{{ route('password.request') }}" class="text-secondary small">Lupa password?</a>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block py-2 mt-3">Login</button>
                    </form>

                    {{-- Login dengan Google --}}
                    <div class="text-center text-muted my-3">atau</div>
                    <a href="{{ route('redirect.google') }}" class="btn btn-secondary w-100 btn-block">
                        Login with Google
                    </a>
                    
                    <p class="text-center mt-4 mb-0">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-secondary">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
