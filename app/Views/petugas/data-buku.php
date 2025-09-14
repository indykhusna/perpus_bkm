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
        padding-top: 70px; /* Adjust for navbar height */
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
    .content-wrapper { /* Mengganti .content menjadi .content-wrapper */
        margin-left: 0;
        padding: 20px;
    }
    
    .dashboard-header {
        margin-top: 0;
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
        max-height: calc(100vh - 300px); /* Sesuaikan tinggi ini sesuai kebutuhan, kurangi tinggi header, tombol, dan footer */
        overflow-y: auto;
        border: 1px solid #e0e0e0; /* Opsional: tambahkan border untuk memisahkan area scroll */
        border-radius: .25rem; /* Opsional: sedikit sudut membulat */
    }

    /* Memastikan thead tetap di atas saat scroll */
    .table-scroll-container table thead th {
        position: sticky;
        top: 0;
        background-color: rgb(93, 90, 90); /* Pastikan warna latar belakang sama dengan thead */
        z-index: 10; /* Pastikan thead di atas konten saat scroll */
    }
</style>

<div class="d-flex">
    <?php echo $this->include('layout/sidebar'); ?>

    <div class="content-wrapper w-100">
        <div class="container-fluid ">
            <div class="row">
                <div class="col-12">
                    <h2 class=" mb-4 text-dark">Data Buku</h2>
                </div>
            </div>
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addBukuModal">Tambah Buku</button>
                    <a href="/petugas/kelola-buku/cetak-pdf" class="btn btn-success">Cetak PDF</a>
                </div>
                <form action="/petugas/kelola-buku/" method="get" class="d-flex align-items-cente">
                    <input type="text" class="form-control d-inline w-100 me-2" name="keyword" placeholder="Cari Buku..." value="<?= esc($keyword ?? '') ?>">
                    <button class="btn btn-primary me-2"> Cari </button>
                    <a href="/petugas/kelola-buku/" class="btn btn-secondary "> Reset</a>
                </form>
            </div>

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

            <div class="table-responsive mt-4 table-scroll-container"> <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Cover</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-light">
                        <?php foreach ($buku as $index => $item): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($item['judul']) ?></td>
                                <td><?= esc($item['penulis']) ?></td>
                                <td><?= esc($item['penerbit']) ?></td>
                                <td><?= esc($item['tahun_terbit']) ?></td>
                                <td><?= esc($item['kategori']) ?></td>
                                <td><?= esc($item['stok']) ?></td>
                                <td>
                                    <?php if (!empty($item['cover'])): ?>
                                        <img src="<?= base_url('Uploads/cover/' . $item['cover']) ?>" alt="Cover" width="50">
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="/petugas/kelola-buku/edit/<?= $item['id'] ?>" class="btn btn-warning btn-sm hover-scale">Edit</a>
                                        <a href="/petugas/kelola-buku/delete/<?= $item['id'] ?>" class="btn btn-danger btn-sm hover-scale" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">Delete</a>
                                        <?php if (!empty($item['file_pdf'])): ?>
                                            <button class="btn btn-info btn-sm hover-scale" data-bs-toggle="modal" data-bs-target="#pdfModal" onclick="openPdfModal('<?= base_url('view-pdf/' . $item['file_pdf']) ?>')">
                                                Lihat PDF
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>

        <div class="modal fade" id="addBukuModal" tabindex="-1" aria-labelledby="addBukuModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <form action="<?= base_url('/petugas/kelola-buku/create') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="modal-header">
                            <h5 class="modal-title" id="addBukuModalLabel">Tambah Buku</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Buku</label>
                                <input type="text" name="judul" id="judul" class="form-control" required value="<?= old('judul') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="penulis" class="form-label">Penulis</label>
                                <input type="text" name="penulis" id="penulis" class="form-control" required value="<?= old('penulis') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="penerbit" class="form-label">Penerbit</label>
                                <input type="text" name="penerbit" id="penerbit" class="form-control" value="<?= old('penerbit') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" value="<?= old('tahun_terbit') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="kategori_id" class="form-label">Kategori</label>
                                <select name="kategori_id" id="kategori_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori as $k): ?>
                                        <option value="<?= $k['id']; ?>" <?= old('kategori_id') == $k['id'] ? 'selected' : '' ?>>
                                            <?= esc($k['nama_kategori']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"><?= old('deskripsi') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" name="stok" id="stok" class="form-control" required value="<?= old('stok') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="file_pdf" class="form-label">File PDF</label>
                                <input type="file" name="file_pdf" id="file_pdf" class="form-control" accept="application/pdf">
                            </div>
                            <div class="mb-3">
                                <label for="cover" class="form-label">Cover</label>
                                <input type="file" name="cover" id="cover" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary hover-scale" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary hover-scale">Simpan Buku</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" style="max-width: 90%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="pdfModalLabel">Pratinjau Buku (PDF)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body" style="height: 80vh;">
                        <iframe id="pdfViewerFrame" src="" width="100%" height="100%" frameborder="0"></iframe>
                    </div>
                </div>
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

    // Open PDF modal
    function openPdfModal(pdfUrl) {
        const frame = document.getElementById('pdfViewerFrame');
        frame.src = pdfUrl;
    }
</script>
<script>document.getElementById('currentYear').textContent = new Date().getFullYear(); </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
