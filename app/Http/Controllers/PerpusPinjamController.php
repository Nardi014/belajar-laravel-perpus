<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusPinjamController extends Controller
{
    public function cekPinjam(Request $request, $kode)
    {
        $buku = Buku::where('kode_buku', $kode)->first();

        if (!$buku) {
            Log::warning("Kode buku tidak ditemukan saat cek pinjam: {$kode}");
            abort(404, "Buku dengan kode {$kode} tidak terdaftar di perpustakaan.");
        }

        if ($request->query('debug') == '1') {
            dd([
                'kode_dicek' => $kode,
                'data_buku' => $buku->toArray(),
            ]);
        }

        try {
            $jumlahPinjam = (int) $request->query('jumlah', 1);

            if ($jumlahPinjam <= 0) {
                throw new \Exception('Jumlah peminjaman minimal 1 buku.');
            }

            if ($buku->stok <= 0) {
                throw new \Exception('Stok buku sedang habis (0), tidak bisa dipinjam.');
            }

            if ($jumlahPinjam > $buku->stok) {
                throw new \Exception("Stok tidak cukup. Tersedia hanya {$buku->stok} eksemplar.");
            }

            $sisaStok = $buku->stok - $jumlahPinjam;
            Log::info("Cek pinjam valid untuk buku {$kode}", ['sisa_stok' => $sisaStok]);

            return view('perpus_pinjam_hasil', [
                'buku' => $buku,
                'jumlah_pinjam' => $jumlahPinjam,
                'sisa_stok' => $sisaStok,
                'pesan_error' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Gagal cek pinjam buku {$kode}: " . $e->getMessage());

            return view('perpus_pinjam_hasil', [
                'buku' => $buku,
                'jumlah_pinjam' => 0,
                'sisa_stok' => $buku->stok,
                'pesan_error' => $e->getMessage(),
            ]);
        }
    }
}