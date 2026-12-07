<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail {{ $lab['nama_lab'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 30px; color: #222; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; padding: 24px; border: 1px solid #ddd; border-radius: 6px; }
        h2 { margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 8px 4px; vertical-align: top; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
        .label { width: 170px; font-weight: bold; color: #555; }
        .kembali { display: inline-block; margin-top: 18px; padding: 8px 14px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 4px; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Detail Laboratorium</h2>
    <table>
        <tr>
            <td class="label">Kode Lab</td>
            <td>: {{ $lab['kode_lab'] }}</td>
        </tr>
        <tr>
            <td class="label">Nama Lab</td>
            <td>: {{ $lab['nama_lab'] }}</td>
        </tr>
        <tr>
            <td class="label">Penanggung Jawab</td>
            <td>: {{ $lab['penanggung_jawab'] }}</td>
        </tr>
        <tr>
            <td class="label">Kapasitas PC</td>
            <td>: {{ $lab['kapasitas_pc'] }} Unit</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td>: {{ $lab['status'] }}</td>
        </tr>
        <tr>
            <td class="label">Fasilitas</td>
            <td>: {{ $lab['fasilitas'] }}</td>
        </tr>
    </table>

    <a href="{{ url('/laboratorium') }}" class="kembali">&laquo; Kembali ke Daftar Lab</a>
</div>
</body>
</html>