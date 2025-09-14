<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    /**
     * Menampilkan halaman login
     */
    public function login()
    {
        return view('auth/login', ['title' => 'Login - E-Library']);
    }

    public function attemptLogin()
    {
        $model = new UserModel(); // Memanggil model pengguna
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Cek data pengguna berdasarkan email
        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Cek status aktif jika peran anggota
            if ($user['peran'] == 'anggota' && $user['status'] != 'aktif') {
                return redirect()->back()->with('error', 'Akun Anda belum aktif. Silakan hubungi petugas.');
            }

            // Set session data
            session()->set([
                'id'         => $user['id'],
                'email'      => $user['email'],
                'nama'       => $user['nama'],
                'peran'      => $user['peran'],
                'isLoggedIn' => true,
            ]);

            // Jika pengguna adalah petugas, ambil data dashboard
        //     if ($user['peran'] == 'petugas') {
        //         $bukuModel = new \App\Models\BukuModel();
        //         $userAnggotaModel = new \App\Models\UserModel();
        //         $peminjamanModel = new \App\Models\PeminjamanModel();

        //         $dashboardData = [
        //             'total_buku'        => $bukuModel->countAll(),
        //             'total_anggota'     => $userAnggotaModel->countAll(),
        //             'anggota_nonaktif'    => $userAnggotaModel->countAllNonaktifAnggota(),
        //             'total_peminjaman'  => $peminjamanModel->countBy(['status' => 'dipinjam']),
        //             'total_pengembalian'=> $peminjamanModel->countBy(['status' => 'selesai']),
        //             'request_pinjam_buku' => $peminjamanModel->countBy(['status' => 'diajukan']),
        //             'grafik_harian'     => $peminjamanModel->getGrafikPeriode('day'),
        //             'grafik_bulanan'    => $peminjamanModel->getGrafikPeriode('month'),
        //             'grafik_tahunan'    => $peminjamanModel->getGrafikPeriode('year'),
        //             'buku_terpopuler'   => $peminjamanModel->getBukuTerpopuler(),
        //         ];

        //        return view('petugas/index', [
        //             'total_buku'          => $dashboardData['total_buku'],
        //             'total_anggota'       => $dashboardData['total_anggota'],
        //             'anggota_nonaktif'    => $dashboardData['anggota_nonaktif'],
        //             'total_peminjaman'    => $dashboardData['total_peminjaman'],
        //             'total_pengembalian'  => $dashboardData['total_pengembalian'],
        //             'request_pinjam_buku' => $dashboardData['request_pinjam_buku'],
        //             'grafik_harian'       => $dashboardData['grafik_harian'],
        //             'grafik_bulanan'      => $dashboardData['grafik_bulanan'],
        //             'grafik_tahunan'      => $dashboardData['grafik_tahunan'],
        //             'buku_terpopuler'     => $dashboardData['buku_terpopuler'],
        //         ]);

        //     } else {
        //         return redirect()->to('/anggota');
        //     }
        // }

                if ($user['peran'] == 'petugas') {
                // Ini akan terjadi jika petugas login dari halaman login anggota
                // Anda bisa tambahkan pesan peringatan atau redirect ke halaman login admin
                return redirect()->to('/login_admin')->with('error', 'Petugas silahkan login disini');
            } else {
                return redirect()->to('/anggota')->with('success', 'Login berhasil!');
            }
        }

        // Jika login gagal
        return redirect()->back()->with('error', '( Email / Password salah ) / Status Nonaktif');
    }

    /**
     * Menampilkan halaman pendaftaran
     */
    public function register()
    {
        return view('auth/register', ['title' => 'Daftar - E-Library']);
    }

    public function attemptRegister()
    {
        // Ambil input termasuk no_hp
        $data = $this->request->getPost(['nis', 'name', 'email', 'no_hp', 'password', 'confirm_password']);

        // Validasi sisi server
        if ($data['password'] !== $data['confirm_password']) {
            session()->setFlashdata('error', 'Kata sandi tidak cocok.');
            return redirect()->back()->withInput();
        }
        if (!empty($data['nis']) && strlen($data['nis']) !== 10) {
            session()->setFlashdata('error', 'NIS harus 8 karakter.');
            return redirect()->back()->withInput();
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            session()->setFlashdata('error', 'Email tidak valid.');
            return redirect()->back()->withInput();
        }
        if (strlen($data['password']) < 6) {
            session()->setFlashdata('error', 'Kata sandi minimal 6 karakter.');
            return redirect()->back()->withInput();
        }

        // Validasi no_hp: wajib, harus mulai dengan 08, dan 10-13 digit
        if (empty($data['no_hp']) || !preg_match('/^08\d{8,11}$/', $data['no_hp'])) {
            session()->setFlashdata('error', 'Nomor HP tidak valid. Harus dimulai dengan 08 dan 10-13 digit.');
            return redirect()->back()->withInput();
        }

        $userModel = new UserModel();

        if (!empty($data['nis']) && $userModel->where('nis', $data['nis'])->first()) {
            session()->setFlashdata('error', 'NIS sudah terdaftar.');
            return redirect()->back()->withInput();
        }
        if ($userModel->where('email', $data['email'])->first()) {
            session()->setFlashdata('error', 'Email sudah terdaftar.');
            return redirect()->back()->withInput();
        }

        // Simpan data user, termasuk no_hp
        $userModel->save([
            'nis' => $data['nis'],
            'nama' => $data['name'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'],
            'password' => $data['password'],
            'peran' => 'anggota',
            'status' => 'nonaktif'
        ]);

        session()->setFlashdata('success', 'Pendaftaran berhasil! Tunggu validasi dari petugas.');
        return redirect()->to('/login');
    }

        public function login_admin()
    {
        return view('auth/login_admin', ['title' => 'Login Admin - E-Library']);
    }

    public function attemptLoginAdmin()
    {
        $model = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        // Cek pengguna dan verifikasi password
        if ($user && password_verify($password, $user['password'])) {
            // Pastikan peran adalah 'petugas'
            if ($user['peran'] == 'petugas') {
                // Set session data untuk admin
                session()->set([
                    'id'         => $user['id'],
                    'email'      => $user['email'],
                    'nama'       => $user['nama'],
                    'peran'      => $user['peran'],
                    'isLoggedIn' => true,
                ]);

                // Ambil data dashboard jika peran petugas
                $bukuModel = new \App\Models\BukuModel();
                $userAnggotaModel = new \App\Models\UserModel();
                $peminjamanModel = new \App\Models\PeminjamanModel();

                $dashboardData = [
                    'total_buku'        => $bukuModel->countAll(),
                    'total_anggota'     => $userAnggotaModel->where('peran', 'anggota')->countAllResults(), // Hitung hanya anggota
                    'anggota_nonaktif'  => $userAnggotaModel->countAllNonaktifAnggota(),
                    'total_peminjaman'  => $peminjamanModel->countBy(['status' => 'dipinjam']),
                    'total_pengembalian'=> $peminjamanModel->countBy(['status' => 'selesai']),
                    'request_pinjam_buku' => $peminjamanModel->countBy(['status' => 'diajukan']),
                    'grafik_harian'     => $peminjamanModel->getGrafikPeriode('day'),
                    'grafik_bulanan'    => $peminjamanModel->getGrafikPeriode('month'),
                    'grafik_tahunan'    => $peminjamanModel->getGrafikPeriode('year'),
                    'buku_terpopuler'   => $peminjamanModel->getBukuTerpopuler(),
                ];

                session()->setFlashdata('success', 'Login berhasil!');
                return view('petugas/index', [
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
                ]);
            } else {
                // Jika bukan petugas, mungkin dia anggota mencoba login di halaman 
                return redirect()->to('/anggota')->with('error', 'Anggota silahkan login disini');
            }
        }

        // Jika login gagal (email/password salah atau user tidak ditemukan)
        return redirect()->back()->with('error', 'Email atau password salah.');
    }

    /**
     * Logout pengguna
     */
    public function logout()
    {
        session()->destroy(); // Hapus semua data session
        return redirect()->to('/'); // Kembali ke halaman login
    }

     public function logout_admin()
    {
        session()->destroy(); // Hapus semua data session
        return redirect()->to('/login_admin'); // Kembali ke halaman loginadmin
    }
}
