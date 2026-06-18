<?php

namespace App\Http\Controllers;

use App\Exports\LaporanBulananExport;
use App\Models\BahanBaku;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class LaporanAnalisisController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'grafik');

        $bahanList = BahanBaku::orderBy('nama_bahan')->get();
        $users     = User::orderBy('name')->get();

        $bahanId = $request->input('bahan_baku_id');
        $dari    = $request->input('dari', Carbon::now()->subMonths(5)->startOfMonth()->toDateString());
        $sampai  = $request->input('sampai', Carbon::now()->endOfMonth()->toDateString());

        // ===== Tab Grafik =====
        $granularitas = $request->input('granularitas', 'bulanan');
        $labels       = [];
        $dataKeluar   = [];
        $dataMasuk    = [];

        $dariCarbon   = Carbon::parse($dari);
        $sampaiCarbon = Carbon::parse($sampai);

        if ($granularitas === 'harian') {
            $cursor = $dariCarbon->copy();
            while ($cursor->lte($sampaiCarbon)) {
                $labels[] = $cursor->translatedFormat('d M');
                $dataKeluar[] = (float) StokKeluar::whereDate('tanggal_keluar', $cursor->toDateString())
                    ->when($bahanId, fn($q) => $q->where('bahan_baku_id', $bahanId))
                    ->sum('jumlah');
                $dataMasuk[] = (float) StokMasuk::whereDate('tanggal_masuk', $cursor->toDateString())
                    ->when($bahanId, fn($q) => $q->where('bahan_baku_id', $bahanId))
                    ->sum('jumlah');
                $cursor->addDay();
            }
        } else {
            $cursor = $dariCarbon->copy()->startOfMonth();
            $end    = $sampaiCarbon->copy()->startOfMonth();
            while ($cursor->lte($end)) {
                $labels[] = $cursor->translatedFormat('M Y');
                $start = $cursor->copy()->startOfMonth()->toDateString();
                $endM  = $cursor->copy()->endOfMonth()->toDateString();
                $dataKeluar[] = (float) StokKeluar::whereBetween('tanggal_keluar', [$start, $endM])
                    ->when($bahanId, fn($q) => $q->where('bahan_baku_id', $bahanId))
                    ->sum('jumlah');
                $dataMasuk[] = (float) StokMasuk::whereBetween('tanggal_masuk', [$start, $endM])
                    ->when($bahanId, fn($q) => $q->where('bahan_baku_id', $bahanId))
                    ->sum('jumlah');
                $cursor->addMonth();
            }
        }

        $bahanTerpilih     = $bahanId ? BahanBaku::find($bahanId) : null;
        $grafikTotalMasuk  = array_sum($dataMasuk);
        $grafikTotalKeluar = array_sum($dataKeluar);

        // ===== Tab Riwayat =====
        $jenis  = $request->input('jenis', 'semua');
        $userId = $request->input('user_id');

        [$masuk, $keluar] = $this->ambilTransaksi($dari, $sampai, $bahanId, $userId, $jenis);

        $semua = $masuk->concat($keluar)
            ->sortByDesc(fn($r) => [$r->tanggal, $r->created_at])
            ->values();

        $perPage   = 15;
        $page      = (int) $request->input('page', 1);
        $totalRows = $semua->count();
        $items     = $semua->slice(($page - 1) * $perPage, $perPage)->values();

        $riwayatTotalMasuk  = $masuk->sum('jumlah');
        $riwayatTotalKeluar = $keluar->sum('jumlah');

        // Daftar opsi bulan untuk export bulanan (12 bulan terakhir)
        $bulanOptions = [];
        for ($i = 0; $i < 12; $i++) {
            $b = Carbon::now()->subMonths($i);
            $bulanOptions[] = [
                'value' => $b->format('Y-m'),
                'label' => $b->translatedFormat('F Y'),
            ];
        }

        return view('laporan.index', compact(
            'tab', 'bahanList', 'bahanId', 'bahanTerpilih', 'users',
            'dari', 'sampai',
            'granularitas', 'labels', 'dataKeluar', 'dataMasuk',
            'grafikTotalMasuk', 'grafikTotalKeluar',
            'jenis', 'userId', 'items', 'page', 'perPage', 'totalRows',
            'riwayatTotalMasuk', 'riwayatTotalKeluar',
            'bulanOptions'
        ));
    }

    /**
     * Export laporan BULANAN ke PDF.
     */
    public function exportPdf(Request $request)
    {
        $bulan = $request->input('bulan'); // format YYYY-MM
        if (!$bulan) {
            $bulan = Carbon::now()->format('Y-m');
        }

        $data = $this->dataLaporanBulanan($bulan);

        $pdf = Pdf::loadView('laporan.pdf', $data)->setPaper('a4', 'portrait');
        $fileName = 'Laporan-Bulanan-' . $bulan . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * Export laporan BULANAN ke Excel.
     */
    public function exportExcel(Request $request)
    {
        $bulan = $request->input('bulan');
        if (!$bulan) {
            $bulan = Carbon::now()->format('Y-m');
        }

        $data = $this->dataLaporanBulanan($bulan);
        $fileName = 'Laporan-Bulanan-' . $bulan . '.xlsx';

        return Excel::download(new LaporanBulananExport($data), $fileName);
    }

    /**
     * Helper: ambil data lengkap untuk laporan bulanan.
     */
    protected function dataLaporanBulanan(string $bulan): array
    {
        $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $end   = $start->copy()->endOfMonth();

        [$masuk, $keluar] = $this->ambilTransaksi(
            $start->toDateString(),
            $end->toDateString(),
            null, null, 'semua'
        );

        $transaksi = $masuk->concat($keluar)
            ->sortBy(fn($r) => [$r->tanggal, $r->created_at])
            ->values();

        // Rekap per bahan: masuk, keluar, stok akhir
        $rekap = BahanBaku::orderBy('nama_bahan')->get()->map(function ($b) use ($start, $end) {
            $totalMasuk = (float) StokMasuk::where('bahan_baku_id', $b->id)
                ->whereBetween('tanggal_masuk', [$start->toDateString(), $end->toDateString()])
                ->sum('jumlah');
            $totalKeluar = (float) StokKeluar::where('bahan_baku_id', $b->id)
                ->whereBetween('tanggal_keluar', [$start->toDateString(), $end->toDateString()])
                ->sum('jumlah');
            return (object) [
                'nama_bahan'    => $b->nama_bahan,
                'satuan'        => $b->satuan,
                'stok_sekarang' => $b->stok,
                'total_masuk'   => $totalMasuk,
                'total_keluar'  => $totalKeluar,
                'selisih'       => $totalMasuk - $totalKeluar,
            ];
        });

        return [
            'bulan_label'  => $start->translatedFormat('F Y'),
            'bulan'        => $bulan,
            'periode_start'=> $start->format('d/m/Y'),
            'periode_end'  => $end->format('d/m/Y'),
            'transaksi'    => $transaksi,
            'rekap'        => $rekap,
            'totalMasuk'   => $masuk->sum('jumlah'),
            'totalKeluar'  => $keluar->sum('jumlah'),
            'totalTrx'     => $transaksi->count(),
            'tanggalCetak' => Carbon::now()->translatedFormat('d F Y, H:i'),
        ];
    }

    /**
     * Helper: ambil transaksi masuk & keluar yang sudah dinormalkan.
     */
    protected function ambilTransaksi($dari, $sampai, $bahanId, $userId, $jenis): array
    {
        $masuk = collect();
        if ($jenis === 'semua' || $jenis === 'masuk') {
            $masuk = StokMasuk::with(['bahanBaku', 'user'])
                ->whereBetween('tanggal_masuk', [$dari, $sampai])
                ->when($bahanId, fn($q) => $q->where('bahan_baku_id', $bahanId))
                ->when($userId, fn($q) => $q->where('user_id', $userId))
                ->get()
                ->map(function ($row) {
                    return (object) [
                        'tanggal'    => $row->tanggal_masuk,
                        'jenis'      => 'masuk',
                        'bahan'      => $row->bahanBaku->nama_bahan ?? '-',
                        'satuan'     => $row->bahanBaku->satuan ?? '',
                        'jumlah'     => $row->jumlah,
                        'user'       => $row->user->name ?? '-',
                        'user_role'  => $row->user->role ?? '-',
                        'keterangan' => $row->supplier ? 'Supplier: ' . $row->supplier : '-',
                        'created_at' => $row->created_at,
                    ];
                });
        }

        $keluar = collect();
        if ($jenis === 'semua' || $jenis === 'keluar') {
            $keluar = StokKeluar::with(['bahanBaku', 'user'])
                ->whereBetween('tanggal_keluar', [$dari, $sampai])
                ->when($bahanId, fn($q) => $q->where('bahan_baku_id', $bahanId))
                ->when($userId, fn($q) => $q->where('user_id', $userId))
                ->get()
                ->map(function ($row) {
                    return (object) [
                        'tanggal'    => $row->tanggal_keluar,
                        'jenis'      => 'keluar',
                        'bahan'      => $row->bahanBaku->nama_bahan ?? '-',
                        'satuan'     => $row->bahanBaku->satuan ?? '',
                        'jumlah'     => $row->jumlah,
                        'user'       => $row->user->name ?? '-',
                        'user_role'  => $row->user->role ?? '-',
                        'keterangan' => $row->keterangan ?: '-',
                        'created_at' => $row->created_at,
                    ];
                });
        }

        return [$masuk, $keluar];
    }
}