<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class VerifikasiPetaniController extends Controller
{
    public function index()
    {
        $antrean = [
            ['kode' => 'VER-204', 'nama' => 'Rahmat Hidayat', 'blok' => 'Blok B', 'luas' => '3.4', 'dokumen' => 'KTP, SKT Kebun, Foto Lahan', 'status' => 'menunggu'],
            ['kode' => 'VER-205', 'nama' => 'Nurhayati', 'blok' => 'Blok C', 'luas' => '2.1', 'dokumen' => 'KTP, Surat Keterangan Desa', 'status' => 'menunggu'],
            ['kode' => 'VER-201', 'nama' => 'Bambang Sutrisno', 'blok' => 'Blok A', 'luas' => '5.0', 'dokumen' => 'KTP, Sertifikat Kebun', 'status' => 'disetujui'],
        ];

        return view('admin.verifikasi-petani.index', compact('antrean'));
    }
}