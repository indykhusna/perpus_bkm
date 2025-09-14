<?php
// Include header and navbar
echo $this->include('layout/header');
echo $this->include('layout/navbar_pertugas');

$anggota = $anggota ?? ['aktif' => 0, 'nonaktif' => 0, 'total' => 0];
$peminjaman = $peminjaman ?? [];
$selected_date = $selected_date ?? '';
$selected_bulan = $selected_bulan ?? '';
$selected_tahun = $selected_tahun ?? '';

// Ambil nama petugas dari controller, default kosong jika tidak ada
$nama_petugas_login = $nama_petugas_login ?? '_______________________';

?>

<style>
    /* Global Styles */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5; /* Consistent background for content area */
        padding-left: 280px; /* Adjust for sidebar width (280px as per sidebar.php) */
        padding-top: 70px; /* Adjust for fixed navbar height */
        color: #333;
    }

    /* Sidebar Styles */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 280px; /* Fixed width, konsisten dengan sidebar.php */
        min-height: 100vh;
        background: #f8f9fa;
        padding: 20px;
        z-index: 1000;
        box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        padding-top: 70px; /* Tambahkan ini agar sidebar tidak tertutup navbar */
    }

    /* Main Content Wrapper */
    .content-wrapper {
        margin-left: 0; /* Reset margin for content area */
        padding: 20px;
        min-height: calc(100vh - 70px); /* Adjust min-height if body padding is used */
    }

    /* Dashboard Header */
    .dashboard-header {
        margin-top: 0;
        padding-bottom: 20px;
        border-bottom: 1px solid #e0e0e0;
        margin-bottom: 30px;
    }

    /* Hover Scale Effect for Buttons/Cards */
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
        transform: scale(1.05);
        box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* Table Styles */
    .table {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-top: 10px;
        width: 50%; /* Pastikan tabel mengambil lebar penuh */
        overflow-x: auto; /* Allow horizontal scrolling on small screens */
        border-collapse: collapse;
        font-size: 12px;
        color: #333;
        line-height: 1.5;
        margin-bottom: 50px;
    }

    .table thead {
        background-color: #5a6268; /* A nice blue color for headers */
        color: white;
        font-weight: bold;
        text-align: left;
        font-size: 14px;
    }

    .table th, .table td {
        padding: 12px 15px; /* Increase padding for better readability */
        border: 1px solid #e0e0e0; /* Lighter border for cells */
    }

    .table tbody tr:nth-child(even) {
        background-color: #f8f8f8; /* Light gray for even rows */
    }

    .table tbody tr:hover {
        background-color: #e9f5fd; /* Light blue on hover */
    }


    /* Flash Message */
    .alert {
        border-radius: 5px;
        font-size: 14px;
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) { /* Adjust breakpoint for larger tablets */
        body {
            padding-left: 0; /* Remove padding-left on smaller screens */
        }
        .sidebar {
            width: 250px; /* Keep sidebar width consistent, but hide it */
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
            box-shadow: none; /* Remove shadow when hidden */
        }
        .sidebar.active {
            transform: translateX(0);
            box-shadow: 2px 0 5px rgba(0,0,0,0.1); /* Add shadow when active */
        }
        .content-wrapper {
            padding: 15px; /* Reduce padding on smaller screens */
        }
        .table {
            font-size: 13px; /* Slightly smaller font for tables */
        }
        .table th, .table td {
            padding: 10px 12px;
        }
    }

    @media (max-width: 768px) {
        /* No specific changes here as 992px handles most tablet/mobile cases */
    }

    @media (max-width: 576px) { /* Extra small screens */
        .row.g-3 > .col-auto {
            width: 100%; /* Make filter items stack vertically */
            margin-bottom: 10px;
        }
        .row.g-3 > .col-auto:last-child {
            margin-bottom: 0;
        }
        .col-auto.d-flex.gap-2 {
            flex-direction: column; /* Stack print buttons vertically */
            gap: 10px !important;
        }
    }
</style>

