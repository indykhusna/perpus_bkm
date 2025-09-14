<?php

namespace App\Controllers;

use App\Models\UserModel; // Asumsi UserModel mengelola data anggota (users)
use Dompdf\Dompdf;
use Dompdf\Options;

class AnggotaPetugasController extends BaseController
{
    protected $userModel; // Ganti $model menjadi $userModel agar lebih jelas

    public function __construct()
    {
        $this->userModel = new UserModel(); // Inisialisasi UserModel di constructor
    }

    // Method untuk menampilkan daftar anggota aktif (halaman utama kelola-anggota)
    public function index()
    {
        $data['title'] = 'Data Anggota Aktif';
        $keyword = $this->request->getVar('keyword');
        $filter_status = $this->request->getVar('status_filter');

        // Mulai query builder dari model
        $anggotaQuery = $this->userModel->where('peran', 'anggota');

        // Default: hanya tampilkan anggota aktif jika tidak ada filter status yang spesifik
        if (empty($filter_status) || $filter_status === 'aktif') {
            $anggotaQuery->where('status', 'aktif');
        } else if ($filter_status === 'nonaktif') {
            // Jika filter_status adalah 'nonaktif', tampilkan yang nonaktif
            $anggotaQuery->where('status', 'nonaktif');
        }
        // Jika filter_status kosong, berarti '-- Semua Status --' dipilih, tidak perlu kondisi WHERE status tambahan.

        // Terapkan filter pencarian (keyword)
        if ($keyword) {
            $anggotaQuery->groupStart() // Mulai grouping untuk kondisi OR
                         ->like('nama', $keyword)
                         ->orLike('nis', $keyword)
                         ->orLike('email', $keyword)
                         ->groupEnd(); // Akhiri grouping
        }

        // Ambil data anggota setelah filter/pencarian diterapkan
        $data['anggota'] = $anggotaQuery->findAll();

        // Kirim keyword dan filter_status ke view agar nilainya tetap di form
        $data['keyword'] = $keyword;
        $data['filter_status'] = $filter_status;

        // Pastikan nama view sesuai dengan lokasi file Anda (data_anggota.php)
        return view('petugas/data-anggota', $data);
    }

    // Method baru untuk menampilkan pengajuan anggota (status 'nonaktif')
    public function pengajuan()
    {
        $data['title'] = 'Pengajuan Anggota Baru';
        $keyword = $this->request->getVar('keyword');

        $pengajuanQuery = $this->userModel->where('peran', 'anggota')
                                         ->where('status', 'nonaktif'); // Hanya anggota dengan status 'nonaktif'

        if ($keyword) {
            $pengajuanQuery->groupStart()
                           ->like('nama', $keyword)
                           ->orLike('nis', $keyword)
                           ->orLike('email', $keyword)
                           ->groupEnd();
        }

        $data['pengajuan_anggota'] = $pengajuanQuery->findAll();
        $data['keyword'] = $keyword;

        // Pastikan nama view sesuai dengan lokasi file Anda (data_pengajuan_anggota.php)
        return view('petugas/data_pengajuan_anggota', $data);
    }

    public function create()
    {
        // Sepertinya ini adalah view untuk form tambah anggota, bukan proses store
        $data['title'] = 'Tambah Anggota';
        return view('petugas/create-anggota', $data); // Asumsi ada view create-anggota.php
    }

    public function store()
    {
        // Validasi input
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]', // Pastikan nama tabel di is_unique benar (users atau anggota)
            'password' => 'required|min_length[6]',
            'nis'      => 'required|is_unique[users.nis]', // Sesuaikan dengan aturan NIS Anda
            'status'   => 'required|in_list[aktif,nonaktif]',
            'no_hp'    => 'required|numeric|min_length[10]|max_length[15]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'      => $this->request->getPost('nama'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT), // Hash password
            'peran'     => 'anggota',
            'nis'       => $this->request->getPost('nis'),
            'status'    => $this->request->getPost('status'), // Status dari form
            'no_hp'     => $this->request->getPost('no_hp'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($this->userModel->insert($data)) {
            return redirect()->to('/petugas/kelola-anggota')->with('success', 'Anggota berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan anggota.');
        }
    }

    public function edit($id)
    {
        $data['anggota'] = $this->userModel->find($id);

        if (!$data['anggota'] || $data['anggota']['peran'] !== 'anggota') {
            return redirect()->to('/petugas/kelola-anggota')->with('error', 'Data anggota tidak ditemukan.');
        }

        $data['title'] = 'Edit Anggota';
        return view('petugas/edit-anggota', $data); // Asumsi ada view edit-anggota.php
    }

