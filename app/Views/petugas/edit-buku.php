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
    .content {
        margin-left: 0;
        padding: 20px;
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
        .content {
            margin-left: 0;
        }
        .navbar-toggler {
            display: block;
        }
    }
</style>

<div class="d-flex">
    <!-- Sidebar -->
    <?php echo $this->include('layout/sidebar'); ?>

    <!-- Main Content -->
    <div class="content-wrapper w-100">
        <div class="container-fluid ">
            <div class="row">
                <div class="col-12">
                    <h2 class=" mb-4 text-dark">Edit Data Buku</h2>
                </div>
            </div>

            <!-- Flash Message -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/petugas/kelola-buku/update/<?= $buku['id'] ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Buku</label>
                    <input type="text" name="judul" id="judul" class="form-control <?= isset($validation) && $validation->hasError('judul') ? 'is-invalid' : '' ?>" value="<?= esc(old('judul', $buku['judul'])) ?>" required>
                    <?= isset($validation) && $validation->hasError('judul') ? '<div class="invalid-feedback">' . $validation->getError('judul') . '</div>' : '' ?>
                </div>

                <div class="mb-3">
                    <label for="penulis" class="form-label">Penulis</label>
                    <input type="text" name="penulis" id="penulis" class="form-control <?= isset($validation) && $validation->hasError('penulis') ? 'is-invalid' : '' ?>" value="<?= esc(old('penulis', $buku['penulis'])) ?>" required>
                    <?= isset($validation) && $validation->hasError('penulis') ? '<div class="invalid-feedback">' . $validation->getError('penulis') . '</div>' : '' ?>
                </div>

                <div class="mb-3">
                    <label for="penerbit" class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" id="penerbit" class="form-control" value="<?= esc(old('penerbit', $buku['penerbit'])) ?>">
                </div>

                <div class="mb-3">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" value="<?= esc(old('tahun_terbit', $buku['tahun_terbit'])) ?>">
                </div>

                <div class="mb-3">
                    <label for="kategori_id" class="form-label">Kategori</label>
                    <select name="kategori_id" id="kategori_id" class="form-control <?= isset($validation) && $validation->hasError('kategori_id') ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id']; ?>" <?= old('kategori_id', $buku['kategori_id']) == $k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= isset($validation) && $validation->hasError('kategori_id') ? '<div class="invalid-feedback">' . $validation->getError('kategori_id') . '</div>' : '' ?>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"><?= esc(old('deskripsi', $buku['deskripsi'])) ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" name="stok" id="stok" class="form-control <?= isset($validation) && $validation->hasError('stok') ? 'is-invalid' : '' ?>" value="<?= esc(old('stok', $buku['stok'])) ?>" required>
                    <?= isset($validation) && $validation->hasError('stok') ? '<div class="invalid-feedback">' . $validation->getError('stok') . '</div>' : '' ?>
                </div>

                <div class="mb-3">
                    <label for="file_pdf" class="form-label">Ganti File PDF (Opsional)</label>
                    <input type="file" name="file_pdf" id="file_pdf" class="form-control" accept="application/pdf">
                    <?php if (!empty($buku['file_pdf'])): ?>
                        <small class="text-muted">File saat ini: <?= esc($buku['file_pdf']) ?></small>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="cover" class="form-label">Ganti Cover (Opsional)</label>
                    <input type="file" name="cover" id="cover" class="form-control" accept="image/*">
                    <?php if (!empty($buku['cover'])): ?>
                        <small class="text-muted">Cover saat ini: <?= esc($buku['cover']) ?></small><br>
                        <img src="<?= base_url('Uploads/cover/' . $buku['cover']) ?>" alt="Cover" width="50">
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/petugas/kelola-buku" class="btn btn-secondary hover-scale">Batal</a>
                    <button type="submit" class="btn btn-primary hover-scale">Update Buku</button>
                </div>
            </form>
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
</script>
<script>document.getElementById('currentYear').textContent = new Date().getFullYear(); </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
