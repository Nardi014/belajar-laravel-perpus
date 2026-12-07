<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku (RESTful API)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 30px; }
        .wrap { max-width: 900px; margin: 0 auto; background: #fff; padding: 22px; border: 1px solid #ddd; border-radius: 6px; }
        h2 { margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 8px; }
        .form-grid { display: flex; gap: 8px; flex-wrap: wrap; margin: 15px 0; }
        .form-grid input { flex: 1; min-width: 130px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-simpan { background: #2980b9; color: #fff; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-pinjam { background: #27ae60; color: #fff; text-decoration: none; padding: 5px 9px; border-radius: 4px; font-size: 12px; display: inline-block; margin-right: 4px; }
        .btn-debug { background: #8e44ad; color: #fff; text-decoration: none; padding: 5px 9px; border-radius: 4px; font-size: 12px; display: inline-block; margin-right: 4px; }
        .btn-hapus { background: #c0392b; color: #fff; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .pesan { display: none; padding: 10px; border-radius: 4px; margin-bottom: 12px; font-size: 13px; }
        .ok { background: #e8f5e9; color: #1b5e20; }
        .err { background: #fdecea; color: #b71c1c; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 9px; text-align: left; }
        th { background: #2c3e50; color: #fff; }
        .footer-link { margin-top: 16px; font-size: 13px; display: flex; justify-content: space-between; }
    </style>
</head>
<body>
<div class="wrap">
    <h2>Katalog Buku E-Perpustakaan (Fetch API)</h2>
    <div id="infoPesan" class="pesan"></div>

    <form id="formBuku" class="form-grid">
        <input type="text" id="kode_buku" placeholder="Kode (cth: 03)" required>
        <input type="text" id="judul_buku" placeholder="Judul Buku" required>
        <input type="text" id="penulis" placeholder="Penulis" required>
        <input type="number" id="stok" min="0" placeholder="Stok" required>
        <button type="submit" class="btn-simpan">Simpan</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="isiTabel">
            <tr><td colspan="5">Memuat data...</td></tr>
        </tbody>
    </table>

    <div class="footer-link">
        <span>Uji Error 404: <a href="{{ url('/perpus/cek-pinjam/KODE-999') }}">Klik kode tidak terdaftar</a></span>
        <a href="{{ url('/perpus/laporan') }}">Buka Halaman Laporan &raquo;</a>
    </div>
</div>

<script>
const apiUrl = '/api/buku';

function tampilPesan(teks, berhasil) {
    const el = document.getElementById('infoPesan');
    el.style.display = 'block';
    el.className = 'pesan ' + (berhasil ? 'ok' : 'err');
    el.textContent = teks;
}

async function muatBuku() {
    const res = await fetch(apiUrl, {
        headers: { 'Accept': 'application/json' }
    });
    const hasil = await res.json();
    const tbody = document.getElementById('isiTabel');
    tbody.innerHTML = '';

    if (!hasil.data || hasil.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5">Belum ada data buku.</td></tr>';
        return;
    }

    hasil.data.forEach(item => {
        const kodeAman = encodeURIComponent(item.kode_buku);
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>
                <a href="/perpus/cek-pinjam/${kodeAman}" class="btn-pinjam">Cek Pinjam</a>
                <a href="/perpus/cek-pinjam/${kodeAman}?debug=1" class="btn-debug">Debug dd()</a>
                <button class="btn-hapus" onclick="hapusBuku(${item.id})">Hapus</button>
            </td>
        `;
        tr.children[0].textContent = item.kode_buku;
        tr.children[1].textContent = item.judul_buku;
        tr.children[2].textContent = item.penulis;
        tr.children[3].textContent = item.stok;
        tbody.appendChild(tr);
    });
}

document.getElementById('formBuku').addEventListener('submit', async function (e) {
    e.preventDefault();

    const dataBaru = {
        kode_buku: document.getElementById('kode_buku').value,
        judul_buku: document.getElementById('judul_buku').value,
        penulis: document.getElementById('penulis').value,
        stok: document.getElementById('stok').value
    };

    const res = await fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(dataBaru)
    });

    const hasil = await res.json();
    if (res.status === 201) {
        tampilPesan(hasil.pesan, true);
        this.reset();
        muatBuku();
    } else {
        tampilPesan(hasil.pesan, false);
    }
});

async function hapusBuku(id) {
    const res = await fetch(`${apiUrl}/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' }
    });
    const hasil = await res.json();
    tampilPesan(hasil.pesan, res.ok);
    muatBuku();
}

muatBuku();
</script>
</body>
</html>