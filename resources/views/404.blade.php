<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Tidak Ditemukan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; text-align: center; padding-top: 80px; }
        .box { max-width: 460px; margin: 0 auto; background: #fff; padding: 30px; border: 1px solid #ddd; border-top: 4px solid #c0392b; border-radius: 6px; }
        h1 { margin: 0; font-size: 56px; color: #c0392b; }
        .detail { background: #fdf2e9; color: #a04000; padding: 10px; border-radius: 4px; margin: 14px 0; font-size: 14px; }
        a { display: inline-block; margin-top: 12px; padding: 8px 16px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 4px; font-size: 14px; }
    </style>
</head>
<body>
<div class="box">
    <h1>404</h1>
    <h3>Halaman atau Data Tidak Ditemukan</h3>

    @if ($exception->getMessage())
        <div class="detail">{{ $exception->getMessage() }}</div>
    @else
        <p>URL yang kamu tuju tidak tersedia di sistem E-Perpustakaan.</p>
    @endif

    <a href="{{ url('/perpus/katalog-api') }}">Kembali ke Katalog</a>
</div>
</body>
</html>