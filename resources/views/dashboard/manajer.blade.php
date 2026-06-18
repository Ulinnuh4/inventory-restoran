@extends('layouts.app')
@section('title', 'Dashboard Manajer')

@section('content')
@php($s = $stats)

{{-- Dua kartu statistik kunci --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="icon bg-success-subtle text-success">
                    <i class="bi bi-basket"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Bahan Baku</div>
                    <div class="fs-4 fw-bold">{{ $s['totalBahan'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="icon bg-danger-subtle text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="text-muted small">Stok Menipis</div>
                    <div class="fs-4 fw-bold">{{ $s['jumlahMenipis'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Dua panel daftar bahan hari ini (klikable) --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <a href="{{ route('stok-masuk.index') }}"
           class="card stat-card p-4 h-100 text-decoration-none text-dark"
           style="transition: all .15s;">
            <h6 class="fw-semibold mb-3 d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-box-arrow-in-down text-primary"></i>
                    Bahan Masuk Hari Ini
                </span>
                <span class="badge bg-primary-subtle text-primary">
                    {{ $s['jumlahMasukHariIni'] }} transaksi
                </span>
            </h6>

            @forelse($s['bahanMasukHariIni'] as $row)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span class="fw-semibold">{{ $row->nama_bahan }}</span>
                    <span>
                        {{ rtrim(rtrim(number_format($row->total, 2), '0'), '.') }}
                        {{ $row->satuan }}
                    </span>
                </div>
            @empty
                <p class="text-muted small mb-0 py-3 text-center">
                    Belum ada pemasukan hari ini.
                </p>
            @endforelse

            <div class="d-flex justify-content-between mt-3 pt-2 small text-muted">
                <span>{{ \Carbon\Carbon::today()->translatedFormat('d F Y') }}</span>
                <span>Lihat semua <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>

    <div class="col-lg-6">
        <a href="{{ route('stok-keluar.index') }}"
           class="card stat-card p-4 h-100 text-decoration-none text-dark"
           style="transition: all .15s;">
            <h6 class="fw-semibold mb-3 d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-box-arrow-up text-warning"></i>
                    Bahan Keluar Hari Ini
                </span>
                <span class="badge bg-warning-subtle text-warning">
                    {{ $s['jumlahKeluarHariIni'] }} transaksi
                </span>
            </h6>

            @forelse($s['bahanKeluarHariIni'] as $row)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span class="fw-semibold">{{ $row->nama_bahan }}</span>
                    <span>
                        {{ rtrim(rtrim(number_format($row->total, 2), '0'), '.') }}
                        {{ $row->satuan }}
                    </span>
                </div>
            @empty
                <p class="text-muted small mb-0 py-3 text-center">
                    Belum ada pemakaian hari ini.
                </p>
            @endforelse

            <div class="d-flex justify-content-between mt-3 pt-2 small text-muted">
                <span>{{ \Carbon\Carbon::today()->translatedFormat('d F Y') }}</span>
                <span>Lihat semua <i class="bi bi-arrow-right"></i></span>
            </div>
        </a>
    </div>
</div>

{{-- Grafik + panel restok --}}
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card stat-card p-4">
            @include('partials.grafik-penggunaan')
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card stat-card p-4">
            <h6 class="fw-semibold mb-3">Bahan Perlu Restok</h6>
            @forelse($s['bahanMenipis'] as $b)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $b->nama_bahan }}</span>
                    <span class="badge bg-danger">
                        {{ rtrim(rtrim(number_format($b->stok, 2), '0'), '.') }} {{ $b->satuan }}
                    </span>
                </div>
            @empty
                <p class="text-muted small mb-0">Semua stok dalam kondisi aman.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection