<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index(Request $request)
    {
        $q    = $request->input('q');
        $dari = Carbon::today()->subDays(6)->toDateString(); // 7 hari terakhir (termasuk hari ini)

        // Untuk Manajer (riwayat 7 hari terakhir + pencarian nama bahan)
        $stokMasuk = StokMasuk::with(['bahanBaku', 'user'])
            ->whereDate('tanggal_masuk', '>=', $dari)
            ->when($q, fn($query) => $query->whereHas('bahanBaku',
                fn($sub) => $sub->where('nama_bahan', 'like', "%{$q}%")))
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Untuk Kapten (daftar bahan + aktivitas terbaru 7 hari)
        $bahanList = BahanBaku::orderBy('nama_bahan')->get();

        $aktivitasTerbaru = StokMasuk::with(['bahanBaku', 'user'])
            ->whereDate('tanggal_masuk', '>=', $dari)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('stok_masuk.index', compact('stokMasuk', 'q', 'bahanList', 'aktivitasTerbaru'));
    }

    public function create()
    {
        $bahan = BahanBaku::orderBy('nama_bahan')->get();
        return view('stok_masuk.create', compact('bahan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bahan_baku_id' => 'required|exists:bahan_baku,id',
            'jumlah'        => 'required|numeric|min:0.01',
            'tanggal_masuk' => 'required|date',
            'supplier'      => 'nullable|string|max:255',
        ], [
            'bahan_baku_id.required' => 'Bahan baku wajib dipilih.',
            'jumlah.required'        => 'Jumlah wajib diisi.',
            'jumlah.min'             => 'Jumlah harus lebih dari 0.',
            'tanggal_masuk.required' => 'Tanggal wajib diisi.',
        ]);

        DB::transaction(function () use ($validated) {
            // 1. Simpan transaksi
            StokMasuk::create([
                'bahan_baku_id' => $validated['bahan_baku_id'],
                'jumlah'        => $validated['jumlah'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'supplier'      => $validated['supplier'] ?? null,
                'user_id'       => auth()->id(),
            ]);

            // 2. Tambah stok bahan
            $bahan = BahanBaku::lockForUpdate()->find($validated['bahan_baku_id']);
            $bahan->stok += $validated['jumlah'];
            $bahan->save();
        });

        return redirect()->route('stok-masuk.index')
            ->with('success', 'Stok masuk berhasil dicatat & stok diperbarui.');
    }

    public function destroy(StokMasuk $stokMasuk)
    {
        DB::transaction(function () use ($stokMasuk) {
            // Kembalikan stok (kurangi balik sejumlah yang dulu ditambahkan)
            $bahan = BahanBaku::lockForUpdate()->find($stokMasuk->bahan_baku_id);
            if ($bahan) {
                $bahan->stok -= $stokMasuk->jumlah;
                if ($bahan->stok < 0) $bahan->stok = 0; // jaga-jaga
                $bahan->save();
            }
            $stokMasuk->delete();
        });

        return redirect()->route('stok-masuk.index')
            ->with('success', 'Transaksi stok masuk dihapus & stok dikoreksi.');
    }
}