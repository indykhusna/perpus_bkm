<?= $this->include('layout/header') ?>
<?= $this->include('layout/navbar_anggota') ?>

<br><br><br>

<div class="container mt-5">
    <h3 class="mb-4 text-dark">Daftar Buku Tersedia</h3>

    <form method="GET" action="<?= base_url('anggota') ?>" class="row mb-4">
        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control" placeholder="Cari berdasarkan judul atau penulis" value="<?= esc($_GET['keyword'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">-- Semua Kategori --</option>
                <?php foreach ($kategoriList as $kat): ?>
                    <option value="<?= esc($kat['nama_kategori']) ?>" <?= ($_GET['kategori'] ?? '') === $kat['nama_kategori'] ? 'selected' : '' ?>>
                        <?= esc($kat['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="<?= base_url('anggota') ?>" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if (empty($buku)): ?>
            <div class="col-12">
                <p class="text-black">Tidak ada buku tersedia saat ini.</p>
            </div>
        <?php else: ?>
            <?php foreach ($buku as $book): ?>
                <div class="col-md-3 mb-4">
                    <div class="card card-transparan shadow-sm h-100">
                        <div class="card-body text-center">
                            <img src="<?= base_url('uploads/cover/' . esc($book['cover'] ?? 'default.jpg')) ?>" 
                                 class="img-fluid rounded" 
                                 alt="Cover Buku <?= esc($book['judul']) ?>" 
                                 style="max-height: 200px; object-fit: cover;">
                            <h6 class="card-title mt-2"><?= esc($book['judul']) ?></h6>
                            <p class="card-text text-muted"><?= esc($book['penulis']) ?></p>
                            <a href="<?= base_url('anggota/detail/' . esc($book['id'])) ?>" 
                               class="btn btn-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('layout/footer') ?>