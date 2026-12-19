@extends('layouts.admin.app')

@section('content')
<div class="container-fluid">

    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data User</h2>
            <p class="text-muted mb-0">Kelola data user SaDaBi Admin.</p>
        </div>
        <div>
            <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none me-2">Dashboard</a> /
            <span class="text-muted">User</span>
        </div>
    </div>

    {{-- Card Tabel Data --}}
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-circle bg-danger-subtle p-2"></span>
                <h5 class="fw-bold mb-0">Daftar User</h5>
            </div>
            <a href="{{ route('user.create') }}" class="btn btn-pink text-white px-4 py-2 rounded-3" style="background-color: #f77c8e;">
                + Tambah User
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead style="background-color: #fff0f3;">
                    <tr>
                        <th class="py-3 text-muted fs-7">NO.</th>
                        <th class="py-3 text-muted fs-7">FOTO</th>
                        <th class="py-3 text-muted fs-7">NAMA</th>
                        <th class="py-3 text-muted fs-7">EMAIL</th>
                        <th class="py-3 text-muted fs-7">ROLE</th>
                        <th class="py-3 text-muted fs-7 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <img src="{{ $user->fotoUrl() }}" alt="Foto {{ $user->name }}"
                                     class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                            </td>
                            <td class="fw-medium">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">{{ $user->roleLabel() }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-light btn-sm text-secondary me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-subtle btn-sm text-danger" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Data user belum ada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-muted small">
            Total {{ $users->count() }} data user
        </div>
    </div>

</div>
@endsection
