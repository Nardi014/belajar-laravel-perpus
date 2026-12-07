<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Buku</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 25px; color: #222; }
        .wrap { max-width: 920px; margin: 0 auto; background: #fff; padding: 22px; border: 1px solid #ddd; border-radius: 6px; }
        h2 { margin-top: 0; border-bottom: 2px solid #2c3e50; padding-bottom: 8px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; background: #f9f9f9; padding: 12px; border: 1px solid #e0e0e0; margin-bottom: 16px; }
        select { padding: 7px 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { padding: 7px 12px; border-radius: 4px; color: #fff; text-decoration: none; font-size: 13px; border: none; cursor: pointer; display: inline-block; }
        .b-filter { background: #34495e; }
        .b-preview { background: #e67e22; }
        .b-pdf { background: #c0392b; }
        .b-csv { background: #27ae60; }
        .b-print { background: #2980b9; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border: 1px solid #ccc; padding: 9px; text-align: left; }
        th { background: #2c3e50; color: #fff; }
        .rekap { margin-top: 16px; padding: 12px; background: #eef4fa; border-left: 4px solid #2980b9; font-size: 14px; line-height: 1.7; }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff; padding: 0; }
            .wrap { border: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <h2>Laporan Stok Buku Perpustakaan (Filter: {{ $status_aktif }})</h2>

    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/perpus/laporan') }}">
            <label><strong>Status Stok:</strong></label>
            <select name="status">
                <option value="Semua" {{ $status_aktif == 'Semua' ? 'selected' : '' }}>Semua Buku</option>
                <option value="Tersedia" {{ $status_aktif == 'Tersedia' ? 'selected' : '' }}>Tersedia (Stok &gt; 0)</option>
                <option value="Habis" {{ $status_aktif == 'Habis' ? 'selected' : '' }}>Habis (Stok = 0)</option>
            </select>
            <input type="text" name="cari" value="{{ $cari ?? '' }}" placeholder="Cari kode, judul, penulis..." style="padding: 6px;">
             <select name="urut">
                 <option value="kode_asc" {{ ($urut ?? '') === 'kode_asc' ? 'selected' : '' }}>Kode (A-Z)</option>
                 <option value="judul_asc" {{ ($urut ?? '') === 'judul_asc' ? 'selected' : '' }}>Judul (A-Z)</option>
                 <option value="judul_desc" {{ ($urut ?? '') === 'judul_desc' ? 'selected' : '' }}>Judul (Z-A)</option>
                 <option value="stok_asc" {{ ($urut ?? '') === 'stok_asc' ? 'selected' : '' }}>Stok Terkecil</option>
                 <option value="stok_desc" {{ ($urut ?? '') === 'stok_desc' ? 'selected' : '' }}>Stok Terbesar</option>
             </select>
            <button type="submit" class="btn b-filter">Filter</button>
        </form>

        <div>
            <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=stream') }}" target="_blank" class="btn b-preview">Preview PDF</a>
            <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=download') }}" class="btn b-pdf">Download PDF</a>
            <a href="{{ url('/perpus/laporan/excel?status=' . $status_aktif) }}" class="btn b-csv">Export CSV</a>
            <button onclick="window.print()" class="btn b-print">Cetak Langsung</button>
        </div>
    </div>
    @if(!empty($cari))
         <p style="font-size: 13px; color: #555; margin-bottom: 10px;">
             Hasil pencarian untuk: <strong>{{ $cari }}</strong>
         </p>
     @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar_buku as $buku)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $buku->kode_buku }}</td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->stok }}</td>
                    <td>{{ $buku->stok > 0 ? 'Tersedia' : 'Habis' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada data buku untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="rekap">
        Total Judul Buku: <strong>{{ count($daftar_buku) }} judul</strong><br>
        Total Keseluruhan Stok: <strong>{{ $total_stok }} eksemplar</strong>
    </div>
</div>
</body>
</html>