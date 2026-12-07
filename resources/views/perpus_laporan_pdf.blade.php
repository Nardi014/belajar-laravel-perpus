<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Buku PDF</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 16px; }
        .kop h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .kop p { margin: 3px 0; font-size: 11px; }
        .meta { width: 100%; margin-bottom: 12px; }
        .meta td { padding: 2px 0; }
        .tabel { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .tabel th, .tabel td { border: 1px solid #333; padding: 7px; text-align: left; }
        .tabel th { background: #2c3e50; color: #fff; text-align: center; }
        .tengah { text-align: center; }
        .total { background: #f2f2f2; font-weight: bold; }
        .ttd { width: 100%; margin-top: 40px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
        .spasi { height: 60px; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>UPT Perpustakaan Kampus</h2>
        <p>Laporan Rekapitulasi Inventaris & Stok Koleksi Buku</p>
        <p>Gedung Perpustakaan Pusat Lt. 2 | Email: perpus@kampus.ac.id</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 18%;"><strong>Filter Status</strong></td>
            <td style="width: 32%;">: {{ $status_aktif }}</td>
            <td style="width: 18%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><strong>Jumlah Judul</strong></td>
            <td>: {{ count($daftar_buku) }} Judul</td>
            <td><strong>Total Stok</strong></td>
            <td>: {{ $total_stok }} Eksemplar</td>
        </tr>
    </table>

    <table class="tabel">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 15%;">Kode</th>
                <th style="width: 37%;">Judul Buku</th>
                <th style="width: 22%;">Penulis</th>
                <th style="width: 10%;">Stok</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftar_buku as $b)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td class="tengah">{{ $b->kode_buku }}</td>
                    <td>{{ $b->judul_buku }}</td>
                    <td>{{ $b->penulis }}</td>
                    <td class="tengah">{{ $b->stok }}</td>
                    <td class="tengah">{{ $b->stok > 0 ? 'Tersedia' : 'Habis' }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td colspan="4" style="text-align: right;">Total Akumulasi Stok</td>
                <td class="tengah">{{ $total_stok }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Kepala Perpustakaan</strong>
                <div class="spasi"></div>
                <u>( ........................................ )</u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <strong>Pustakawan</strong>
                <div class="spasi"></div>
                <u>( ........................................ )</u>
            </td>
        </tr>
    </table>
</body>
</html>