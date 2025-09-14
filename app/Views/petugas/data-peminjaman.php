<?php
// Include header and navbar
echo $this->include('layout/header');
echo $this->include('layout/navbar_pertugas');
?>

<style>
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
        transform: scale(1.05);
        box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
    }
    body {
        padding-left: 280px; /* Adjust for sidebar width (280px as per sidebar.php) */
        padding-top: 70px;
    }
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 250px;
        min-height: 100vh;
        background: #f8f9fa;
        padding: 20px;
        z-index: 1000;
    }
    .content-wrapper { /* New wrapper for main content to handle padding and background */
        margin-left: 0; /* Reset margin for content area */
        padding: 20px;
        min-height: calc(100vh - 70px); /* Adjust min-height if body padding is used */
        background-color: #f0f2f5; /* Consistent background for content area */
    }
    .dashboard-header {
        margin-top: 0; /* No need for margin-top here if body has padding-top */
        padding-bottom: 20px;
        border-bottom: 1px solid #e0e0e0;
        margin-bottom: 30px;
    }
    @media (max-width: 768px) {
        body {
            padding-left: 0;
        }
        .sidebar {
            width: 200px;
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        .sidebar.active {
            transform: translateX(0);
        }
        .content-wrapper { /* Mengganti .content menjadi .content-wrapper */
            margin-left: 0;
        }
        .navbar-toggler {
            display: block;
        }
    }
    .table {
        background-color: #fff;
    }
    .table thead {
        background-color: rgb(93, 90, 90);
        color: white;
    }
    .table tbody {
        background-color: #f8f9fa;
    }

    /* Gaya baru untuk kontainer scroll tabel */
    .table-scroll-container {
        max-height: calc(100vh - 280px);
        overflow-y: auto;
        border: 1px solid #e0e0e0;
        border-radius: .25rem;
    }

    /* Memastikan thead tetap di atas saat scroll */
    .table-scroll-container table thead th {
        position: sticky;
        top: 0;
        background-color: rgb(93, 90, 90);
        z-index: 10;
    }
</style>

<div class="d-flex">
    <?php echo $this->include('layout/sidebar'); ?>

    <div class="content-wrapper w-100">
        <div class="container-fluid ">
            <div class="row">
                <div class="col-12">
                    <h2 class=" mb-4 text-dark">Data Peminjaman Buku</h2> </div>
            </div>

            <div class="mb-3 d-flex justify-content-between align-items-center">
            <form method="get" class="row g-3 mb-3">
                <div class="col-auto">
                    <select name="bulan" class="form-control">
                        <option value="">Pilih Bulan</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>" <?= ($selected_bulan == $i) ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $i, 10)) ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <select name="tahun" class="form-control">
                        <option value="">Pilih Tahun</option>
                        <?php for ($y = 2020; $y <= date('Y'); $y++): ?>
                            <option value="<?= $y ?>" <?= ($selected_tahun == $y) ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="/petugas/kelola-peminjaman" class="btn btn-secondary">Reset</a>
                </div>
                <div class="col-auto">
                    <a href="/petugas/kelola-peminjaman/cetak-pdf?bulan=<?= $selected_bulan ?>&tahun=<?= $selected_tahun ?>" class="btn btn-success hover-scale">Cetak PDF</a>
                </div>
            </form>
            <form action="/petugas/kelola-peminjaman/" method="get" class="d-flex align-items-cente">
                    <input type="text" class="form-control d-inline w-100 me-2" name="keyword" placeholder="Cari data peminjaman..." value="<?= esc($keyword ?? '') ?>">
                    <button class="btn btn-primary me-2"> Cari </button>
                    <a href="/petugas/kelola-peminjaman/" class="btn btn-secondary "> Reset</a>
                </form>
            </div>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive mt-4 table-scroll-container">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th>Action</th>
                            <!-- <th>Aksi</th> -->
                        </tr>
                    </thead>
                    <tbody class="table-light">
                        <?php if (count($peminjaman) > 0): ?>
                            <?php foreach ($peminjaman as $index => $item): ?>
                                <?php
                                    $today = new DateTime();
                                    $tanggalKembali = new DateTime($item['tanggal_kembali']);
                                    $terlambat = 0;
                                    $denda = 0;
                                    $whatsappLink = '';

                                    // Bersihkan dan ubah no hp ke format internasional
                                    $noHp = preg_replace('/[^0-9]/', '', $item['no_hp']);
                                    if (substr($noHp, 0, 1) === '0') {
                                        $noHp = '62' . substr($noHp, 1);
                                    }

                                    // Jika sudah lewat tanggal kembali dan status masih 'dipinjam'
                                    if ($item['status'] === 'dipinjam' && $today > $tanggalKembali) {
                                        $terlambat = $today->diff($tanggalKembali)->days;
                                        $denda = $terlambat * 2000; // Asumsi denda Rp. 2000 per hari

                                        $pesan = "Halo " . $item['nama_user'] . ", Anda telah terlambat mengembalikan buku \"" . $item['judul_buku'] . "\". Denda saat ini sebesar Rp" . number_format($denda, 0, ',', '.') . ". Mohon segera dikembalikan. Terima kasih.";
                                        $pesanEncoded = urlencode($pesan);
                                        $whatsappLink = "https://wa.me/{$noHp}?text={$pesanEncoded}";
                                    }

                                    // Jika hari ini adalah hari terakhir pengembalian dan status masih 'dipinjam'
                                    $isLastDay = $today->format('Y-m-d') === $tanggalKembali->format('Y-m-d');
                                    if ($item['status'] === 'dipinjam' && $isLastDay && $terlambat == 0) {
                                        $pesan = "Halo {$item['nama_user']}, hari ini adalah hari terakhir pengembalian buku "
                                            . "\"{$item['judul_buku']}\". Mohon segera dikembalikan dikarenakan jika lebih dari hari ini "
                                            . "akan dikenakan denda Rp.2000 per hari keterlambatan. Terima kasih.";

                                        $pesanEncoded = urlencode($pesan);
                                        $whatsappLink = "https://wa.me/{$noHp}?text={$pesanEncoded}";
                                    }
                                ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= esc($item['nama_user']) ?></td>
                                    <td><?= esc($item['judul_buku']) ?></td>
                                    <td><?= date('d-m-Y', strtotime($item['tanggal_pinjam'])) ?></td>
                                    <td><?= date('d-m-Y', strtotime($item['tanggal_kembali'])) ?></td>
                                    <td><?= esc($item['status']) ?></td>
                                    <td>Rp. <?= number_format($item['denda'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php if (!empty($whatsappLink)): ?>
                                            <a href="<?= $whatsappLink ?>" class="btn btn-warning btn-sm mt-1 hover-scale" target="_blank">
                                                Ingatkan via WA<?= $terlambat > 0 ? " ({$terlambat} hari)" : "" ?>
                                            </a>
                                        <?php endif; ?>
                                        <!-- <form action="/petugas/kelola-peminjaman/delete/<?= $item['id'] ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="btn btn-danger btn-sm ms-1 hover-scale" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                        </form> -->
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data peminjaman yang sudah disetujui.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        </div>
</div>

<script>
    // Toggle sidebar on mobile
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.sidebar');
        const toggler = document.querySelector('.navbar-toggler');
        if (toggler) {
            toggler.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
        }
    });

    // Skrip modal setujui DIHAPUS dari sini
</script>
<script>document.getElementById('currentYear').textContent = new Date().getFullYear(); </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>