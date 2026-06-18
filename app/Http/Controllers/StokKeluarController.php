<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StokKeluarController extends Controller
{
    public function index(Request $request)
    {
        $q    = $request->input('q');
        $dari = Carbon::today()->subDays(6)->toDateString(); // 7 hari terakhir

        // Untuk Manajer (riwayat 7 hari + pencarian nama bahan)
        $stokKeluar = StokKeluar::with(['bahanBaku', 'user'])
            ->whereDate('tanggal_keluar', '>=', $dari)
            ->when($q, fn($query) => $query->whereHas('bahanBaku',
                fn($sub) => $sub->where('nama_bahan', 'like', "%{$q}%")))
            ->orderByDesc('tanggal_keluar')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Untuk Kapten
        $bahanList = BahanBaku::orderBy('nama_bahan')->get();

        $aktivitasTerbaru = StokKeluar::with(['bahanBaku', 'user'])
            ->whereDate('tanggal_keluar', '>=', $dari)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('stok_keluar.index', compact('stokKeluar', 'q', 'bahanList', 'aktivitasTerbaru'));
    }

    public function create()
    {
        $bahan = BahanBaku::orderBy('nama_bahan')->get();
        return view('stok_keluar.create', compact('bahan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bahan_baku_id' => 'required|exists:bahan_baku,id',
            'jumlah'        => 'required|numeric|min:0.01',
            'tanggal_keluar'=> 'required|date',
            'keterangan'    => 'nullable|string|max:255',
        ], [
            'bahan_baku_id.required' => 'Bahan baku wajib dipilih.',
            'jumlah.required'        => 'Jumlah wajib diisi.',
            'jumlah.min'             => 'Jumlah harus lebih dari 0.',
            'tanggal_keluar.required'=> 'Tanggal wajib diisi.',
        ]);

        $bahan = BahanBaku::find($validated['bahan_baku_id']);

        // VALIDASI PENTING: stok tidak boleh kurang dari jumlah keluar
        if ($validated['jumlah'] > $bahan->stok) {
            return back()
                ->withInput()
                ->with('error', "Jumlah keluar ({$validated['jumlah']}) melebihi stok tersedia ({$bahan->stok} {$bahan->satuan}).");
        }

        DB::transaction(function () use ($validated) {
            StokKeluar::create([
                'bahan_baku_id'  => $validated['bahan_baku_id'],
                'jumlah'         => $validated['jumlah'],
                'tanggal_keluar' => $validated['tanggal_keluar'],
                'keterangan'     => $validated['keterangan'] ?? null,
                'user_id'        => auth()->id(),
            ]);

            $bahan = BahanBaku::lockForUpdate()->find($validated['bahan_baku_id']);
            $bahan->stok -= $validated['jumlah'];
            if ($bahan->stok < 0) $bahan->stok = 0;
            $bahan->save();
        });

        return redirect()->route('stok-keluar.index')
            ->with('success', 'Stok keluar berhasil dicatat & stok diperbarui.');
    }

    public function destroy(StokKeluar $stokKeluar)
    {
        DB::transaction(function () use ($stokKeluar) {
            // Kembalikan stok (tambah balik karena keluar dibatalkan)
            $bahan = BahanBaku::lockForUpdate()->find($stokKeluar->bahan_baku_id);
            if ($bahan) {
                $bahan->stok += $stokKeluar->jumlah;
                $bahan->save();
            }
            $stokKeluar->delete();
        });

        return redirect()->route('stok-keluar.index')
            ->with('success', 'Transaksi stok keluar dihapus & stok dikoreksi.');
    }
}