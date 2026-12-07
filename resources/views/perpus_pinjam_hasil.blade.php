<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Peminjaman Buku</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 35px; }
        .card { max-width: 520px; margin: 0 auto; background: #fff; padding: 24px; border: 1px solid #ddd; border-radius: 6px; }
        .err { background: #fdecea; color: #b71c1c; padding: 12px; border-left: 4px solid #c0392b; margin-bottom: 15px; }
        .ok { background: #e8f5e9; color: #1b5e20; padding: 12px; border-left: 4px solid #27ae60; margin-top: 15px; }
        a { display: inline-block; margin-top: 16px; padding: 8px 14px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 4px; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Cek Ketersediaan Peminjaman</h2>

    @if ($pesan_error)
        <div class="err">
            <strong>Tidak dapat diproses:</strong><br>
            {{ $pesan_error }}
        </div>
    @endif

    <p><strong>Kode Buku:</strong> {{ $buku->kode_buku }}</p>
    <p><strong>Judul:</strong> {{ $buku->judul_buku }}</p>
    <p><strong>Penulis:</strong> {{ $buku->penulis }}</p>
    <p><strong>Stok Saat Ini:</strong> {{ $buku->stok }}</p>

    @if (!$pesan_error)
        <div class="ok">
            Buku dapat dipinjam sebanyak <strong>{{ $jumlah_pinjam }}</strong> eksemplar.<br>
            Estimasi sisa stok: <strong>{{ $sisa_stok }}</strong>
        </div>
    @endif

    <a href="{{ url('/perpus/katalog-api') }}">Kembali ke Katalog</a>
</div>
</body>
</html>