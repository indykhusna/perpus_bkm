<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\UserModel;
use App\Models\PeminjamanModel;

class PetugasController extends BaseController
{
    public function index()
    {
        $bukuModel = new BukuModel();
        $userAnggotaModel = new UserModel();
        $peminjamanModel = new PeminjamanModel();

       $dashboardData = [
            'total_buku'        => $bukuModel->countAll(),
            'total_anggota'     => $userAnggotaModel->countAllAnggota(),
            'anggota_nonaktif'    => $userAnggotaModel->countAllNonaktifAnggota(),
            'total_peminjaman'  => $peminjamanModel->countBy(['status' => 'dipinjam']),
            'total_pengembalian' => $peminjamanModel->countBy(['status' => 'selesai']),
            'request_pinjam_buku' => $peminjamanModel->countBy(['status' => 'diajukan']),
            'grafik_harian'     => $peminjamanModel->getGrafikPeriode('day'),
            'grafik_bulanan'    => $peminjamanModel->getGrafikPeriode('month'),
            'grafik_tahunan'    => $peminjamanModel->getGrafikPeriode('year'),
            'buku_terpopuler'   => $peminjamanModel->getBukuTerpopuler(), // Judul/Kategori
            'anggota_belum_diverifikasi' => $userAnggotaModel->getAnggotaBelumDiverifikasi(),
            'request_pinjam_buku_list' => $peminjamanModel->getRequestPinjamBuku(),
            // 'request_pengembalian_buku' => $peminjamanModel->countBy(['status' => 'dikembalikan']),

        ];

        //  return view('petugas/index', [
        //     'title' => 'Petugas Dashboard',
        //     'dashboardData' => $dashboardData
        // ]);

        return view('petugas/index', [
            'title' => 'Petugas Dashboard',
            'total_buku'          => $dashboardData['total_buku'],
            'total_anggota'       => $dashboardData['total_anggota'],
            'anggota_nonaktif'    => $dashboardData['anggota_nonaktif'],
            'total_peminjaman'    => $dashboardData['total_peminjaman'],
            'total_pengembalian'  => $dashboardData['total_pengembalian'],
            'request_pinjam_buku' => $dashboardData['request_pinjam_buku'],
            'grafik_harian'       => $dashboardData['grafik_harian'],
            'grafik_bulanan'      => $dashboardData['grafik_bulanan'],
            'grafik_tahunan'      => $dashboardData['grafik_tahunan'],
            'buku_terpopuler'     => $dashboardData['buku_terpopuler'],
            'anggota_belum_diverifikasi' => $dashboardData['anggota_belum_diverifikasi'],
            'request_pinjam_buku_list' => $dashboardData['request_pinjam_buku_list'],
            // 'request_pengembalian_buku' => $dashboardData['request_pengembalian_buku'], // Kirim data ini ke view

        ]);

    }
}
