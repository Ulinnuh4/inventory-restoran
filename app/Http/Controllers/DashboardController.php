<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        //Kartu statistik
        $totalBahan  = BahanBaku::count();
        $bahanMenipis  = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->get();
        $jumlahMenipis = $bahanMenipis->count();

        // Grafik BULANAN: 6 bulan terakhir 
        $labelsBulan = [];
        $dataBulan   = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $labelsBulan[] = $bulan->translatedFormat('M Y');
            $dataBulan[]   = (float) StokKeluar::whereYear('tanggal_keluar', $bulan->year)
                ->whereMonth('tanggal_keluar', $bulan->month)
                ->sum('jumlah');
        }

        // Grafik HARIAN: 7 hari terakhir
        $labelsHari = [];
        $dataHari   = [];
        for ($i = 6; $i >= 0; $i--) {
            $hari = Carbon::now()->subDays($i);
            $labelsHari[] = $hari->translatedFormat('d M');
            $dataHari[]   = (float) StokKeluar::whereDate('tanggal_keluar', $hari->toDateString())
                ->sum('jumlah');
        }

        $chart = [
            'bulanan' => ['labels' => $labelsBulan, 'data' => $dataBulan],
            'harian'  => ['labels' => $labelsHari,  'data' => $dataHari],
        ];

        $hariIni = Carbon::today()->toDateString();
        $bahanMasukHariIni = \App\Models\StokMasuk::with('bahanBaku')
            ->whereDate('tanggal_masuk', $hariIni)
            ->get()
            ->groupBy('bahan_baku_id')
            ->map(function ($items) {
                $first = $items->first();
                return (object) [
                    'nama_bahan' => $first->bahanBaku->nama_bahan ?? '-',
                    'satuan'     => $first->bahanBaku->satuan ?? '',
                    'total'      => $items->sum('jumlah'),
                ];
            })
            ->values();

        $bahanKeluarHariIni = \App\Models\StokKeluar::with('bahanBaku')
            ->whereDate('tanggal_keluar', $hariIni)
            ->get()
            ->groupBy('bahan_baku_id')
            ->map(function ($items) {
                $first = $items->first();
                return (object) [
                    'nama_bahan' => $first->bahanBaku->nama_bahan ?? '-',
                    'satuan'     => $first->bahanBaku->satuan ?? '',
                    'total'      => $items->sum('jumlah'),
                ];
            })
            ->values();

        // Hitungan transaksi (untuk badge di panel)
        $jumlahMasukHariIni  = \App\Models\StokMasuk::whereDate('tanggal_masuk', $hariIni)->count();
        $jumlahKeluarHariIni = \App\Models\StokKeluar::whereDate('tanggal_keluar', $hariIni)->count();

        $stats = compact(
            'totalBahan',
            'jumlahMenipis', 'bahanMenipis',
            'bahanMasukHariIni', 'bahanKeluarHariIni',
            'jumlahMasukHariIni', 'jumlahKeluarHariIni'
        );

        if ($user->isManajer()) {
            return view('dashboard.manajer', compact('stats', 'chart'));
        }
        return view('dashboard.kapten', compact('stats', 'chart'));
    }
}