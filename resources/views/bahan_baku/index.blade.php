@extends('layouts.app')

@section('title', 'Data Bahan Baku')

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
            <form method="GET" action="{{ route('bahan-baku.index') }}" class="d-flex gap-2" style="max-width:360px;">
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    class="form-control"
                    placeholder="Cari nama bahan / satuan..."
                >

                <button class="btn btn-outline-secondary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            @if(auth()->user()->isManajer())
                <a href="{{ route('bahan-baku.create') }}" class="btn btn-accent">
                    <i class="bi bi-plus-lg"></i> Tambah Bahan
                </a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Bahan</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end">Satuan</th>
                        <th class="text-end">Stok Min.</th>
                        <th>Status</th>

                        @if(auth()->user()->isManajer())
                            <th class="text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($bahan as $i => $b)
                        <tr>
                            <td>{{ $bahan->firstItem() + $i }}</td>

                            <td class="fw-semibold">
                                {{ $b->nama_bahan }}
                            </td>

                            <td class="text-end">
                                {{ number_format($b->stok, 2) }}
                            </td>

                            <td class="text-end">
                                {{ $b->satuan }}
                            </td>

                            <td class="text-end">
                                {{ number_format($b->stok_minimum, 2) }}
                            </td>

                            <td>
                                @if($b->isStokMenipis())
                                    <span class="badge bg-danger">Menipis</span>
                                @else
                                    <span class="badge bg-success">Aman</span>
                                @endif
                            </td>

                            @if(auth()->user()->isManajer())
                                <td class="text-center">
                                    <a href="{{ route('bahan-baku.edit', $b->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST" action="{{ route('bahan-baku.destroy', $b->id) }}"
                                        class="d-inline"
                                        data-confirm-delete
                                        data-confirm-pesan="Hapus bahan {{ $b->nama_bahan }}? Data tidak bisa dikembalikan.">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isManajer() ? 7 : 6 }}" class="text-center text-muted py-4">
                                Belum ada data bahan baku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bahan->hasPages())
            <div class="pagination-katsukai">
                <div class="pagination-info">
                    Menampilkan {{ $bahan->firstItem() }} sampai {{ $bahan->lastItem() }}
                    dari {{ $bahan->total() }} data
                </div>

                <div class="pagination-links">
                    {{ $bahan->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

@endsection