<div class="d-flex">
    <?php echo $this->include('layout/sidebar'); ?>

    <div class="content-wrapper w-100">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mb-4 text-dark dashboard-header">Laporan Data Perpustakaan</h2>
                </div>
            </div>

            <form method="get" class="row g-3 mb-4 align-items-end">
                <div class="col-auto">
                    <label for="bulan" class="form-label visually-hidden">Pilih Bulan</label>
                    <select name="bulan" id="bulan" class="form-select">
                        <option value="">Pilih Bulan</option>
                        <?php
                        for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>" <?= ($selected_bulan == $i) ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $i, 10)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <label for="tahun" class="form-label visually-hidden">Pilih Tahun</label>
                    <select name="tahun" id="tahun" class="form-select">
                        <option value="">Pilih Tahun</option>
                        <?php
                        for ($y = 2020; $y <= date('Y'); $y++): ?>
                            <option value="<?= $y ?>" <?= ($selected_tahun == $y) ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <button type="button" id="btn-reset" class="btn btn-secondary">Reset</button>
                </div>
                <div class="col-auto d-flex gap-2">
                    <a href="<?= base_url('petugas/kelola-laporan/cetak') . '?bulan=' . $selected_bulan . '&tahun=' . $selected_tahun ?>" class="btn btn-success hover-scale">Cetak PDF</a>
                </div>
            </form>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <h4 class="mt-4 text-dark">Data Buku per Kategori</h4>
            <table class="table table-striped table-bordered table-hover mt-4">
                <thead>
                    <tr>
                        <th>Kategori Buku</th>
                        <th>Jumlah Judul</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($categoryCounts)) {
                        foreach ($categoryCounts as $kategori => $count) {
                            echo "<tr>";
                            echo "<td>" . esc($kategori) . "</td>";
                            echo "<td>" . esc($count['judul']) . "</td>";
                            echo "</tr>";
                        }
                        $totalJudul = array_sum(array_column($categoryCounts, 'judul'));
                        echo "<tr>";
                        echo "<td class='fw-bold'>TOTAL BUKU</td>";
                        echo "<td class='fw-bold'>" . esc($totalJudul) . "</td>";
                        echo "</tr>";
                    } else {
                        echo "<tr><td colspan='2' class='text-center'>Tidak ada data buku yang tersedia.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <h4 class="mt-4 text-dark">Data Anggota</h4>
            <table class="table table-striped table-bordered table-hover mt-4">
                <thead>
                    <tr>
                        <th>Jenis Anggota</th>
                        <th>Total Anggota</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Anggota Aktif</td>
                        <td><?= $anggota['aktif'] ?></td>
                    </tr>
                    <tr>
                        <td>Anggota Nonaktif</td>
                        <td><?= $anggota['nonaktif'] ?></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">TOTAL ANGGOTA</td>
                        <td class="fw-bold"><?= $anggota['total'] ?></td>
                    </tr>
                </tbody>
            </table>

            <h4 class="mt-4 text-dark">Data Peminjaman</h4>
            <table class="table table-striped table-bordered table-hover mt-4">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jumlah Peminjam</th>
                        <th>Jumlah Buku Dipinjam</th>
                        <th>Total Peminjaman</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $peminjamanTotal = [0, 0, 0];
                    if (!empty($peminjaman)) {
                        foreach ($peminjaman as $p) {
                            $date = explode('-', $p['periode']);
                            $jumlahPeminjaman = $p['total'];
                            $jumlahPeminjam = $p['total'];
                            $jumlahBukuDipinjam = $p['total'];
                            echo "<tr>";
                            echo "<td>" . esc($date[1]) . "-" . esc($date[0]) . "</td>";
                            echo "<td>" . esc($jumlahPeminjam) . "</td>";
                            echo "<td>" . esc($jumlahBukuDipinjam) . "</td>";
                            echo "<td>" . esc($jumlahPeminjaman) . "</td>";
                            echo "</tr>";
                            $peminjamanTotal[0] += $jumlahPeminjam;
                            $peminjamanTotal[1] += $jumlahBukuDipinjam;
                            $peminjamanTotal[2] += $jumlahPeminjaman;
                        }
                        echo "<tr>";
                        echo "<td class='fw-bold'>Total</td>";
                        echo "<td class='fw-bold'>" . esc($peminjamanTotal[0]) . "</td>";
                        echo "<td class='fw-bold'>" . esc($peminjamanTotal[1]) . "</td>";
                        echo "<td class='fw-bold'>" . esc($peminjamanTotal[2]) . "</td>";
                        echo "</tr>";
                    } else {
                        echo "<tr><td colspan='4' class='text-center'>Tidak ada data peminjaman yang tersedia.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.sidebar');
        const toggler = document.querySelector('.navbar-toggler');
        if (toggler) {
            toggler.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
        }

        // Script untuk tombol reset
        document.getElementById('btn-reset').addEventListener('click', function() {
            const form = this.closest('form');
            form.bulan.value = '';
            form.tahun.value = '';
            form.submit();
        });
    });
</script>

<?php
// Include footer
echo $this->include('layout/footer');
?>