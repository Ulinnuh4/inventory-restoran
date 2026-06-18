@extends('layouts.app')
@section('title', 'Prediksi Kebutuhan Bahan')

@section('content')

{{-- Header halaman + tombol bantuan --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-semibold">Hitung Prediksi</h5>
        <small class="text-muted">Moving Average — perkiraan kebutuhan periode berikutnya</small>
    </div>
    <button class="btn btn-sm btn-link text-muted text-decoration-none p-0"
            data-bs-toggle="modal" data-bs-target="#modalBantuan">
        <i class="bi bi-question-circle"></i> Bantuan
    </button>
</div>

{{-- Form perhitungan --}}
<div class="card stat-card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('prediksi.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">
                    Bahan Baku
                    <i class="bi bi-question-circle small ms-1"
                       data-bs-toggle="tooltip"
                       title="Bahan yang akan diprediksi kebutuhannya."></i>
                </label>
                <select name="bahan_baku_id" class="form-select" required>
                    <option value="">-- Pilih Bahan --</option>
                    @foreach($bahan as $b)
                        <option value="{{ $b->id }}" {{ $bahanId == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_bahan }} ({{ $b->satuan }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">
                    Periode
                    <i class="bi bi-question-circle small ms-1"
                       data-bs-toggle="tooltip"
                       title="Bulanan: bahan stabil (beras, minyak). Mingguan: bahan cepat habis (sayur, daging segar)."></i>
                </label>
                <select name="periode" class="form-select" onchange="this.form.submit()">
                    <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="mingguan" {{ $periode === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                </select>
            </div>
            <div class="col-md-2" id="grup-bulan">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ $bulan === $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2" id="grup-minggu-ke" style="display: none;">
                <label class="form-label">Minggu ke</label>
                <select name="minggu_ke" class="form-select">
                    @foreach(range(1, 5) as $w)
                    <option value="{{ $w }}" {{ $mingguKe === $w ? 'selected' : '' }}>
                        {{ $w }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2" id="grup-tahun">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                    @foreach(range(now()->year - 1, now()->year + 1) as $y)
                    <option value="{{ $y }}" {{ $tahun === $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label small text-muted mb-1">
                    n
                    <i class="bi bi-question-circle small ms-1"
                       data-bs-toggle="tooltip"
                       title="Banyaknya periode terakhir yang dirata-rata. n kecil = responsif. n besar = halus."></i>
                </label>
                <select name="n" class="form-select">
                    @foreach([3,4,5,6] as $opt)
                        <option value="{{ $opt }}" {{ $n == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-accent w-100">
                    <i class="bi bi-play-fill"></i> Hitung Prediksi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Area hasil --}}
@if($hasil)
    @if($hasil['status'] === 'tidak_cukup')
        <div class="alert alert-warning d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle fs-5"></i>
            <div>
                <div class="fw-semibold">Data belum cukup untuk menghitung.</div>
                <div class="small">{{ $hasil['message'] }}</div>
                <div class="small mt-1 text-muted">
                    Saran: kurangi nilai <strong>n</strong>, atau tambahkan transaksi stok keluar
                    di periode-periode sebelumnya.
                </div>
            </div>
        </div>
    @else
        <div class="row g-3">
            <div class="col-md-5">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Prediksi untuk</div>
                        <div class="fw-semibold">{{ $hasil['bahan']->nama_bahan }} — {{ $hasil['periode_berikutnya'] }}</div>

                        <div class="my-3 text-center py-3" style="background: rgba(224,123,57,.08); border-radius: 12px;">
                            <div class="text-muted small">Hasil Moving Average</div>
                            <div class="display-5 fw-bold" style="color: var(--accent);">
                                {{ rtrim(rtrim(number_format($hasil['ma'],2),'0'),'.') }}
                            </div>
                            <div class="text-muted small">{{ $hasil['bahan']->satuan }}</div>
                        </div>

                        <div class="small text-muted">
                            <strong>Perhitungan:</strong><br>
                            MA = {{ $hasil['rumus_teks'] }}
                        </div>

                        @if(!empty($hasil['uji']))
                        <div class="border-top pt-3 mt-3">
                            <div class="small fw-semibold mb-2">
                                <i class="bi bi-clipboard-check text-success"></i> Uji Akurasi
                            </div>
                            <div class="small">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Pemakaian aktual:</span>
                                    <span class="fw-semibold">
                                        {{ rtrim(rtrim(number_format($hasil['uji']['aktual'],2),'0'),'.') }}
                                        {{ $hasil['bahan']->satuan }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Selisih (prediksi − aktual):</span>
                                    <span class="fw-semibold">{{ $hasil['uji']['selisih'] }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Error (%):</span>
                                    <span class="fw-semibold {{ $hasil['uji']['error_pct'] < 20 ? 'text-success' : 'text-danger' }}">
                                        {{ $hasil['uji']['error_pct'] }}%
                                    </span>
                                </div>
                            </div>
                            <div class="text-muted small mt-1" style="font-style: italic;">
                                Periode ini sudah berlalu. Sistem membandingkan prediksi dengan pemakaian sebenarnya.
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3 small text-muted text-uppercase">
                            Data Historis vs Prediksi
                        </h6>
                        <canvas id="chartPrediksi" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        @php
            $chartLabels   = array_merge($hasil['labels'], [$hasil['periode_berikutnya']]);
            $chartHistoris = array_merge($hasil['totals'], [null]);
            $chartPrediksi = array_merge(array_fill(0, count($hasil['totals']), null), [$hasil['ma']]);
        @endphp

        @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            const labels   = @json($chartLabels);
            const historis = @json($chartHistoris);
            const prediksi = @json($chartPrediksi);

            new Chart(document.getElementById('chartPrediksi'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Historis', data: historis, backgroundColor: '#2e9e5b', borderRadius: 6, maxBarThickness: 50 },
                        { label: 'Prediksi', data: prediksi, backgroundColor: '#e07b39', borderRadius: 6, maxBarThickness: 50 }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        </script>
        @endpush
    @endif
@endif

{{-- Modal Bantuan --}}
<div class="modal fade" id="modalBantuan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-semibold">
                    <i class="bi bi-info-circle" style="color: var(--accent);"></i>
                    Tentang Moving Average
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">
                    Sistem memperkirakan kebutuhan bahan baku periode berikutnya dari
                    rata-rata pemakaian beberapa periode sebelumnya. Hasilnya membantu
                    menentukan kapan dan berapa banyak yang perlu dipesan.
                </p>

                <div class="bg-light rounded p-3 text-center my-3">
                    <code style="font-size: 1.05rem;">MA = (X₁ + X₂ + ... + Xₙ) ÷ n</code>
                </div>

                <div class="small">
                    <p class="mb-2"><strong>Contoh:</strong>
                    pemakaian Daging Ayam 3 bulan terakhir = 8, 10, 12 kg →
                    Prediksi bulan berikutnya = <strong>(8+10+12) ÷ 3 = 10 kg</strong>.</p>

                    <p class="mb-2"><strong>Tips:</strong></p>
                    <ul class="mb-0 ps-3 text-muted">
                        <li>Pilih <strong>Periode</strong> Bulanan untuk bahan stabil, Mingguan untuk bahan cepat habis.</li>
                        <li><strong>n kecil</strong> (3) = prediksi responsif terhadap perubahan tren.</li>
                        <li><strong>n besar</strong> (5–6) = prediksi lebih halus & stabil.</li>
                        <li>Pilih <strong>Target Prediksi</strong> di masa lalu untuk menguji akurasi metode — sistem otomatis membandingkan prediksi dengan pemakaian aktual.</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el);
        });
    });

    const periodeSelect = document.querySelector('select[name="periode"]');

    function togglePeriodeTarget() {
        const isMingguan = periodeSelect.value === 'mingguan';
        document.getElementById('grup-minggu-ke').style.display = isMingguan ? '' : 'none';
    }

    periodeSelect.addEventListener('change', togglePeriodeTarget);
    togglePeriodeTarget();
</script>
@endpush

@endsection