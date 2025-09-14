<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\UserModel;
use App\Models\PeminjamanModel;
use App\Models\PengembalianModel;

class AnggotaController extends BaseController
{
    // public function index()
    // {

    //     $bukuModel = new BukuModel();
    //     $peminjamanModel = new PeminjamanModel();
    //     $userModel = new UserModel();

    //     $buku = $bukuModel->select('buku.*')
    //                            ->where('stok != 0')
    //                            ->findAll();

    //     $user = $userModel->find(session()->get('user_id'));

    //     $data = [
    //         'title' => 'Detail Buku',
    //         'buku' => $buku,
    //         'user' => $user,
    //     ];

    //     return view('anggota/index', $data);
    // }

    public function index()
    {
        $bukuModel = new BukuModel();
        $userModel = new UserModel();

        $keyword = $this->request->getGet('keyword');
        $kategori = $this->request->getGet('kategori');

        if ($keyword || $kategori) {
            $builder = $bukuModel->select('buku.*, kategori_buku.nama_kategori')
                ->join('kategori_buku', 'kategori_buku.id = buku.kategori_id')
                ->where('stok !=', 0);

            if ($keyword) {
                $builder->groupStart()
                    ->like('buku.judul', $keyword)
                    ->orLike('buku.penulis', $keyword)
                    ->groupEnd();
            }

            if ($kategori) {
                $builder->where('kategori_buku.nama_kategori', $kategori);
            }

            $buku = $builder->findAll();
        } else {
            $buku = $bukuModel->select('buku.*, kategori_buku.nama_kategori')
                ->join('kategori_buku', 'kategori_buku.id = buku.kategori_id')
                ->where('stok !=', 0)
                ->findAll();
        }

        // Ambil semua kategori untuk dropdown
        $kategoriList = $bukuModel->db->table('kategori_buku')->get()->getResultArray();

        $user = $userModel->find(session()->get('user_id'));

        return view('anggota/index', [
            'title' => 'Daftar Buku',
            'buku' => $buku,
            'user' => $user,
            'kategoriList' => $kategoriList,
        ]);
    }

    public function detail($id)
    {
        $bukuModel = new BukuModel();
        $peminjamanModel = new PeminjamanModel();
        $userModel = new UserModel();

        // Fetch the specific book
       $buku = $bukuModel->select('buku.*, kategori_buku.nama_kategori')
                ->join('kategori_buku', 'kategori_buku.id = buku.kategori_id')
                ->where('buku.id', $id)
                ->first();

        if (!$buku) {
            return redirect()->to('/anggota/index')->with('error', 'Buku tidak ditemukan.');
        }

        // Fetch similar books (same category, excluding the current book)
       $similarBooks = $bukuModel->select('buku.*, kategori_buku.nama_kategori')
        ->join('kategori_buku', 'kategori_buku.id = buku.kategori_id')
        ->where('buku.stok !=', 0)
        ->where('buku.id !=', $id)
        ->where('buku.kategori_id', $buku['kategori_id'])
        ->limit(4)
        ->findAll();

        $user = $userModel->find(session()->get('user_id'));

        $data = [
            'title' => 'Detail Buku - ' . $buku['judul'],
            'buku' => $buku,
            'user' => $user,
            'similarBooks' => $similarBooks,
        ];

        return view('anggota/detail', $data);
    }

    public function borrow($id)
    {
        $bukuModel = new BukuModel();
        $peminjamanModel = new PeminjamanModel();
        $userId = session()->get('id');

        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $buku = $bukuModel->find($id);
        if (!$buku || $buku['stok'] <= 0) {
            return redirect()->back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        $data = [
            'user_id' => $userId,
            'buku_id' => $id,
            'tanggal_pinjam' => date('Y-m-d'),
            'tanggal_kembali' => date('Y-m-d', strtotime('+7 days')),
            'status' => 'diajukan', // status menunggu persetujuan admin
            'denda' => 0,
        ];

        if ($peminjamanModel->insert($data)) {
            // Jangan kurangi stok di sini
            return redirect()->to("/anggota/detail/$id")->with('success', 'Permintaan peminjaman berhasil diajukan. Menunggu persetujuan petugas.');
        } else {
            return redirect()->back()->with('error', 'Gagal mengajukan peminjaman.');
        }
    }

    public function historyPeminjaman()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $peminjamanModel = new PeminjamanModel();

        $pinjaman = $peminjamanModel
            ->select('peminjaman.id, buku.cover, buku.judul, peminjaman.denda ,peminjaman.tanggal_pinjam, peminjaman.tanggal_kembali, peminjaman.status AS status_pengembalian')
            ->join('buku', 'buku.id = peminjaman.buku_id')
            ->where('peminjaman.user_id', $userId)
            ->orderBy('peminjaman.created_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'History Peminjaman',
            'pinjaman' => $pinjaman,
        ];

        return view('anggota/historypeminjaman', $data);
    }

