<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding-top: 50px; }
        .box { width: 360px; margin: 0 auto; background: #fff; padding: 24px; border: 1px solid #ddd; border-radius: 6px; }
        h2 { margin-top: 0; font-size: 20px; }
        label { display: block; margin-top: 12px; font-size: 14px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 18px; padding: 10px; background: #27ae60; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .err { background: #fdecea; color: #b71c1c; padding: 8px 10px; border-radius: 4px; font-size: 13px; margin-bottom: 10px; }
        .link { text-align: center; margin-top: 14px; font-size: 13px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Registrasi E-Perpustakaan</h2>

    @if ($errors->any())
        <div class="err">
            @foreach ($errors->all() as $error)
                <div>- {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/perpus/register') }}">
        @csrf
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password (min. 6 karakter)</label>
        <input type="password" name="password" required>

        <label>Role</label>
        <select name="role" required>
            <option value="anggota" {{ old('role') == 'anggota' ? 'selected' : '' }}>Anggota (Mahasiswa)</option>
            <option value="pustakawan" {{ old('role') == 'pustakawan' ? 'selected' : '' }}>Pustakawan</option>
        </select>

        <button type="submit">Daftar</button>
    </form>

    <div class="link">
        Sudah punya akun? <a href="{{ url('/perpus/login') }}">Login</a>
    </div>
</div>
</body>
</html>