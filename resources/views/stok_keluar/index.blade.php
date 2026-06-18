@extends('layouts.app')
@section('title', 'Stok Keluar')

@section('content')

@if(auth()->user()->isManajer())
    {{-- ========== TAMPILAN MANAJER (riwayat lengkap) ========== --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-semibold mb-0">Riwayat Stok Keluar</h5>
            <small class="text-muted">Aktivitas 7 hari terakhir</small>
        </div>
        <small class="text-muted">{{ $stokKeluar->total() }} transaksi</small>
    </div>

    {{-- Kartu pencarian --}}
    <div class="card mb-3 p-3">
        <form method="GET" action="{{ route('stok-keluar.index') }}" class="d-flex gap-2 flex-wrap">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="q" class="form-control"
                       placeholder="Cari nama bahan..." value="{{ $q ?? '' }}">
            </div>
            <button type="submit" class="btn btn-outline-secondary">
                <i class="bi bi-funnel"></i> Cari
            </button>
            @if(!empty($q))
                <a href="{{ route('stok-keluar.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>
    </div>

    {{-- Kartu tabel --}}
    <div class="card card-table">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 56px;">#</th>
                        <th>Tanggal</th>
                        <th>Bahan</th>
                        <th class="text-end">Jumlah</th>
                        <th>Keterangan</th>
                        <th>Dicatat oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokKeluar as $i => $row)
                    <tr>
                        <td class="text-muted">{{ $stokKeluar->firstItem() + $i }}</td>
                        <td>{{ \Carbon\Carbon::parse($row->tanggal_keluar)->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $row->bahanBaku->nama_bahan ?? '-' }}</td>
                        <td class="text-end">
                            {{ rtrim(rtrim(number_format($row->jumlah, 2), '0'), '.') }}
                            {{ $row->bahanBaku->satuan ?? '' }}
                        </td>
                        <td>{{ $row->keterangan ?: '-' }}</td>
                        <td>{{ $row->user->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            @if(!empty($q))
                                Tidak ada transaksi cocok dengan "{{ $q }}" dalam 7 hari terakhir.
                            @else
                                Belum ada transaksi dalam 7 hari terakhir.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(method_exists($stokKeluar, 'links'))
        <div class="mt-3">{{ $stokKeluar->links() }}</div>
    @endif

@else
    {{-- ========== TAMPILAN KAPTEN (daftar bahan + tombol aksi cepat) ========== --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-semibold mb-0">Stok Keluar — Catat Cepat</h5>
            <small class="text-muted">Klik tombol di samping bahan untuk mencatat pemakaian</small>
        </div>
    </div>

    <div class="card stat-card mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Bahan</th>
                            <th>Satuan</th>
                            <th class="text-end">Stok Tersedia</th>
                            <th class="text-center" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bahanList as $i => $bahan)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $bahan->nama_bahan }}</td>
                            <td>{{ $bahan->satuan }}</td>
                            <td class="text-end">
                                {{ rtrim(rtrim(number_format($bahan->stok, 2), '0'), '.') }}
                                {{ $bahan->satuan }}
                                @if($bahan->stok <= $bahan->stok_minimum)
                                    <span class="badge bg-danger ms-1">menipis</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($bahan->stok > 0)
                                    <button type="button" class="btn btn-sm btn-warning text-dark"
                                            data-bs-toggle="modal" data-bs-target="#modalKeluar"
                                            data-bahan-id="{{ $bahan->id }}"
                                            data-bahan-nama="{{ $bahan->nama_bahan }}"
                                            data-bahan-satuan="{{ $bahan->satuan }}"
                                            data-bahan-stok="{{ $bahan->stok }}">
                                        <i class="bi bi-dash-lg"></i> Catat Keluar
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-light" disabled
                                            title="Stok kosong, tidak bisa keluar">
                                        Stok kosong
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada bahan baku.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="card stat-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-semibold mb-0">
                    <i class="bi bi-clock-history"></i> Aktivitas Terbaru
                </h6>
                <small class="text-muted">{{ $aktivitasTerbaru->count() }} transaksi terakhir</small>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Bahan</th>
                            <th class="text-end">Jumlah</th>
                            <th>Keterangan</th>
                            <th class="text-center" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aktivitasTerbaru as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal_keluar)->format('d/m/Y') }}</td>
                            <td class="fw-semibold">{{ $row->bahanBaku->nama_bahan ?? '-' }}</td>
                            <td class="text-end text-warning">
                                −{{ rtrim(rtrim(number_format($row->jumlah, 2), '0'), '.') }}
                                {{ $row->bahanBaku->satuan ?? '' }}
                            </td>
                            <td class="small text-muted">{{ $row->keterangan ?: '-' }}</td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('stok-keluar.destroy', $row->id) }}"
                                    class="d-inline" data-confirm-delete
                                    data-confirm-pesan="Hapus transaksi ini? Stok bahan akan dikembalikan otomatis.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL: Form Catat Stok Keluar --}}
    <div class="modal fade" id="modalKeluar" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('stok-keluar.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h6 class="modal-title fw-semibold">
                            <i class="bi bi-box-arrow-up text-warning"></i>
                            Catat Stok Keluar
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="bahan_baku_id" id="modal-bahan-id-k">

                        <div class="mb-3 p-3 bg-light rounded">
                            <div class="text-muted small">Bahan yang dipilih</div>
                            <div class="fw-bold fs-5" id="modal-bahan-nama-k">-</div>
                            <div class="small">Stok tersedia: <strong id="modal-bahan-stok-k">-</strong></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Keluar *</label>
                            <div class="input-group">
                                <input type="number" name="jumlah" id="modal-jumlah-k" class="form-control"
                                       step="0.01" min="0.01" required autofocus>
                                <span class="input-group-text" id="modal-bahan-satuan-k">-</span>
                            </div>
                            <small class="text-muted">Tidak boleh melebihi stok tersedia</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Keluar *</label>
                            <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-2">
                            <label class="form-label">Keterangan <small class="text-muted">(opsional)</small></label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Untuk menu apa, dll">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-dark">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const modalKeluar = document.getElementById('modalKeluar');
        modalKeluar.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            const stok = parseFloat(btn.getAttribute('data-bahan-stok'));
            const satuan = btn.getAttribute('data-bahan-satuan');

            document.getElementById('modal-bahan-id-k').value         = btn.getAttribute('data-bahan-id');
            document.getElementById('modal-bahan-nama-k').textContent = btn.getAttribute('data-bahan-nama');
            document.getElementById('modal-bahan-satuan-k').textContent = satuan;
            document.getElementById('modal-bahan-stok-k').textContent =
                (stok % 1 === 0 ? stok : stok.toFixed(2).replace(/\.?0+$/, '')) + ' ' + satuan;

            // Set max input agar tidak bisa melebihi stok
            document.getElementById('modal-jumlah-k').setAttribute('max', stok);
        });
    </script>
    @endpush
@endif

@endsection 