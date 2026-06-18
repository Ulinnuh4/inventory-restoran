@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card stat-card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <form method="GET" action="{{ route('users.index') }}" class="d-flex gap-2" style="max-width:360px;">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ $search ?? '' }}"
                    class="form-control" 
                    placeholder="Cari nama / email..."
                >

                <button class="btn btn-outline-secondary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <a href="{{ route('users.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-lg"></i> Tambah User
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $i => $u)
                        <tr>
                            <td>{{ $users->firstItem() + $i }}</td>

                            <td class="fw-semibold">
                                {{ $u->name }}

                                @if($u->id === auth()->id())
                                    <span class="badge bg-secondary">Anda</span>
                                @endif
                            </td>

                            <td>{{ $u->email }}</td>

                            <td>
                                @if($u->role === 'manajer')
                                    <span class="badge bg-primary">Manajer</span>
                                @else
                                    <span class="badge bg-info text-dark">Kapten Dapur</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('users.edit', $u->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                @if($u->id !== auth()->id())
                                    <form 
                                        action="{{ route('users.destroy', $u->id) }}" 
                                        method="POST" 
                                        class="d-inline"
                                        data-confirm-delete
                                        data-confirm-pesan="Yakin ingin menghapus user ini? Data yang dihapus tidak bisa dikembalikan.">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada user.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>

@endsection