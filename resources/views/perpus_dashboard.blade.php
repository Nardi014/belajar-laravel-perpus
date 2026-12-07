<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 35px; }
        .card { max-width: 620px; margin: 0 auto; background: #fff; padding: 25px; border: 1px solid #ddd; border-radius: 6px; }
        .badge { padding: 3px 9px; border-radius: 4px; color: #fff; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .pustakawan { background: #d35400; }
        .anggota { background: #27ae60; }
        .menu { margin: 20px 0; padding: 15px; background: #f9f9f9; border: 1px solid #e0e0e0; border-radius: 5px; }
        .btn { display: inline-block; padding: 8px 13px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 4px; font-size: 13px; margin: 4px 6px 4px 0; }
        .btn-logout { background: #c0392b; color: #fff; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
<div class="card">
    <h2>Halo, {{ Auth::user()->name }}</h2>
    <p>
        Email: {{ Auth::user()->email }} <br>
        Role:
        @if (Auth::user()->role === 'pustakawan')
            <span class="badge pustakawan">Pustakawan</span>
        @else
            <span class="badge anggota">Anggota</span>
        @endif
    </p>

    <div class="menu">
        <strong>Menu Hak Akses:</strong><br><br>
        <a href="{{ url('/perpus/kelola-buku') }}" class="btn">Kelola Buku (Khusus Pustakawan)</a>
        <a href="{{ url('/perpus/pinjam-buku') }}" class="btn">Pinjam Buku (Khusus Anggota)</a>
        <a href="{{ url('/perpus/katalog-api') }}" class="btn">Katalog Buku (API)</a>
        <a href="{{ url('/perpus/laporan') }}" class="btn">Laporan Stok</a>
    </div>

    <form method="POST" action="{{ url('/perpus/logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>
</div>
</body>
</html>