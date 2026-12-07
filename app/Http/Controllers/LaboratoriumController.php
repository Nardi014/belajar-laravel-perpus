<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $daftarLab = Laboratorium::ambilSemuaLab();
        $totalPc = 0;

        foreach ($daftarLab as $lab) {
            $totalPc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'daftar_lab' => $daftarLab,
            'total_pc' => $totalPc,
            'filter_aktif' => 'Semua'
        ]);
    }

    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data laboratorium tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    public function statusLab($status = 'Tersedia')
    {
        $daftarLab = Laboratorium::filterBerdasarkanStatus($status);
        $totalPc = 0;

        foreach ($daftarLab as $lab) {
            $totalPc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'daftar_lab' => $daftarLab,
            'total_pc' => $totalPc,
            'filter_aktif' => $status
        ]);
    }
}