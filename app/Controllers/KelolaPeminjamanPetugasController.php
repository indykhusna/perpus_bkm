<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\UserModel;
use App\Models\BukuModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class KelolaPeminjamanPetugasController extends BaseController
{
    public function index() // Ini untuk data peminjaman yang SUDAH disetujui/dipinjam/dikembalikan
    {
        $model = new PeminjamanModel();
        $modelUser = new UserModel();
        $modelBuku = new BukuModel();

        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');
        $keyword = $this->request->getGet('keyword');

        // Validasi jika hanya bulan atau hanya tahun yang dipilih
        if (($bulan && !$tahun) || (!$bulan && $tahun)) {
            session()->setFlashdata('error', 'Harap pilih bulan dan tahun secara bersamaan.');
            return redirect()->to('/petugas/kelola-peminjaman');
        }

        $builder = $model->select('peminjaman.*, users.nama as nama_user, users.no_hp, buku.judul as judul_buku')
                        ->join('users', 'users.id = peminjaman.user_id')
                        ->join('buku', 'buku.id = peminjaman.buku_id')
                        ->whereIn('peminjaman.status', ['dipinjam', 'dikembalikan', 'terlambat', 'selesai','pengajuan_pengembalian']); // HANYA tampilkan status ini

        if ($bulan && $tahun) {
            $builder->where("MONTH(tanggal_pinjam)", $bulan)
                    ->where("YEAR(tanggal_pinjam)", $tahun);
        }

        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('users.nama', $keyword)
                    ->orLike('buku.judul', $keyword)
                    ->groupEnd();
        }

        $data['title'] = 'Data Peminjaman Aktif'; // Judul berubah
        $data['peminjaman'] = $builder->findAll();
        $data['selected_bulan'] = $bulan;
        $data['selected_tahun'] = $tahun;
        $data['keyword'] = $keyword;
        $data['users'] = $modelUser->where('peran', 'anggota')->findAll();
        $data['buku'] = $modelBuku->where('stok !=', 0)->findAll();

        return view('petugas/data-peminjaman', $data);
    }

    public function pengajuanPeminjaman() // Metode BARU untuk pengajuan
    {
        $model = new PeminjamanModel();
        $modelUser = new UserModel();
        $modelBuku = new BukuModel();

        $keyword = $this->request->getGet('keyword');

        $builder = $model->select('peminjaman.*, users.nama as nama_user, users.no_hp, buku.judul as judul_buku')
                        ->join('users', 'users.id = peminjaman.user_id')
                        ->join('buku', 'buku.id = peminjaman.buku_id')
                        ->where('peminjaman.status', 'diajukan'); // HANYA status 'diajukan'

        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('users.nama', $keyword)
                    ->orLike('buku.judul', $keyword)
                    ->groupEnd();
        }

        $data['title'] = 'Data Pengajuan Peminjaman';
        $data['peminjaman'] = $builder->findAll();
        $data['keyword'] = $keyword;
        $data['users'] = $modelUser->where('peran', 'anggota')->findAll();
        $data['buku'] = $modelBuku->where('stok !=', 0)->findAll();

        return view('petugas/data_pengajuan_peminjaman', $data); // Mengarahkan ke view baru
    }

    public function create()
    {
        $userModel = new UserModel();
        $bukuModel = new BukuModel();

        $data['title'] = 'Tambah Peminjaman';
        $data['users'] = $userModel->where('peran', 'anggota')->findAll();
        $data['buku'] = $bukuModel->where('stok >', 0)->findAll();

        return view('petugas/create-peminjaman', $data);
    }

    public function store()
    {
        $model = new PeminjamanModel();

        $data = [
            'user_id'        => $this->request->getPost('user_id'),
            'buku_id'        => $this->request->getPost('buku_id'),
            'tanggal_pinjam' => $this->request->getPost('tanggal_pinjam'),
            'tanggal_kembali' => $this->request->getPost('tanggal_kembali'),
            'status'         => 'diajukan', // Default status saat membuat peminjaman baru
            'denda'          => $this->request->getPost('denda') ?? 0,
        ];

        if ($model->insert($data)) {
            // Kita TIDAK mengurangi stok buku di sini, stok akan dikurangi saat disetujui.
            return redirect()->to('/petugas/kelola-peminjaman/pengajuan')->with('success', 'Peminjaman berhasil ditambahkan sebagai pengajuan!');
        } else {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
    }

    public function edit($id)
    {
        $model = new PeminjamanModel();
        $userModel = new UserModel();
        $bukuModel = new BukuModel();

        $data['peminjaman'] = $model->find($id);
        if (!$data['peminjaman']) {
            return redirect()->to('/petugas/kelola-peminjaman')->with('error', 'Data tidak ditemukan.');
        }

        $data['users'] = $userModel->where('peran', 'anggota')->findAll();
        $data['buku'] = $bukuModel->findAll();
        $data['title'] = 'Edit Peminjaman';

        return view('petugas/edit-peminjaman', $data);
    }

    public function update($id)
    {
        $model = new PeminjamanModel();

        $data = [
            'user_id'        => $this->request->getPost('user_id'),
            'buku_id'        => $this->request->getPost('buku_id'),
            'tanggal_pinjam' => $this->request->getPost('tanggal_pinjam'),
            'tanggal_kembali' => $this->request->getPost('tanggal_kembali'),
            'status'         => $this->request->getPost('status'),
            'denda'          => $this->request->getPost('denda'),
        ];

        // Periksa jika status berubah menjadi 'dipinjam' dan stok perlu disesuaikan
        $oldPeminjaman = $model->find($id);
        if ($oldPeminjaman['status'] === 'diajukan' && $data['status'] === 'dipinjam') {
            $bukuModel = new BukuModel();
            $buku = $bukuModel->find($data['buku_id']);
            if ($buku['stok'] > 0) {
                $bukuModel->update($data['buku_id'], ['stok' => $buku['stok'] - 1]);
            } else {
                return redirect()->back()->withInput()->with('error', 'Stok buku tidak mencukupi untuk menyetujui peminjaman.');
            }
        }
        // Jika status berubah dari 'dipinjam' menjadi 'dikembalikan' atau 'dibatalkan', kembalikan stok
        if ($oldPeminjaman['status'] === 'dipinjam' && in_array($data['status'], ['pengajuan_pengembalian', 'dibatalkan'])) {
             $bukuModel = new BukuModel();
             $buku = $bukuModel->find($data['buku_id']);
             $bukuModel->update($data['buku_id'], ['stok' => $buku['stok'] + 1]);
        }

        if ($model->update($id, $data)) {
            return redirect()->to('/petugas/kelola-peminjaman')->with('success', 'Peminjaman berhasil diperbarui!');
        } else {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
    }

    public function delete($id)
    {
        $model = new PeminjamanModel();
        $peminjaman = $model->find($id);

        if ($peminjaman) {
            // Kembalikan stok buku hanya jika statusnya 'dipinjam'
            if ($peminjaman['status'] === 'dipinjam') {
                $bukuModel = new BukuModel();
                $buku = $bukuModel->find($peminjaman['buku_id']);
                $bukuModel->update($peminjaman['buku_id'], ['stok' => $buku['stok'] + 1]);
            }

            $model->delete($id);
            return redirect()->to('/petugas/kelola-peminjaman')->with('success', 'Peminjaman berhasil dihapus!');
        }

        return redirect()->to('/petugas/kelola-peminjaman')->with('error', 'Data tidak ditemukan.');
    }

    public function cetakPdf()
    {
        $model = new PeminjamanModel();

        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');

        $builder = $model->select('peminjaman.*, users.nama as nama_user, users.no_hp, buku.judul as judul_buku')
                        ->join('users', 'users.id = peminjaman.user_id')
                        ->join('buku', 'buku.id = peminjaman.buku_id')
                        ->whereIn('peminjaman.status', ['dipinjam', 'dikembalikan', 'terlambat', 'selesai','pengajuan_pengembalian']); // Hanya cetak yang sudah disetujui

        if ($bulan && $tahun) {
            $builder->where("MONTH(tanggal_pinjam)", $bulan)
                    ->where("YEAR(tanggal_pinjam)", $tahun);
        }

        $data['peminjaman'] = $builder->findAll();
        $data['judul_laporan'] = 'Laporan Peminjaman ' . ($bulan ? date('F', mktime(0, 0, 0, $bulan, 1)) : '') . ' ' . $tahun;

        $session = session();
        $data['nama_petugas_login'] = $session->get('nama');

        $html = view('petugas/data_peminjaman_pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("laporan_peminjaman.pdf", ["Attachment" => 1]);
    }

    public function cetakPdfPerAnggota($userId) 
    {
        $model = new PeminjamanModel();
        $userModel = new UserModel();

        $user = $userModel->find($userId);
        if (!$user) {
            return redirect()->back()->with('error', 'Anggota tidak ditemukan.');
        }

        $builder = $model->select('peminjaman.*, users.nama as nama_user, users.no_hp, buku.judul as judul_buku')
                        ->join('users', 'users.id = peminjaman.user_id')
                        ->join('buku', 'buku.id = peminjaman.buku_id')
                        ->where('peminjaman.user_id', $userId)
                        ->whereIn('peminjaman.status', ['dipinjam', 'dikembalikan', 'terlambat', 'selesai', 'pengajuan_pengembalian']);

        $data['peminjaman'] = $builder->findAll();
        $data['nama_anggota'] = $user['nama'];
        $data['nis_anggota'] = $user['nis'];
        $data['judul_laporan'] = 'Laporan Peminjaman ';

        $session = session();
        $data['nama_petugas_login'] = $session->get('nama');

        $html = view('petugas/data_peminjaman_per_anggota_pdf', $data); // Menggunakan view PDF baru

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("laporan Peminjaman " . url_title($user['nama']) . ".pdf", ["Attachment" => 1]);
    }


    public function setujui($id)
    {
        $peminjamanModel = new \App\Models\PeminjamanModel();
        $bukuModel = new \App\Models\BukuModel();

        $peminjaman = $peminjamanModel->find($id);
        if (!$peminjaman) {
            return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan.');
        }

        // Ambil data buku berdasarkan buku_id dari peminjaman
        $buku = $bukuModel->find($peminjaman['buku_id']);
        if (!$buku) {
            return redirect()->back()->with('error', 'Data buku tidak ditemukan.');
        }

        // Cek apakah stok buku masih tersedia
        if ($buku['stok'] <= 0) {
            return redirect()->back()->with('error', 'Stok buku tidak mencukupi.');
        }

        // Update status peminjaman
        $peminjamanModel->update($id, ['status' => 'dipinjam']);

        // Kurangi stok buku
        $bukuModel->update($buku['id'], ['stok' => $buku['stok'] - 1]);

        return redirect()->to('/petugas/kelola-peminjaman')->with('success', 'Peminjaman telah disetujui dan stok buku dikurangi.'); // Redirect ke halaman data peminjaman utama
    }

    public function tolak($id) // Metode BARU untuk menolak peminjaman
    {
        $peminjamanModel = new \App\Models\PeminjamanModel();

        $peminjaman = $peminjamanModel->find($id);
        if (!$peminjaman) {
            return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan.');
        }

        // Update status peminjaman menjadi 'ditolak'
        $peminjamanModel->update($id, ['status' => 'ditolak']);

        return redirect()->to('/petugas/kelola-peminjaman/pengajuan')->with('success', 'Pengajuan peminjaman telah ditolak.');
    }

}