<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Prediksi;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PrediksiController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // KAPTEN: tampilan ringkasan
        if ($user->isKapten()) {
            $bahan = BahanBaku::orderBy('nama_bahan')->get()->map(function ($b) {
                $b->prediksi_terakhir = Prediksi::where('bahan_baku_id', $b->id)
                    ->orderByDesc('id')
                    ->first();
                return $b;
            });
            return view('prediksi.ringkasan', compact('bahan'));
        }

        // MANAJER: form perhitungan
        $bahan = BahanBaku::orderBy('nama_bahan')->get();

        $bahanId = $request->input('bahan_baku_id');
        $periode = $request->input('periode', 'bulanan');
        $n       = (int) $request->input('n', 3);

        // Target dibangun dari Bulan + Tahun (+ Minggu ke- jika mingguan)
        $bulan    = (int) $request->input('bulan', Carbon::now()->addMonth()->month);
        $tahun    = (int) $request->input('tahun', Carbon::now()->addMonth()->year);
        $mingguKe = max(1, min(5, (int) $request->input('minggu_ke', 1)));

        if ($periode === 'mingguan') {
            // Minggu ke-1 = minggu yang memuat tanggal 1 bulan tsb
            $target = Carbon::create($tahun, $bulan, 1)
                ->addWeeks($mingguKe - 1)
                ->startOfWeek()
                ->toDateString();
        } else {
            $target = sprintf('%04d-%02d', $tahun, $bulan);
        }

        $hasil = null;
        if ($bahanId) {
            $bahanTerpilih = BahanBaku::find($bahanId);
            if ($bahanTerpilih) {
                $hasil = $this->hitungMovingAverage($bahanTerpilih, $periode, $n, $target);
            }
        }

        return view('prediksi.index', compact(
            'bahan', 'bahanId', 'periode', 'n',
            'bulan', 'tahun', 'mingguKe', 'target', 'hasil'
        ));
    }

    protected function hitungMovingAverage(BahanBaku $bahan, string $periode, int $n, string $target): array
    {
        // Tentukan titik acuan: AWAL periode target
        if ($periode === 'mingguan') {
            $acuan = Carbon::parse($target)->startOfWeek();
            $labelNext = 'Minggu ' . $acuan->format('d M Y');
        } else {
            $acuan = Carbon::parse($target)->startOfMonth();
            $labelNext = $acuan->translatedFormat('M Y');
        }

        // Ambil n periode SEBELUM target
        $labels = [];
        $totals = [];

        for ($i = $n; $i >= 1; $i--) {
            if ($periode === 'mingguan') {
                $start = $acuan->copy()->subWeeks($i)->startOfWeek();
                $end   = $start->copy()->endOfWeek();
                $label = 'Minggu ' . $start->format('d M');
            } else {
                $start = $acuan->copy()->subMonths($i)->startOfMonth();
                $end   = $start->copy()->endOfMonth();
                $label = $start->translatedFormat('M Y');
            }

            $total = StokKeluar::where('bahan_baku_id', $bahan->id)
                ->whereBetween('tanggal_keluar', [$start->toDateString(), $end->toDateString()])
                ->sum('jumlah');

            $labels[] = $label;
            $totals[] = (float) $total;
        }

        $periodeBerisi = collect($totals)->filter(fn($v) => $v > 0)->count();

        if ($periodeBerisi < $n) {
            return [
                'status'  => 'tidak_cukup',
                'message' => "Dibutuhkan {$n} periode dengan transaksi sebelum {$labelNext}, tersedia hanya {$periodeBerisi}.",
                'labels'  => $labels,
                'totals'  => $totals,
            ];
        }

        $ma = array_sum($totals) / $n;

        // Cek uji akurasi (jika target di masa lalu dan punya data)
        $uji = null;
        $targetStart = $acuan->copy();
        $targetEnd   = $periode === 'mingguan' ? $acuan->copy()->endOfWeek() : $acuan->copy()->endOfMonth();
        $now = Carbon::now();

        if ($targetEnd->lt($now)) {
            $aktual = (float) StokKeluar::where('bahan_baku_id', $bahan->id)
                ->whereBetween('tanggal_keluar', [$targetStart->toDateString(), $targetEnd->toDateString()])
                ->sum('jumlah');

            if ($aktual > 0) {
                $selisih = $ma - $aktual;
                $errorPct = abs($selisih) / $aktual * 100;
                $uji = [
                    'aktual'    => $aktual,
                    'selisih'   => round($selisih, 2),
                    'error_pct' => round($errorPct, 2),
                ];
            }
        }

        // Simpan arsip
        Prediksi::create([
            'bahan_baku_id'    => $bahan->id,
            'periode'          => $periode . ' n=' . $n . ' target=' . $target,
            'hasil_prediksi'   => round($ma, 2),
            'tanggal_prediksi' => now()->toDateString(),
        ]);

        return [
            'status'             => 'ok',
            'bahan'              => $bahan,
            'labels'             => $labels,
            'totals'             => $totals,
            'ma'                 => round($ma, 2),
            'periode_berikutnya' => $labelNext,
            'rumus_teks'         => '(' . implode(' + ', $totals) . ') / ' . $n . ' = ' . round($ma, 2),
            'uji'                => $uji,
        ];
    }
}