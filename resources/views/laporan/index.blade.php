@extends('layouts.app')
@section('title', 'Laporan & Analisis')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h5 class="mb-0 fw-semibold">Laporan & Analisis</h5>
        <small class="text-muted">Grafik tren, riwayat transaksi, dan export laporan bulanan</small>
    </div>

    {{-- Tombol Export Bulanan --}}
    <div class="d-flex align-items-end gap-2">
        <form id="formExport" method="GET" class="d-flex align-items-end gap-2">
            <div>
                <label class="form-label small text-muted mb-1">Pilih Bulan</label>
                <select name="bulan" class="form-select form-select-sm" required>
                    @foreach($bulanOptions as $opt)
                        <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" id="btnExportPdf" class="btn btn-sm btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </button>
            <button type="button" id="btnExportExcel" class="btn btn-sm btn-success">
                <i class="bi bi-file-earmark-excel"></i> Excel
            </button>
        </form>
    </div>
</div>

{{-- Tab --}}
<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'grafik' ? 'active fw-semibold' : '' }}"
           href="{{ route('laporan.index', array_merge(request()->except('tab','page'), ['tab' => 'grafik'])) }}">
            <i class="bi bi-graph-up"></i> Ringkasan & Grafik
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'riwayat' ? 'active fw-semibold' : '' }}"
           href="{{ route('laporan.index', array_merge(request()->except('tab','page'), ['tab' => 'riwayat'])) }}">
            <i class="bi bi-clock-history"></i> Riwayat Transaksi
        </a>
    </li>
</ul>

{{-- Filter umum --}}
<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 align-items-end">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Bahan Baku</label>
                <select name="bahan_baku_id" class="form-select">
                    <option value="">Semua Bahan</option>
                    @foreach($bahanList as $b)
                        <option value="{{ $b->id }}" {{ $bahanId == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_bahan }} ({{ $b->satuan }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Dari</label>
                <input type="date" name="dari" value="{{ $dari }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Sampai</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
            </div>

            @if($tab === 'grafik')
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Granularitas</label>
                    <select name="granularitas" class="form-select">
                        <option value="bulanan" {{ $granularitas === 'bulanan' ? 'selected' : '' }}>Per Bulan</option>
                        <option value="harian"  {{ $granularitas === 'harian'  ? 'selected' : '' }}>Per Hari</option>
                    </select>
                </div>
            @else
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Jenis</label>
                    <select name="jenis" class="form-select">
                        <option value="semua"  {{ $jenis === 'semua'  ? 'selected' : '' }}>Semua</option>
                        <option value="masuk"  {{ $jenis === 'masuk'  ? 'selected' : '' }}>Stok Masuk</option>
                        <option value="keluar" {{ $jenis === 'keluar' ? 'selected' : '' }}>Stok Keluar</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">User</label>
                    <select name="user_id" class="form-select">
                        <option value="">Semua User</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ $userId == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-accent flex-fill"><i class="bi bi-funnel"></i> Terapkan</button>
                <a href="{{ route('laporan.index', ['tab' => $tab]) }}" class="btn btn-light">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- ============ TAB GRAFIK ============ --}}
@if($tab === 'grafik')
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card stat-card p-3"><div class="d-flex align-items-center gap-3">
                <div class="icon bg-success-subtle text-success"><i class="bi bi-basket"></i></div>
                <div><div class="text-muted small">Bahan</div>
                <div class="fs-6 fw-bold">{{ $bahanTerpilih->nama_bahan ?? 'Semua Bahan' }}</div></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-3"><div class="d-flex align-items-center gap-3">
                <div class="icon bg-primary-subtle text-primary"><i class="bi bi-box-arrow-in-down"></i></div>
                <div><div class="text-muted small">Total Masuk (Periode)</div>
                <div class="fs-5 fw-bold">{{ rtrim(rtrim(number_format($grafikTotalMasuk,2),'0'),'.') }}</div></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-3"><div class="d-flex align-items-center gap-3">
                <div class="icon bg-warning-subtle text-warning"><i class="bi bi-box-arrow-up"></i></div>
                <div><div class="text-muted small">Total Keluar (Periode)</div>
                <div class="fs-5 fw-bold">{{ rtrim(rtrim(number_format($grafikTotalKeluar,2),'0'),'.') }}</div></div>
            </div></div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card stat-card"><div class="card-body">
                <h6 class="fw-semibold mb-3 small text-muted text-uppercase">Tren Penggunaan</h6>
                <canvas id="chartPenggunaan" height="220"></canvas>
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card stat-card"><div class="card-body">
                <h6 class="fw-semibold mb-3 small text-muted text-uppercase">Masuk vs Keluar</h6>
                <canvas id="chartPerbandingan" height="220"></canvas>
            </div></div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const labels = @json($labels);
        const dataKeluar = @json($dataKeluar);
        const dataMasuk  = @json($dataMasuk);

        new Chart(document.getElementById('chartPenggunaan'), {
            type: 'line',
            data: { labels: labels, datasets: [{
                label: 'Pemakaian', data: dataKeluar,
                borderColor: '#e07b39', backgroundColor: 'rgba(224,123,57,.18)',
                tension: .3, fill: true, pointBackgroundColor: '#e07b39', pointRadius: 4,
            }]},
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });

        new Chart(document.getElementById('chartPerbandingan'), {
            type: 'bar',
            data: { labels: labels, datasets: [
                { label: 'Masuk',  data: dataMasuk,  backgroundColor: '#2e9e5b', borderRadius: 4, maxBarThickness: 32 },
                { label: 'Keluar', data: dataKeluar, backgroundColor: '#e07b39', borderRadius: 4, maxBarThickness: 32 }
            ]},
            options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } }
        });
    </script>
    @endpush
