<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Direktori Laboratorium Kampus</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 25px; color: #222; }
        .wrap { max-width: 900px; margin: 0 auto; background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 6px; }
        h2 { margin-top: 0; border-bottom: 2px solid #333; padding-bottom: 8px; }
        .nav { margin: 15px 0; }
        .nav a { display: inline-block; padding: 6px 12px; margin-right: 6px; text-decoration: none; border: 1px solid #bbb; color: #333; border-radius: 4px; font-size: 14px; }
        .nav a.aktif { background: #2c3e50; color: #fff; border-color: #2c3e50; }
        .info { background: #eef4fa; padding: 10px 14px; margin-bottom: 15px; border-left: 4px solid #2980b9; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #2c3e50; color: #fff; }
        .badge { padding: 4px 8px; border-radius: 4px; color: #fff; font-size: 12px; font-weight: bold; }
        .hijau { background: #27ae60; }
        .merah { background: #c0392b; }
        .btn { padding: 5px 10px; background: #2980b9; color: #fff; text-decoration: none; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
<div class="wrap">
    <h2>Direktori & Inventaris Laboratorium Komputer</h2>

    <div class="nav">
        <a href="{{ url('/laboratorium') }}" class="{{ $filter_aktif == 'Semua' ? 'aktif' : '' }}">Semua Lab</a>
        <a href="{{ url('/laboratorium/status/Tersedia') }}" class="{{ stripos($filter_aktif, 'Tersedia') !== false ? 'aktif' : '' }}">Tersedia</a>
        <a href="{{ url('/laboratorium/status/Maintenance') }}" class="{{ stripos($filter_aktif, 'Maintenance') !== false ? 'aktif' : '' }}">Maintenance</a>
    </div>

    <div class="info">
        Menampilkan <strong>{{ count($daftar_lab) }}</strong> ruang lab | Total kapasitas: <strong>{{ $total_pc }} unit PC</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Laboratorium</th>
                <th>Penanggung Jawab</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar_lab as $lab)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $lab['kode_lab'] }}</td>
                    <td>{{ $lab['nama_lab'] }}</td>
                    <td>{{ $lab['penanggung_jawab'] }}</td>
                    <td>{{ $lab['kapasitas_pc'] }} PC</td>
                    <td>
                        @if ($lab['status'] === 'Tersedia')
                            <span class="badge hijau">Tersedia</span>
                        @else
                            <span class="badge merah">Sedang Maintenance</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn">Lihat Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Data laboratorium tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>