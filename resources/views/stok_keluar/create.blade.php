@extends('layouts.app')
@section('title', 'Input Stok Keluar')

@section('content')
<div class="card stat-card">
    <div class="card-body">
        <h6 class="fw-semibold mb-3">Form Input Stok Keluar (Pemakaian Bahan)</h6>

        @if($bahan->isEmpty())
            <div class="alert alert-warning">Belum ada data bahan baku.</div>
        @else
        <form method="POST" action="{{ route('stok-keluar.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Bahan Baku</label>
                    <select name="bahan_baku_id" class="form-select" required>
                        <option value="">-- Pilih Bahan --</option>
                        @foreach($bahan as $b)
                            <option value="{{ $b->id }}" {{ old('bahan_baku_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_bahan }} ({{ $b->satuan }}) — stok tersedia:
                                {{ rtrim(rtrim(number_format($b->stok, 2), '0'), '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jumlah Keluar</label>
                    <input type="number" name="jumlah" class="form-control" min="0.01" step="0.01"
                           value="{{ old('jumlah') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" class="form-control"
                           value="{{ old('tanggal_keluar', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Keterangan <small class="text-muted">(opsional)</small></label>
                    <input type="text" name="keterangan" class="form-control"
                           placeholder="mis. untuk menu katsu" value="{{ old('keterangan') }}">
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Simpan</button>
                <a href="{{ route('stok-keluar.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
        @endif
    </div>
</div>
@endsection