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
    <div class="content w-100">
        <div class="container mt-5"><br><br><br><br>
            <h3 class="mb-4 text-black">Edit Data Kategori</h3>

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

            <form action="/petugas/kelola-kategori/update/<?= $kategori['id'] ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="nama_kategori" class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control <?= isset($validation) && $validation->hasError('nama_kategori') ? 'is-invalid' : '' ?>" id="nama_kategori" name="nama_kategori" value="<?= esc(old('nama_kategori', $kategori['nama_kategori'])) ?>" required>
                    <?= isset($validation) && $validation->hasError('nama_kategori') ? '<div class="invalid-feedback">' . $validation->getError('nama_kategori') . '</div>' : '' ?>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/petugas/kelola-kategori" class="btn btn-secondary hover-scale">Batal</a>
                    <button type="submit" class="btn btn-primary hover-scale">Update</button>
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