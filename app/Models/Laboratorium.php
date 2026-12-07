<?php

namespace App\Models;

class Laboratorium
{
    private static $daftarLab = [
        [
            'kode_lab' => 'LAB-01',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Ahmad Fauzi, M.Kom.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => '35 PC Core i5, Proyektor, AC, Papan Tulis, VS Code & Laragon'
        ],
        [
            'kode_lab' => 'LAB-02',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Dedi Kurniawan, M.T.',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => '30 PC, Router Mikrotik, Switch Cisco, Crimping Tool, Rack Server'
        ],
        [
            'kode_lab' => 'LAB-03',
            'nama_lab' => 'Lab Basis Data & Sistem Informasi',
            'penanggung_jawab' => 'Siti Rahma, M.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '40 PC Core i5, Server Lokal MySQL, Proyektor, AC'
        ],
        [
            'kode_lab' => 'LAB-04',
            'nama_lab' => 'Lab Multimedia & Desain',
            'penanggung_jawab' => 'Rendra Wijaya, S.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Tersedia',
            'fasilitas' => '25 PC GPU RTX, Monitor IPS 24 inch, Pen Tablet, Speaker'
        ],
        [
            'kode_lab' => 'LAB-05',
            'nama_lab' => 'Lab Kecerdasan Buatan & IoT',
            'penanggung_jawab' => 'Dr. Hendra Pratama',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '20 PC RAM 32GB, Kit Arduino & ESP32, Sensor IoT, Soldering Station'
        ],
    ];

    public static function ambilSemuaLab()
    {
        return self::$daftarLab;
    }

    public static function cariKodeLab($kode)
    {
        foreach (self::$daftarLab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }

        return null;
    }

    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftarLab as $lab) {
            if (stripos($lab['status'], $status) !== false) {
                $hasil[] = $lab;
            }
        }

        return $hasil;
    }
}