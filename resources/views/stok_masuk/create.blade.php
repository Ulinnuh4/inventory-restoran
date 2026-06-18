@extends('layouts.app')
@section('title', 'Input Stok Masuk')

@section('content')
<div class="card stat-card">
    <div class="card-body">
        <h6 class="fw-semibold mb-3">Form Input Stok Masuk</h6>

        @if($bahan->isEmpty())
            <div class="alert alert-warning">
                Belum ada data bahan baku. Tambahkan bahan baku terlebih dahulu.
            </div>
        @else
        <form method="POST" action="{{ route('stok-masuk.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Bahan Baku</label>
                    <select name="bahan_baku_id" class="form-select" required>
                        <option value="">-- Pilih Bahan --</option>
                        @foreach($bahan as $b)
                            <option value="{{ $b->id }}" {{ old('bahan_baku_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_bahan }} ({{ $b->satuan }}) — stok saat ini:
                                {{ rtrim(rtrim(number_format($b->stok, 2), '0'), '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jumlah Masuk</label>
                    <input type="number" name="jumlah" class="form-control" min="0.01" step="0.01"
                           value="{{ old('jumlah') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                           value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Supplier <small class="text-muted">(opsional)</small></label>
                    <input type="text" name="supplier" class="form-control"
                           value="{{ old('supplier') }}">
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Simpan</button>
                <a href="{{ route('stok-masuk.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
        @endif
    </div>
</div>
@endsection