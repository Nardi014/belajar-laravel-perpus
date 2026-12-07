<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpusTest extends TestCase
{
    use RefreshDatabase;
    public function test_cek_pinjam_buku_normal_berhasil(): void
    {
        $buku = Buku::updateOrCreate(
            ['kode_buku' => 'UJI-01'],
            ['judul_buku' => 'Pemrograman Laravel', 'penulis' => 'Budi', 'stok' => 5]
        );

        $response = $this->get('/perpus/cek-pinjam/UJI-01');

        $response->assertStatus(200);
        $response->assertSee('Pemrograman Laravel');
        $response->assertSee('Buku dapat dipinjam');

        $buku->delete();
    }

    public function test_error_handling_saat_stok_buku_habis(): void
    {
        $buku = Buku::updateOrCreate(
            ['kode_buku' => 'UJI-00'],
            ['judul_buku' => 'Buku Stok Kosong', 'penulis' => 'Ani', 'stok' => 0]
        );

        $response = $this->get('/perpus/cek-pinjam/UJI-00');

        $response->assertStatus(200);
        $response->assertSee('Stok buku sedang habis (0)');

        $buku->delete();
    }

    public function test_kode_buku_tidak_terdaftar_tampil_404(): void
    {
        $response = $this->get('/perpus/cek-pinjam/KODE-NGASAL-999');

        $response->assertStatus(404);
    }
}