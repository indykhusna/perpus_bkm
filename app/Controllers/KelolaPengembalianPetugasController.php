<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\PengembalianModel;
use App\Models\UserModel;
use App\Models\BukuModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class KelolaPengembalianPetugasController extends BaseController
{
    public function index() // Ini untuk data pengembalian yang SUDAH dikonfirmasi (selesai)
    {
        $modelPeminjaman = new PeminjamanModel();
        $modelUser = new UserModel();
        $modelBuku = new BukuModel();

        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');
        $keyword = $this->request->getGet('keyword');

        // Validasi jika hanya bulan atau hanya tahun yang dipilih
        if (($bulan && !$tahun) || (!$bulan && $tahun)) {
            session()->setFlashdata('error', 'Harap pilih bulan dan tahun secara bersamaan.');
            return redirect()->to('/petugas/kelola-pengembalian');
        }

        $builder = $modelPeminjaman->select('peminjaman.*, users.nama as nama_user, buku.judul as judul_buku')
                                ->join('users', 'users.id = peminjaman.user_id')
                                ->join('buku', 'buku.id = peminjaman.buku_id')
                                ->where('peminjaman.status', 'selesai'); // HANYA tampilkan status 'selesai'

        if ($bulan && $tahun) {
            $builder->where("MONTH(peminjaman.tanggal_kembali)", $bulan)
                    ->where("YEAR(peminjaman.tanggal_kembali)", $tahun);
        }

        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('users.nama', $keyword)
                    ->orLike('buku.judul', $keyword)
                    ->groupEnd();
        }

        $data['title'] = 'Data Pengembalian Selesai';
        $data['pengembalian'] = $builder->findAll();
        $data['selected_bulan'] = $bulan;
        $data['selected_tahun'] = $tahun;
        $data['keyword'] = $keyword;

        return view('petugas/data-pengembalian', $data);
    }

    public function pengajuanPengembalian() // Metode BARU untuk pengajuan pengembalian
    {
        $modelPeminjaman = new PeminjamanModel();
        $modelUser = new UserModel();
        $modelBuku = new BukuModel();

        $keyword = $this->request->getGet('keyword');

        $builder = $modelPeminjaman->select('peminjaman.*, users.nama as nama_user, buku.judul as judul_buku')
                                ->join('users', 'users.id = peminjaman.user_id')
                                ->join('buku', 'buku.id = peminjaman.buku_id')
                                ->where('peminjaman.status', 'dikembalikan'); // HANYA status 'dikembalikan' (menunggu konfirmasi)

        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('users.nama', $keyword)
                    ->orLike('buku.judul', $keyword)
                    ->groupEnd();
        }

        $data['title'] = 'Data Pengajuan Pengembalian';
        $data['pengajuan'] = $builder->findAll(); // Menggunakan nama variabel 'pengajuan'
        $data['keyword'] = $keyword;

        return view('petugas/data_pengajuan_pengembalian', $data); // Mengarahkan ke view baru
    }

    public function konfirmasi($id)
    {
        $peminjamanModel = new PeminjamanModel();
        $bukuModel = new BukuModel();

        $peminjaman = $peminjamanModel->find($id);

        if (!$peminjaman) {
            return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan.');
        }

        // Hanya proses jika statusnya 'dikembalikan' (menunggu konfirmasi dari anggota)
        if ($peminjaman['status'] !== 'dikembalikan') {
            return redirect()->back()->with('error', 'Peminjaman tidak dalam status menunggu konfirmasi pengembalian.');
        }

        // Update status peminjaman menjadi 'selesai'
        $peminjamanModel->update($id, ['status' => 'selesai']);

        // Kembalikan stok buku
        $buku = $bukuModel->find($peminjaman['buku_id']);
        if ($buku) {
            $bukuModel->update($buku['id'], ['stok' => $buku['stok'] + 1]);
        }

        return redirect()->to('/petugas/kelola-pengembalian')->with('success', 'Pengembalian buku berhasil dikonfirmasi dan stok buku dikembalikan.');
    }

    public function cetakPdf()
    {
        $modelPeminjaman = new PeminjamanModel();

        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');

        $builder = $modelPeminjaman->select('peminjaman.*, users.nama as nama_user, buku.judul as judul_buku')
                                ->join('users', 'users.id = peminjaman.user_id')
                                ->join('buku', 'buku.id = peminjaman.buku_id')
                                ->where('peminjaman.status', 'selesai'); // Hanya cetak yang sudah selesai

        if ($bulan && $tahun) {
            $builder->where("MONTH(peminjaman.tanggal_kembali)", $bulan)
                    ->where("YEAR(peminjaman.tanggal_kembali)", $tahun);
        }

        $data['pengembalian'] = $builder->findAll(); // Nama variabel diubah agar konsisten dengan view
        $data['judul_laporan'] = 'Laporan Pengembalian ' . ($bulan ? date('F', mktime(0, 0, 0, $bulan, 1)) : '') . ' ' . $tahun;


        $session = session();
        $data['nama_petugas_login'] = $session->get('nama');

        $html = view('petugas/data_pengembalian_pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("laporan pengembalian.pdf", ["Attachment" => 1]);
    }
}