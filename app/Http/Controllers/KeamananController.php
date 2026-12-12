<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KeamananController extends Controller
{
    public function index(Request $request)
    {
        // Mengisi 3 data awal secara otomatis jika tabel masih kosong
        if (Anggota::count() === 0) {
            $dataAwal = [
                ['kode_anggota' => 'AGT-001', 'nama' => 'Rizky Pratama', 'email' => 'rizky@kampus.ac.id', 'status' => 'Aktif'],
                ['kode_anggota' => 'AGT-002', 'nama' => 'Siti Nabila', 'email' => 'siti@kampus.ac.id', 'status' => 'Aktif'],
                ['kode_anggota' => 'AGT-003', 'nama' => 'Budi Hartono', 'email' => 'budi@kampus.ac.id', 'status' => 'Aktif'],
            ];

            foreach ($dataAwal as $row) {
                Anggota::firstOrCreate(['kode_anggota' => $row['kode_anggota']], $row);
            }
        }

        // 1. Whitelist kolom pengurutan (Mencegah SQLi pada nama kolom dinamis)
        $kolomDiizinkan = ['kode_anggota', 'nama'];
        $sortInput      = $request->query('sort', 'kode_anggota');
        $sort           = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'kode_anggota';

        // 2. Pencarian aman anti-SQL Injection (Eloquent ORM Parameter Binding)
        $keyword = $request->query('q');
        $query   = Anggota::query();

        if (!empty($keyword)) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('kode_anggota', 'like', '%' . $keyword . '%')
                         ->orWhere('nama', 'like', '%' . $keyword . '%');
            });
        }

        $anggota  = $query->orderBy($sort, 'asc')->get();
        $komentar = Komentar::latest()->get();

        return view('keamanan_lab', [
            'anggota'  => $anggota,
            'komentar' => $komentar,
            'keyword'  => $keyword,
            'sort'     => $sort,
        ]);
    }

    public function simpanKomentar(Request $request)
    {
        $validated = $request->validate([
            'pengirim'     => 'required|string|max:60',
            'isi_komentar' => 'required|string|max:300',
        ]);

        Komentar::create($validated);

        return redirect('/lab-keamanan')
            ->with('sukses', 'Komentar berhasil disimpan dan ditampilkan aman dengan Blade Escaping!');
    }
}