     public function update($id)
    {
        // --- LANGKAH 1 DEBUGGING: Verifikasi ID dari URL ---
        // dd('ID yang diterima di update method: ' . $id); // Ini akan menghentikan eksekusi dan menampilkan ID

        $anggota = $this->userModel->find($id);
        if (!$anggota) {
            return redirect()->back()->with('error', 'Anggota tidak ditemukan.');
        }

        // --- LANGKAH 2 DEBUGGING: Verifikasi data POST dari form ---
        // dd($this->request->getPost()); // Ini akan menghentikan eksekusi dan menampilkan semua data POST

        // --- LANGKAH 3 DEBUGGING: Verifikasi data anggota asli dari DB ---
        // dd($anggota); // Bandingkan dengan data POST

        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[100]|is_unique[users.email,id,' . $id . ']',
            'nis'      => 'permit_empty|exact_length[10]|is_unique[users.nis,id,' . $id . ']', 
            'status'   => 'required|in_list[aktif,nonaktif]',
            'peran'    => 'required|in_list[anggota,petugas,admin]',
            'no_hp'    => 'required|numeric|min_length[10]|max_length[15]',
        ];

        // Validasi password hanya jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password'] = 'min_length[6]';
        }

        // --- LANGKAH 4 DEBUGGING: Verifikasi aturan validasi yang dibentuk ---
        // dd($rules); // Periksa apakah string `is_unique` terbentuk dengan benar

        if (!$this->validate($rules)) {
            // Tampilkan error validasi ke view
            return redirect()->to('/petugas/kelola-anggota/edit/' . $id)
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $dataToUpdate = [
            'nama'      => $this->request->getPost('nama'),
            'email'     => $this->request->getPost('email'),
            'nis'       => $this->request->getPost('nis'),
            'status'    => $this->request->getPost('status'),
            'peran'     => $this->request->getPost('peran'),
            'no_hp'     => $this->request->getPost('no_hp'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (!empty($password)) {
            $dataToUpdate['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // --- LANGKAH 5 DEBUGGING: Verifikasi data yang akan diupdate ke database ---
        // dd($dataToUpdate); // Lihat semua data yang siap untuk update

        if ($this->userModel->update($id, $dataToUpdate)) {
            return redirect()->to('/petugas/kelola-anggota')->with('success', 'Anggota berhasil diperbarui!');
        } else {
            // Ini akan menangkap error dari model (jika ada masalah DB atau validasi internal model yang terlewat)
            return redirect()->to('/petugas/kelola-anggota/edit/' . $id)
                             ->withInput()
                             ->with('errors', $this->userModel->errors());
        }
    }


    public function delete($id)
    {
        $anggota = $this->userModel->find($id);
        if (!$anggota) {
            return redirect()->back()->with('error', 'Anggota tidak ditemukan.');
        }

        if ($this->userModel->delete($id)) {
            return redirect()->to('/petugas/kelola-anggota')->with('success', 'Anggota berhasil dihapus!');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus anggota.');
        }
    }

    // Method untuk mengonfirmasi anggota baru (mengubah status dari 'nonaktif' menjadi 'aktif')
    public function konfirmasi($id = null)
    {
        if ($id === null) {
            return redirect()->back()->with('error', 'ID anggota tidak ditemukan.');
        }

        $anggota = $this->userModel->find($id);

        if (!$anggota) {
            return redirect()->back()->with('error', 'Anggota tidak ditemukan.');
        }

        // Pastikan statusnya masih 'nonaktif' sebelum dikonfirmasi
        if ($anggota['status'] !== 'nonaktif') {
            return redirect()->back()->with('error', 'Anggota ini sudah aktif atau dalam status lain.');
        }

        $data = [
            'status' => 'aktif',
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->userModel->update($id, $data)) {
            return redirect()->to('/petugas/kelola-anggota')->with('success', 'Anggota berhasil dikonfirmasi dan dipindahkan ke daftar anggota aktif.');
        } else {
            return redirect()->back()->with('error', 'Gagal mengonfirmasi anggota.');
        }
    }

    // Method untuk menolak pengajuan anggota (menghapus)
    public function tolak($id = null)
    {
        if ($id === null) {
            return redirect()->back()->with('error', 'ID anggota tidak ditemukan.');
        }

        $anggota = $this->userModel->find($id);
        if (!$anggota) {
            return redirect()->back()->with('error', 'Anggota tidak ditemukan.');
        }

        // Opsional: Anda bisa menambahkan kondisi untuk memastikan statusnya 'nonaktif'
        if ($anggota['status'] !== 'nonaktif') {
            return redirect()->back()->with('error', 'Hanya pengajuan anggota nonaktif yang bisa ditolak.');
        }

        if ($this->userModel->delete($id)) {
            return redirect()->to('/petugas/kelola-anggota/pengajuan')->with('success', 'Pengajuan anggota berhasil ditolak dan dihapus.');
        } else {
            return redirect()->back()->with('error', 'Gagal menolak pengajuan anggota.');
        }
    }

    public function cetakPdf()
    {
        $model = new UserModel();
        // Anda mungkin ingin menambahkan filter untuk PDF juga, misalnya hanya yang aktif
        $data['anggota'] = $model->where('peran', 'anggota')->where('status', 'aktif')->findAll();

        $session = session();
        $data['nama_petugas_login'] = $session->get('nama');

        $html = view('petugas/data_anggota_pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("data anggota.pdf", ["Attachment" => 1]);
    }
}