@endif

{{-- ============ TAB RIWAYAT ============ --}}
@if($tab === 'riwayat')
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card stat-card p-3"><div class="d-flex align-items-center gap-3">
                <div class="icon bg-primary-subtle text-primary"><i class="bi bi-box-arrow-in-down"></i></div>
                <div><div class="text-muted small">Total Masuk</div>
                <div class="fs-5 fw-bold">{{ rtrim(rtrim(number_format($riwayatTotalMasuk,2),'0'),'.') }}</div></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-3"><div class="d-flex align-items-center gap-3">
                <div class="icon bg-warning-subtle text-warning"><i class="bi bi-box-arrow-up"></i></div>
                <div><div class="text-muted small">Total Keluar</div>
                <div class="fs-5 fw-bold">{{ rtrim(rtrim(number_format($riwayatTotalKeluar,2),'0'),'.') }}</div></div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-3"><div class="d-flex align-items-center gap-3">
                <div class="icon bg-success-subtle text-success"><i class="bi bi-list-ul"></i></div>
                <div><div class="text-muted small">Total Transaksi</div>
                <div class="fs-5 fw-bold">{{ $totalRows }}</div></div>
            </div></div>
        </div>
    </div>

    <div class="card stat-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th><th>Tanggal</th><th>Jenis</th><th>Bahan</th>
                            <th class="text-end">Jumlah</th><th>Dicatat oleh</th><th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $i => $r)
                        <tr>
                            <td>{{ ($page - 1) * $perPage + $i + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>
                            <td>
                                @if($r->jenis === 'masuk')
                                    <span class="badge bg-primary"><i class="bi bi-arrow-down"></i> Masuk</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="bi bi-arrow-up"></i> Keluar</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $r->bahan }}</td>
                            <td class="text-end">{{ rtrim(rtrim(number_format($r->jumlah,2),'0'),'.') }} {{ $r->satuan }}</td>
                            <td>
                                {{ $r->user }}
                                <span class="badge {{ $r->user_role === 'manajer' ? 'bg-primary' : 'bg-info text-dark' }} small">
                                    {{ ucfirst($r->user_role) }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $r->keterangan }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi sesuai filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @php $totalPages = (int) ceil($totalRows / $perPage); @endphp
            @if($totalPages > 1)
            <nav class="mt-3">
                <ul class="pagination pagination-sm justify-content-center mb-0">
                    @for($p = 1; $p <= $totalPages; $p++)
                        <li class="page-item {{ $p === $page ? 'active' : '' }}">
                            <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $p]) }}">{{ $p }}</a>
                        </li>
                    @endfor
                </ul>
            </nav>
            @endif
        </div>
    </div>
@endif

@push('scripts')
<script>
    document.getElementById('btnExportPdf').addEventListener('click', function () {
        const bulan = document.querySelector('#formExport select[name=bulan]').value;
        window.location.href = "{{ route('laporan.export.pdf') }}?bulan=" + encodeURIComponent(bulan);
    });
    document.getElementById('btnExportExcel').addEventListener('click', function () {
        const bulan = document.querySelector('#formExport select[name=bulan]').value;
        window.location.href = "{{ route('laporan.export.excel') }}?bulan=" + encodeURIComponent(bulan);
    });
</script>
@endpush

@endsection