    // public function ajukanPengembalian($peminjamanId)
    // {
    //     $peminjamanModel = new \App\Models\PeminjamanModel();
    //     $pengembalianModel = new \App\Models\PengembalianModel();

    //     $peminjaman = $peminjamanModel->find($peminjamanId);

    //     if (!$peminjaman) {
    //         return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan.');
    //     }

    //     // Cek apakah sudah pernah mengajukan pengembalian
    //     $existing = $pengembalianModel->where('peminjaman_id', $peminjamanId)->first();
    //     if ($existing) {
    //         return redirect()->back()->with('error', 'Sudah melakukan pengembalian.');
    //     }

    //     // Hitung denda jika terlambat
    //     $tanggalKembali = strtotime($peminjaman['tanggal_kembali']);
    //     $tanggalHariIni = strtotime(date('Y-m-d'));

    //     $dendaPerHari = 2000;
    //     $denda = 0;
    //     if ($tanggalHariIni > $tanggalKembali) {
    //         $selisihHari = floor(($tanggalHariIni - $tanggalKembali) / (60 * 60 * 24));
    //         $denda = $selisihHari * $dendaPerHari;
    //     }

    //     // Insert data pengembalian
    //     $pengembalianModel->insert([
    //         'peminjaman_id' => $peminjamanId,
    //         'tanggal_kembali' => date('Y-m-d'),
    //         'bukti_pengembalian' => null, // misal nanti diupload manual
    //         'created_at' => date('Y-m-d H:i:s'),
    //     ]);

    //     // Update denda dan status pengembalian di tabel peminjaman
    //     $peminjamanModel->update($peminjamanId, [
    //         'denda' => $denda,
    //         'status' => 'pengajuan_pengembalian', // dikembalikan artinya sudah mengajukan pengembalian
    //     ]);

    //     $pesan = 'Pengembalian berhasil diajukan.';
    //     if ($denda > 0) {
    //         $pesan .= ' Anda terkena denda sebesar Rp ' . number_format($denda, 0, ',', '.');
    //     }

    //     return redirect()->back()->with('success', $pesan);
    // }

    public function ajukanPengembalian($peminjamanId)
{
    $peminjamanModel = new \App\Models\PeminjamanModel();
    // $pengembalianModel = new \App\Models\PengembalianModel(); // Model ini tidak perlu diinstansiasi di sini

    $peminjaman = $peminjamanModel->find($peminjamanId);

    if (!$peminjaman) {
        return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan.');
    }

    // Cek apakah statusnya sudah 'dikembalikan' atau 'selesai'
    if ($peminjaman['status'] === 'dikembalikan' || $peminjaman['status'] === 'selesai') {
        return redirect()->back()->with('error', 'Buku ini sudah dalam proses pengembalian atau sudah dikembalikan.');
    }

    // Hitung denda jika terlambat
    $tanggalKembali = strtotime($peminjaman['tanggal_kembali']);
    $tanggalHariIni = strtotime(date('Y-m-d'));

    $dendaPerHari = 2000;
    $denda = 0;
    if ($tanggalHariIni > $tanggalKembali) {
        $selisihHari = floor(($tanggalHariIni - $tanggalKembali) / (60 * 60 * 24));
        $denda = $selisihHari * $dendaPerHari;
    }

    // Update denda dan status pengembalian di tabel peminjaman
    // Status diubah menjadi 'dikembalikan' (menunggu konfirmasi petugas)
    $peminjamanModel->update($peminjamanId, [
        'denda' => $denda,
        'status' => 'dikembalikan', // Status diubah untuk menunggu konfirmasi petugas
    ]);

    $pesan = 'Pengembalian berhasil diajukan ! Harap kembalikan buku ke perpustakaan.';
    if ($denda > 0) {
        $pesan .= ' Anda dikenakan denda sebesar Rp ' . number_format($denda, 0, ',', '.');
    }

    return redirect()->back()->with('success', $pesan);
}


}