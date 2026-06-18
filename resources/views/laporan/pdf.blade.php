<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan {{ $bulan_label }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1, h2, h3 { margin: 0; }
        .header { border-bottom: 2px solid #2e9e5b; padding-bottom: 8px; margin-bottom: 14px; }
        .header h2 { color: #1f2d1a; }
        .meta { color: #666; font-size: 10px; margin-top: 4px; }
        .ringkasan { width: 100%; margin: 14px 0; border-collapse: collapse; }
        .ringkasan td { padding: 8px 10px; background: #f7f7f7; border-radius: 4px; }
        .ringkasan td b { color: #2e9e5b; font-size: 14px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th, table.data td { border: 1px solid #ccc; padding: 5px 6px; }
        table.data th { background: #1f2d1a; color: #fff; text-align: left; }
        table.data tr:nth-child(even) { background: #fafafa; }
        .section-title { margin-top: 16px; margin-bottom: 6px; color: #1f2d1a;
                         border-left: 3px solid #e07b39; padding-left: 8px; }
        .footer { margin-top: 18px; font-size: 9px; color: #888; text-align: right; }
    </style>
</head>
<body>

<div class="header">
    <h2>LAPORAN PENGGUNAAN BAHAN BULANAN KATSUKAI SOLO</h2>
    <div>Periode: {{ $periode_start }} — {{ $periode_end }} ({{ $bulan_label }})</div>
    <div class="meta">Dicetak pada: {{ $tanggalCetak }}</div>
</div>

<table class="ringkasan">
    <tr>
        <td>Total Stok Masuk<br><b>{{ rtrim(rtrim(number_format($totalMasuk,2),'0'),'.') }}</b></td>
        <td>Total Stok Keluar<br><b>{{ rtrim(rtrim(number_format($totalKeluar,2),'0'),'.') }}</b></td>
        <td>Total Transaksi<br><b>{{ $totalTrx }}</b></td>
    </tr>
</table>

<h3 class="section-title">Rekap Per Bahan</h3>
<table class="data">
    <thead>
        <tr>
            <th>No</th><th>Nama Bahan</th><th>Satuan</th>
            <th>Total Masuk</th><th>Total Keluar</th>
            <th>Selisih</th><th>Stok Sekarang</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekap as $i => $r)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $r->nama_bahan }}</td>
            <td>{{ $r->satuan }}</td>
            <td>{{ rtrim(rtrim(number_format($r->total_masuk,2),'0'),'.') }}</td>
            <td>{{ rtrim(rtrim(number_format($r->total_keluar,2),'0'),'.') }}</td>
            <td>{{ rtrim(rtrim(number_format($r->selisih,2),'0'),'.') }}</td>
            <td>{{ rtrim(rtrim(number_format($r->stok_sekarang,2),'0'),'.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3 class="section-title">Detail Transaksi</h3>
<table class="data">
    <thead>
        <tr>
            <th>No</th><th>Tanggal</th><th>Jenis</th><th>Bahan</th>
            <th>Jumlah</th><th>User</th><th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transaksi as $i => $r)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>
            <td>{{ $r->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}</td>
            <td>{{ $r->bahan }}</td>
            <td>{{ rtrim(rtrim(number_format($r->jumlah,2),'0'),'.') }} {{ $r->satuan }}</td>
            <td>{{ $r->user }}</td>
            <td>{{ $r->keterangan }}</td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;color:#888;padding:10px;">Tidak ada transaksi di bulan ini.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">Sistem Manajemen Persedian Bahan Baku Katsukai Solo</div>

</body>
</html>