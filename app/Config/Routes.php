<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('tentang', 'Home::tentang');
$routes->get('/kategori/(:any)', 'Home::filter/$1');
$routes->get('cari', 'Home::cari');
$routes->get('/login', 'AuthController::login');
$routes->get('/login_admin', 'AuthController::login_admin');
$routes->post('/login_admin', 'AuthController::attemptLoginAdmin');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::attemptRegister');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/logout_admin', 'AuthController::logout_admin');


// Rute untuk dashboard berdasarkan role
$routes->get('/petugas', 'PetugasController::index', ['filter' => 'auth:petugas']);
$routes->get('/anggota', 'AnggotaController::index', ['filter' => 'auth:anggota']);

// Rute untuk crud anggota
$routes->group('petugas', function($routes) {
    $routes->get('kelola-anggota', 'AnggotaPetugasController::index'); // Data Anggota Aktif
    $routes->get('kelola-anggota/pengajuan', 'AnggotaPetugasController::pengajuan'); // **Rute BARU: Halaman Pengajuan Anggota**
    $routes->post('kelola-anggota/konfirmasi/(:num)', 'AnggotaPetugasController::konfirmasi/$1'); // **Rute BARU: Konfirmasi Anggota**
    $routes->get('kelola-anggota/tolak/(:num)', 'AnggotaPetugasController::tolak/$1'); // **Rute BARU: Tolak Pengajuan Anggota**

    $routes->get('kelola-anggota/create', 'AnggotaPetugasController::create');
    $routes->post('kelola-anggota/create', 'AnggotaPetugasController::store');
    $routes->get('kelola-anggota/edit/(:num)', 'AnggotaPetugasController::edit/$1');
    $routes->post('kelola-anggota/update/(:num)', 'AnggotaPetugasController::update/$1');
    $routes->get('kelola-anggota/delete/(:segment)', 'AnggotaPetugasController::delete/$1'); // Perhatikan tipe segment, jika ID pakai num
    $routes->get('kelola-anggota/cetak-pdf', 'AnggotaPetugasController::cetakPdf');
});


// Rute untuk crud kategori buku
$routes->group('petugas', function($routes) {
    $routes->get('kelola-kategori', 'KategoriBukuPetugasController::index');
    $routes->get('kelola-kategori/create', 'KategoriBukuPetugasController::create');
    $routes->post('kelola-kategori/create', 'KategoriBukuPetugasController::store');
    $routes->get('kelola-kategori/edit/(:num)', 'KategoriBukuPetugasController::edit/$1');
    $routes->post('kelola-kategori/update/(:num)', 'KategoriBukuPetugasController::update/$1');
    $routes->get('kelola-kategori/delete/(:segment)', 'KategoriBukuPetugasController::delete/$1');
    $routes->get('kelola-kategori/cetak-pdf', 'KategoriBukuPetugasController::cetakPdf');
});

// Rute untuk crud buku
$routes->group('petugas', function($routes) {
    $routes->get('kelola-buku', 'BukuPetugasController::index');
    $routes->get('kelola-buku/create', 'BukuPetugasController::create');
    $routes->post('kelola-buku/create', 'BukuPetugasController::store');
    $routes->get('kelola-buku/edit/(:num)', 'BukuPetugasController::edit/$1');
    $routes->post('kelola-buku/update/(:num)', 'BukuPetugasController::update/$1');
    $routes->get('kelola-buku/delete/(:segment)', 'BukuPetugasController::delete/$1');
    $routes->get('kelola-buku/cetak-pdf', 'BukuPetugasController::cetakPdf');
});
$routes->get('/view-pdf/(:any)', 'BukuPetugasController::viewPdf/$1');


// Rute untuk kelola peminjaman
$routes->group('petugas', function($routes) {
    $routes->get('kelola-peminjaman', 'KelolaPeminjamanPetugasController::index'); // Halaman data peminjaman (yang sudah disetujui)
    $routes->get('kelola-peminjaman/pengajuan', 'KelolaPeminjamanPetugasController::pengajuanPeminjaman'); // Halaman BARU untuk pengajuan
    $routes->post('kelola-peminjaman/setujui/(:segment)', 'KelolaPeminjamanPetugasController::setujui/$1');
    $routes->post('kelola-peminjaman/tolak/(:segment)', 'KelolaPeminjamanPetugasController::tolak/$1'); // Rute BARU untuk menolak
    // Tambahkan rute CRUD lengkap untuk kelola-peminjaman jika belum ada di dalam grup ini:
    $routes->get('kelola-peminjaman/create', 'KelolaPeminjamanPetugasController::create');
    $routes->post('kelola-peminjaman/store', 'KelolaPeminjamanPetugasController::store');
    $routes->get('kelola-peminjaman/edit/(:segment)', 'KelolaPeminjamanPetugasController::edit/$1');
    $routes->post('kelola-peminjaman/update/(:segment)', 'KelolaPeminjamanPetugasController::update/$1');
    $routes->delete('kelola-peminjaman/delete/(:segment)', 'KelolaPeminjamanPetugasController::delete/$1');
    $routes->get('kelola-peminjaman/cetak-pdf', 'KelolaPeminjamanPetugasController::cetakPdf');
    // Rute BARU untuk cetak per anggota
    $routes->get('kelola-peminjaman/cetak-per-anggota/(:num)', 'KelolaPeminjamanPetugasController::cetakPdfPerAnggota/$1');
});

// Rute untuk kelola pengembalian
$routes->group('petugas', function($routes) {
    $routes->get('kelola-pengembalian', 'KelolaPengembalianPetugasController::index');
    $routes->get('kelola-pengembalian/pengajuan', 'KelolaPengembalianPetugasController::pengajuanPengembalian'); // Halaman BARU untuk pengajuan pengembalian
    $routes->post('kelola-pengembalian/konfirmasi/(:num)', 'KelolaPengembalianPetugasController::konfirmasi/$1');
    $routes->get('kelola-pengembalian/cetak-pdf', 'KelolaPengembalianPetugasController::cetakPdf');
});

// Rute untuk kelola laporan
$routes->get('/petugas/kelola-laporan', 'KelolaLaporanController::index');
$routes->get('/petugas/kelola-laporan/cetak/(:num)/(:num)', 'KelolaLaporanController::generatePdf/$1/$2');
$routes->get('/petugas/kelola-laporan/cetak', 'KelolaLaporanController::generatePdf');

// Rute untuk anggota
$routes->get('anggota/detail/(:num)', 'AnggotaController::detail/$1');
$routes->post('anggota/borrow/(:num)', 'AnggotaController::borrow/$1');
$routes->get('anggota/history-peminjaman', 'AnggotaController::historyPeminjaman');
$routes->post('anggota/ajukan-pengembalian/(:num)', 'AnggotaController::ajukanPengembalian/$1');