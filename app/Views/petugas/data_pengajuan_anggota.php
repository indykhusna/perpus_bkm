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
        width: 280px; /* Updated width to match sidebar.php */
        min-height: 100vh;
        background: #ffffff; /* Background for the sidebar */
        padding-top: 70px; /* Add padding-top to sidebar as well */
        z-index: 1000;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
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
    .modal-body{
        padding: auto;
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
        .content { /* Mengganti .content menjadi .content-wrapper */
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
    .status-aktif {
        color: green;
        font-weight: bold; /* Opsional: membuat teks lebih tebal */
    }
    .status-nonaktif {
        color: red;
        font-weight: bold; /* Opsional: membuat teks lebih tebal */
    }

    .table-scroll-container {
        max-height: calc(100vh - 250px);
        overflow-y: auto;
        border: 1px solid #e0e0e0;
        border-radius: .25rem;
    }

    .table-scroll-container table thead th {
        position: sticky;
        top: 0;
        background-color: rgb(93, 90, 90);
        z-index: 10;
    }
</style>

<div class="d-flex">
    <?= $this->include('layout/sidebar'); ?>

    <div class="content-wrapper w-100">
        <div class="container-fluid ">
            <div class="row">
                <div class="col-12">
                    <h2 class=" mb-4 text-dark">Data Pengajuan Anggota Baru</h2>
                </div>
            </div>

            <div class="mb-3 d-flex justify-content-end align-items-center flex-wrap">
                <form action="/petugas/kelola-anggota/pengajuan" method="get" class="d-flex align-items-center flex-wrap">
                    <input type="text" class="form-control d-inline w-auto me-2 mb-2" name="keyword" placeholder="Cari Anggota..." value="<?= esc($keyword ?? '') ?>">
                    <button class="btn btn-primary me-2 mb-2"> Cari </button>
                    <a href="/petugas/kelola-anggota/pengajuan" class="btn btn-secondary mb-2"> Reset</a>
                </form>
            </div>

            <div class="table-responsive mt-4 table-scroll-container">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No Hp</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pengajuan_anggota)): ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada pengajuan anggota baru.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pengajuan_anggota as $index => $item): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= $item['nis'] ?></td>
                                    <td><?= $item['nama'] ?></td>
                                    <td><?= $item['email'] ?></td>
                                    <td><?= $item['no_hp'] ?></td>
                                    <td>
                                        <?php $statusClass = ($item['status'] == 'aktif') ? 'status-aktif' : 'status-nonaktif';?>
                                        <span class="<?= $statusClass ?>">
                                            <?= ucfirst($item['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($item['status'] === 'nonaktif'): ?>
                                            <button type="button" class="btn btn-success btn-sm btn-konfirmasi-anggota hover-scale" data-id="<?= $item['id'] ?>">
                                                Konfirmasi
                                            </button>
                                            <a href="/petugas/kelola-anggota/tolak/<?= $item['id'] ?>" class="btn btn-danger btn-sm hover-scale" onclick="return confirm('Apakah Anda yakin ingin menolak pengajuan anggota ini?')">Tolak</a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="confirmAnggotaModal" tabindex="-1" aria-labelledby="confirmAnggotaModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="post" id="confirmAnggotaForm">
                        <?= csrf_field() ?>
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmAnggotaModalLabel">Konfirmasi Anggota</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Apakah Anda yakin ingin mengonfirmasi anggota ini? Anggota akan diubah statusnya menjadi "Aktif".
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary hover-scale" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success hover-scale">Ya, Konfirmasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle sidebar on mobile - script ini biasanya ada di layout utama atau sidebar itu sendiri
        const sidebar = document.querySelector('.sidebar');
        const toggler = document.querySelector('.navbar-toggler');
        if (toggler) {
            toggler.addEventListener('click', function () {
                sidebar.classList.toggle('active');
            });
        }

        // Konfirmasi tombol untuk Anggota
        const confirmAnggotaButtons = document.querySelectorAll('.btn-konfirmasi-anggota');
        const confirmAnggotaModal = new bootstrap.Modal(document.getElementById('confirmAnggotaModal'));
        const confirmAnggotaForm = document.getElementById('confirmAnggotaForm');

        confirmAnggotaButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-id');
                confirmAnggotaForm.action = `/petugas/kelola-anggota/konfirmasi/${id}`; // Sesuaikan dengan route di CodeIgniter
                confirmAnggotaModal.show();
            });
        });
    });
</script>
<script>document.getElementById('currentYear').textContent = new Date().getFullYear(); </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>