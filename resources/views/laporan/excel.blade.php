<table>
    <tr>
        <th colspan="7">LAPORAN PENGGUNAAN BAHAN BULANAN KATSUKAI SOLO — {{ $bulan_label }}</th>
    </tr>
    <tr>
        <td colspan="7">Periode: {{ $periode_start }} — {{ $periode_end }} | Dicetak: {{ $tanggalCetak }}</td>
    </tr>
    <tr></tr>

    <tr>
        <th colspan="7">REKAP PER BAHAN</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Nama Bahan</th>
        <th>Satuan</th>
        <th>Total Masuk</th>
        <th>Total Keluar</th>
        <th>Selisih</th>
        <th>Stok Sekarang</th>
    </tr>
    @foreach($rekap as $i => $r)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $r->nama_bahan }}</td>
        <td>{{ $r->satuan }}</td>
        <td>{{ $r->total_masuk }}</td>
        <td>{{ $r->total_keluar }}</td>
        <td>{{ $r->selisih }}</td>
        <td>{{ $r->stok_sekarang }}</td>
    </tr>
    @endforeach

    <tr></tr>
    <tr>
        <th colspan="7">DETAIL TRANSAKSI</th>
    </tr>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Jenis</th>
        <th>Bahan</th>
        <th>Jumlah</th>
        <th>User</th>
        <th>Keterangan</th>
    </tr>
    @foreach($transaksi as $i => $r)
    <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>
        <td>{{ $r->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}</td>
        <td>{{ $r->bahan }}</td>
        <td>{{ $r->jumlah }} {{ $r->satuan }}</td>
        <td>{{ $r->user }}</td>
        <td>{{ $r->keterangan }}</td>
    </tr>
    @endforeach

    <tr></tr>
    <tr>
        <th>RINGKASAN</th>
        <td colspan="6"></td>
    </tr>
    <tr>
        <td>Total Stok Masuk</td>
        <td>{{ $totalMasuk }}</td>
    </tr>
    <tr>
        <td>Total Stok Keluar</td>
        <td>{{ $totalKeluar }}</td>
    </tr>
    <tr>
        <td>Total Transaksi</td>
        <td>{{ $totalTrx }}</td>
    </tr>
</table>