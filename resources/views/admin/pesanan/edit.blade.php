@extends('layouts.admin.app')

@section('title', 'Edit Pesanan')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Pesanan</h1>
            <p class="page-subtitle">Perbarui data pesanan #{{ $pesanan->pesanan_id }}.</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted-green">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('pesanan.index') }}" class="text-decoration-none text-muted-green">Pesanan</a></li>
                <li class="breadcrumb-item active text-main" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-light shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">Ubah Data Pesanan</h5>
                    <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('pesanan.update', $pesanan->pesanan_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.pesanan._form')

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Perbarui Pesanan</button>
                        <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
