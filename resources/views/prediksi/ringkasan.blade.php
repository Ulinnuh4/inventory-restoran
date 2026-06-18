@extends('layouts.app')
@section('title', 'Ringkasan Prediksi Kebutuhan')

@section('content')

<div class="alert alert-light border d-flex align-items-start gap-2 mb-3">
    <i class="bi bi-info-circle text-success fs-5"></i>
    <div>
        <div class="fw-semibold">Ringkasan Prediksi</div>
        <div class="small text-muted">
            Berikut perkiraan kebutuhan bahan baku berdasarkan perhitungan terakhir.
            Bandingkan dengan stok saat ini untuk mengetahui bahan yang perlu segera dipesan.
        </div>
    </div>
</div>

<div class="card stat-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Bahan Baku</th>
                        <th class="text-end">Stok Saat Ini</th>
                        <th class="text-end">Prediksi Kebutuhan</th>
                        <th>Periode Prediksi</th>
                        <th>Dihitung Pada</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bahan as $b)
                        @php
                            $prediksi = $b->prediksi_terakhir;

                            $stok = rtrim(rtrim(number_format($b->stok, 2), '0'), '.');

                            $periodeText = '-';

                            if ($prediksi) {
                                $periodeRaw = strtolower($prediksi->periode ?? '');

                                /*
                                    Ambil target prediksi.
                                    Prioritas:
                                    1. Kolom target
                                    2. Jika periode masih berbentuk "bulanan n=3 target=2026-07"
                                */
                                $targetRaw = $prediksi->target ?? null;

                                if (!$targetRaw && preg_match('/target=([0-9]{4}-[0-9]{2}(?:-[0-9]{2})?)/', $periodeRaw, $match)) {
                                    $targetRaw = $match[1];
                                }

                                if ($targetRaw) {
                                    $targetDate = \Carbon\Carbon::parse($targetRaw)->locale('id');

                                    if (str_contains($periodeRaw, 'bulanan')) {
                                        $periodeText = $targetDate->translatedFormat('F Y');
                                    } elseif (str_contains($periodeRaw, 'mingguan')) {
                                        $mingguKe = ceil($targetDate->day / 7);
                                        $periodeText = $targetDate->translatedFormat('F') . ' Minggu ke-' . $mingguKe . ' ' . $targetDate->format('Y');
                                    } else {
                                        $periodeText = $targetDate->translatedFormat('d F Y');
                                    }
                                } else {
                                    $periodeText = ucfirst($prediksi->periode ?? '-');
                                }
                            }
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $b->nama_bahan }}
                            </td>

                            <td class="text-end">
                                {{ $stok }} {{ $b->satuan }}
                            </td>

                            <td class="text-end">
                                @if($prediksi)
                                    <span class="fw-semibold" style="color: var(--accent);">
                                        {{ rtrim(rtrim(number_format($prediksi->hasil_prediksi, 2), '0'), '.') }}
                                        {{ $b->satuan }}
                                    </span>
                                @else
                                    <span class="text-muted small">belum ada</span>
                                @endif
                            </td>

                            <td>
                                {{ $periodeText }}
                            </td>

                            <td>
                                @if($prediksi)
                                    {{ \Carbon\Carbon::parse($prediksi->tanggal_prediksi)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($prediksi && $b->stok < $prediksi->hasil_prediksi)
                                    <span class="badge bg-danger">Perlu restok</span>
                                @elseif($prediksi)
                                    <span class="badge bg-success">Stok cukup</span>
                                @else
                                    <span class="badge bg-secondary">Belum diprediksi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada bahan baku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="small text-muted mt-2">
            <i class="bi bi-info-circle"></i>
            Prediksi dihitung menggunakan metode Moving Average.
        </div>
    </div>
</div>

@endsection