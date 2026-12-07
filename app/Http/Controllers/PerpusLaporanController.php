<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PerpusLaporanController extends Controller{   
     private function ambilDataBuku($status = 'Semua', $cari = '', $urut = 'kode_asc')
    {
         // Whitelist sorting untuk mencegah SQL Injection pada ORDER BY
         $opsiUrut = [
            'kode_asc'   => ['kode_buku', 'asc'],
            'judul_asc'  => ['judul_buku', 'asc'],
            'judul_desc' => ['judul_buku', 'desc'],
            'stok_asc'   => ['stok', 'asc'],
            'stok_desc'  => ['stok', 'desc'],
            ];
            if (!array_key_exists($urut, $opsiUrut)) {
                $urut = 'kode_asc';       
                 }       
                
        $query = Buku::query();
         if ($status === 'Tersedia') {
             $query->where('stok', '>', 0);
             } elseif ($status === 'Habis') {
                 $query->where('stok', '<=', 0);               
                 }

                 // Pencarian aman dengan Eloquent Parameter Binding (anti SQL Injection)
                 if ($cari !== '') {
                     $query->where(function ($q) use ($cari) {
                        $q->where('kode_buku', 'like', "%{$cari}%")
                         ->orWhere('judul_buku', 'like', "%{$cari}%")
                         ->orWhere('penulis', 'like', "%{$cari}%");
                          });
                          }
                          
                          [$kolomUrut, $arahUrut] = $opsiUrut[$urut];
                          return $query->orderBy($kolomUrut, $arahUrut)->get();
                          }

    public function index(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $cari   = trim((string) $request->query('cari', ''));
        $urut   = $request->query('urut', 'kode_asc');

        $daftarBuku = $this->ambilDataBuku($status, $cari, $urut);
        $totalStok  = $daftarBuku->sum('stok');

        return view('perpus_laporan', [
            'daftar_buku'  => $daftarBuku,
            'status_aktif' => $status,
            'total_stok'   => $totalStok,
            'cari'         => $cari,
            'urut'         => $urut,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode = $request->query('mode', 'download');
        $daftarBuku = $this->ambilDataBuku($status);
        $totalStok = $daftarBuku->sum('stok');

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'daftar_buku' => $daftarBuku,
            'status_aktif' => $status,
            'total_stok' => $totalStok,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Buku-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($namaFile);
        }

        return $pdf->download($namaFile);
    }

    public function exportExcel(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $daftarBuku = $this->ambilDataBuku($status);
        $totalStok = $daftarBuku->sum('stok');

        $namaFile = 'Laporan-Buku-' . $status . '-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$namaFile\"",
        ];

        return response()->streamDownload(function () use ($daftarBuku, $totalStok) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok', 'Status'], ';');

            $no = 1;
            foreach ($daftarBuku as $b) {
                fputcsv($handle, [
                    $no++,
                    $b->kode_buku,
                    $b->judul_buku,
                    $b->penulis,
                    $b->stok,
                    $b->stok > 0 ? 'Tersedia' : 'Habis'
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', 'TOTAL JUDUL BUKU', $daftarBuku->count(), '', ''], ';');
            fputcsv($handle, ['', '', 'TOTAL EKSEMPLAR STOK', $totalStok, '', ''], ';');

            fclose($handle);
        }, $namaFile, $headers);
    }
}