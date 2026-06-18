<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyRestoranKecilSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Deteksi nama tabel
            |--------------------------------------------------------------------------
            */

            $getTable = function (array $tables) {
                foreach ($tables as $table) {
                    if (Schema::hasTable($table)) {
                        return $table;
                    }
                }

                throw new \Exception('Tabel tidak ditemukan: ' . implode(' / ', $tables));
            };

            $bahanTable  = $getTable(['bahan_baku', 'bahan_bakus']);
            $masukTable  = $getTable(['stok_masuk', 'stok_masuks']);
            $keluarTable = $getTable(['stok_keluar', 'stok_keluars']);

            $stokColumn = null;

            if (Schema::hasColumn($bahanTable, 'stok')) {
                $stokColumn = 'stok';
            } elseif (Schema::hasColumn($bahanTable, 'stok_saat_ini')) {
                $stokColumn = 'stok_saat_ini';
            }

            $tanggalMasukColumn = Schema::hasColumn($masukTable, 'tanggal_masuk')
                ? 'tanggal_masuk'
                : 'tanggal';

            $tanggalKeluarColumn = Schema::hasColumn($keluarTable, 'tanggal_keluar')
                ? 'tanggal_keluar'
                : 'tanggal';

            $withTimestamps = function (string $table, array $data) {
                $now = now();

                if (Schema::hasColumn($table, 'created_at')) {
                    $data['created_at'] = $now;
                }

                if (Schema::hasColumn($table, 'updated_at')) {
                    $data['updated_at'] = $now;
                }

                return $data;
            };

            /*
            |--------------------------------------------------------------------------
            | User kapten dummy
            |--------------------------------------------------------------------------
            */

            $kaptenId = DB::table('users')
                ->where('email', 'kapten@katsukai.com')
                ->value('id');

            if (!$kaptenId) {
                $dataUser = [
                    'name' => 'Laras',
                    'email' => 'kapten@katsukai.com',
                    'password' => Hash::make('password'),
                ];

                if (Schema::hasColumn('users', 'role')) {
                    $dataUser['role'] = 'kapten';
                }

                $kaptenId = DB::table('users')->insertGetId(
                    $withTimestamps('users', $dataUser)
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Data bahan baku restoran kecil
            |--------------------------------------------------------------------------
            */

            $bahanList = [
                [
                    'nama_bahan' => 'Daging Ayam',
                    'satuan' => 'kg',
                    'harga' => 35000,
                    'stok_minimum' => 5,
                ],
                [
                    'nama_bahan' => 'Daging Sapi',
                    'satuan' => 'kg',
                    'harga' => 120000,
                    'stok_minimum' => 2,
                ],
                [
                    'nama_bahan' => 'Minyak Goreng',
                    'satuan' => 'liter',
                    'harga' => 18000,
                    'stok_minimum' => 4,
                ],
                [
                    'nama_bahan' => 'Beras',
                    'satuan' => 'kg',
                    'harga' => 15000,
                    'stok_minimum' => 10,
                ],
                [
                    'nama_bahan' => 'Telur',
                    'satuan' => 'butir',
                    'harga' => 2000,
                    'stok_minimum' => 30,
                ],
                [
                    'nama_bahan' => 'Tepung Roti',
                    'satuan' => 'kg',
                    'harga' => 14000,
                    'stok_minimum' => 3,
                ],
            ];

            $bahanIds = [];

            foreach ($bahanList as $item) {
                $id = DB::table($bahanTable)
                    ->where('nama_bahan', $item['nama_bahan'])
                    ->value('id');

                if (!$id) {
                    $dataBahan = [
                        'nama_bahan' => $item['nama_bahan'],
                        'satuan' => $item['satuan'],
                    ];

                    if ($stokColumn) {
                        $dataBahan[$stokColumn] = 0;
                    }

                    if (Schema::hasColumn($bahanTable, 'harga')) {
                        $dataBahan['harga'] = $item['harga'];
                    }

                    if (Schema::hasColumn($bahanTable, 'stok_minimum')) {
                        $dataBahan['stok_minimum'] = $item['stok_minimum'];
                    }

                    if (Schema::hasColumn($bahanTable, 'minimum_stok')) {
                        $dataBahan['minimum_stok'] = $item['stok_minimum'];
                    }

                    $id = DB::table($bahanTable)->insertGetId(
                        $withTimestamps($bahanTable, $dataBahan)
                    );
                }

                $bahanIds[$item['nama_bahan']] = $id;
            }

            /*
            |--------------------------------------------------------------------------
            | Fungsi tambah stok masuk
            |--------------------------------------------------------------------------
            */

            $tambahMasuk = function ($namaBahan, $tanggal, $jumlah, $catatan, $supplier = 'Supplier Lokal') use (
                $bahanIds,
                $kaptenId,
                $withTimestamps,
                $bahanTable,
                $masukTable,
                $stokColumn,
                $tanggalMasukColumn
            ) {
                $bahanId = $bahanIds[$namaBahan] ?? null;

                if (!$bahanId) {
                    return;
                }

                $query = DB::table($masukTable)
                    ->where('bahan_baku_id', $bahanId)
                    ->where($tanggalMasukColumn, $tanggal)
                    ->where('jumlah', $jumlah);

                if (Schema::hasColumn($masukTable, 'catatan')) {
                    $query->where('catatan', $catatan);
                }

                if (Schema::hasColumn($masukTable, 'keterangan')) {
                    $query->where('keterangan', $catatan);
                }

                if (!$query->exists()) {
                    $data = [
                        'bahan_baku_id' => $bahanId,
                        $tanggalMasukColumn => $tanggal,
                        'jumlah' => $jumlah,
                    ];

                    if (Schema::hasColumn($masukTable, 'catatan')) {
                        $data['catatan'] = $catatan;
                    }

                    if (Schema::hasColumn($masukTable, 'keterangan')) {
                        $data['keterangan'] = $catatan;
                    }

                    if (Schema::hasColumn($masukTable, 'supplier')) {
                        $data['supplier'] = $supplier;
                    }

                    if (Schema::hasColumn($masukTable, 'user_id')) {
                        $data['user_id'] = $kaptenId;
                    }

                    DB::table($masukTable)->insert(
                        $withTimestamps($masukTable, $data)
                    );

                    if ($stokColumn) {
                        DB::table($bahanTable)
                            ->where('id', $bahanId)
                            ->increment($stokColumn, $jumlah);
                    }
                }
            };

            /*
            |--------------------------------------------------------------------------
            | Fungsi tambah stok keluar
            |--------------------------------------------------------------------------
            */

            $tambahKeluar = function ($namaBahan, $tanggal, $jumlah, $catatan) use (
                $bahanIds,
                $kaptenId,
                $withTimestamps,
                $bahanTable,
                $keluarTable,
                $stokColumn,
                $tanggalKeluarColumn
            ) {
                $bahanId = $bahanIds[$namaBahan] ?? null;

                if (!$bahanId) {
                    return;
                }

                $query = DB::table($keluarTable)
                    ->where('bahan_baku_id', $bahanId)
                    ->where($tanggalKeluarColumn, $tanggal)
                    ->where('jumlah', $jumlah);

                if (Schema::hasColumn($keluarTable, 'catatan')) {
                    $query->where('catatan', $catatan);
                }

                if (Schema::hasColumn($keluarTable, 'keterangan')) {
                    $query->where('keterangan', $catatan);
                }

                if (!$query->exists()) {
                    $data = [
                        'bahan_baku_id' => $bahanId,
                        $tanggalKeluarColumn => $tanggal,
                        'jumlah' => $jumlah,
                    ];

                    if (Schema::hasColumn($keluarTable, 'catatan')) {
                        $data['catatan'] = $catatan;
                    }

                    if (Schema::hasColumn($keluarTable, 'keterangan')) {
                        $data['keterangan'] = $catatan;
                    }

                    if (Schema::hasColumn($keluarTable, 'user_id')) {
                        $data['user_id'] = $kaptenId;
                    }

                    DB::table($keluarTable)->insert(
                        $withTimestamps($keluarTable, $data)
                    );

                    if ($stokColumn) {
                        DB::table($bahanTable)
                            ->where('id', $bahanId)
                            ->decrement($stokColumn, $jumlah);
                    }
                }
            };

            /*
            |--------------------------------------------------------------------------
            | Stok masuk bulanan Januari sampai sekarang
            |--------------------------------------------------------------------------
            | Jumlah dibuat kecil agar cocok untuk restoran kecil.
            */

            $tahun = now()->year;
            $bulanSekarang = now()->month;

            $stokMasukBulanan = [
                'Daging Ayam'    => [24, 25, 26, 24, 27, 25, 26, 24, 25, 26, 24, 25],
                'Daging Sapi'    => [8, 9, 9, 8, 10, 9, 9, 8, 9, 10, 8, 9],
                'Minyak Goreng'  => [12, 12, 13, 12, 14, 13, 12, 13, 12, 14, 12, 13],
                'Beras'          => [40, 42, 45, 42, 46, 44, 42, 45, 43, 46, 42, 44],
                'Telur'          => [120, 130, 135, 125, 140, 135, 130, 135, 125, 140, 130, 135],
                'Tepung Roti'    => [8, 8, 9, 8, 10, 9, 8, 9, 8, 10, 8, 9],
            ];

            for ($bulan = 1; $bulan <= $bulanSekarang; $bulan++) {
                $tanggal = Carbon::create($tahun, $bulan, 5)->toDateString();
                $periode = Carbon::create($tahun, $bulan, 1)->format('Y-m');

                foreach ($stokMasukBulanan as $namaBahan => $listJumlah) {
                    $jumlah = $listJumlah[$bulan - 1];

                    $tambahMasuk(
                        $namaBahan,
                        $tanggal,
                        $jumlah,
                        'Restock bulanan restoran katsukai periode ' . $periode
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Stok keluar mingguan Januari sampai sekarang
            |--------------------------------------------------------------------------
            | Data ini yang dipakai untuk prediksi mingguan Moving Average.
            */

            $awal = Carbon::create($tahun, 1, 1)->startOfWeek();
            $akhir = now()->endOfWeek();

            $polaMingguan = [
                'Daging Ayam' => [5, 6, 5, 7],
                'Daging Sapi' => [2, 2, 3, 2],
                'Minyak Goreng' => [2, 3, 2, 3],
                'Beras' => [8, 9, 10, 9],
                'Telur' => [28, 32, 30, 35],
                'Tepung Roti' => [2, 2, 3, 2],
            ];

            $mingguKe = 1;
            $tanggalMinggu = $awal->copy();

            while ($tanggalMinggu->lte($akhir)) {
                $tanggalKeluar = $tanggalMinggu->copy()->addDays(5);

                if ($tanggalKeluar->gt(now())) {
                    break;
                }

                foreach ($polaMingguan as $namaBahan => $pola) {
                    $index = ($mingguKe - 1) % count($pola);
                    $jumlah = $pola[$index];

                    $tambahKeluar(
                        $namaBahan,
                        $tanggalKeluar->toDateString(),
                        $jumlah,
                        'Pemakaian mingguan restoran katsukai - Minggu ' . $mingguKe
                    );
                }

                $mingguKe++;
                $tanggalMinggu->addWeek();
            }
        });
    }
}