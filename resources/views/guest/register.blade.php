@extends('layouts.guest.app')

@section('title', 'Register')

@section('content')
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <h1 class="section-title position-relative text-center mb-5">Register</h1>

                <div class="bg-light rounded p-4 p-md-5">
                    <form action="{{ route('register.process') }}" method="POST" novalidate>
                        @csrf
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Name" autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="Email">
                            @error('email')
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
                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" placeholder="Confirm Password">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block py-2 mt-4">Register</button>
                    </form>
                    <p class="text-center mt-4 mb-0">
                        Sudah punya akun? <a href="{{ route('login') }}" class="text-secondary">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
