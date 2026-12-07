<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding-top: 60px; }
        .box { width: 350px; margin: 0 auto; background: #fff; padding: 24px; border: 1px solid #ddd; border-radius: 6px; }
        h2 { margin-top: 0; font-size: 20px; }
        label { display: block; margin-top: 12px; font-size: 14px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 18px; padding: 10px; background: #2980b9; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .ok { background: #e8f5e9; color: #1b5e20; padding: 8px 10px; border-radius: 4px; font-size: 13px; margin-bottom: 10px; }
        .err { background: #fdecea; color: #b71c1c; padding: 8px 10px; border-radius: 4px; font-size: 13px; margin-bottom: 10px; }
        .link { text-align: center; margin-top: 14px; font-size: 13px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Login E-Perpustakaan</h2>

    @if (session('sukses'))
        <div class="ok">{{ session('sukses') }}</div>
    @endif

    @if ($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ url('/perpus/login') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>

    <div class="link">
        Belum punya akun? <a href="{{ url('/perpus/register') }}">Daftar di sini</a>
    </div>
</div>
</body>
</html>