<?= $this->include('layout/header') ?>
<?= $this->include('layout/navbar_anggota') ?>

<div class="container mt-5">
    

    <!-- Flash Messages -->
     <br><br><br>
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

    <div class="mb-4 py-3" >
        <a href="<?= base_url('/anggota') ?>" class="btn btn-secondary" >
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    <h3 class="mt-3 mb-4 text-center text-black">Detail Buku</h3>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-transparan shadow-sm">
                <div class="card-body text-center">
                    <img src="<?= base_url('Uploads/cover/' . esc($buku['cover'] ?? 'default.jpg')) ?>" 
                         class="img-fluid rounded" 
                         alt="Cover Buku <?= esc($buku['judul']) ?>" 
                         style="max-height: 300px; object-fit: cover;">
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card card-transparan shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Judul</h5>
                    <p class="card-text"><?= esc($buku['judul']) ?></p>
                    <h5 class="card-title">Penulis</h5>
                    <p class="card-text"><?= esc($buku['penulis']) ?></p>
                    <h5 class="card-title">Penerbit</h5>
                    <p class="card-text"><?= esc($buku['penerbit']) ?></p>
                    <h5 class="card-title">Tahun Terbit</h5>
                    <p class="card-text"><?= esc($buku['tahun_terbit']) ?></p>
                    <h5 class="card-title">Kategori</h5>
                    <p class="card-text"><?= esc($buku['nama_kategori']) ?></p>
                    <h5 class="card-title">Deskripsi</h5>
                    <p class="card-text"><?= esc($buku['deskripsi']) ?: 'Tidak ada deskripsi tersedia.' ?></p>
                    <h5 class="card-title">Stok</h5>
                    <p class="card-text"><?= esc($buku['stok']) ?> buku tersedia</p>
                    <div class="mt-3 d-flex justify-content-center gap-2">
                        <!-- Trigger Modal -->
                        <button type="button" class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#confirmBorrowModal"
                                <?= $buku['stok'] <= 0 ? 'disabled' : '' ?>>
                            Pinjam Buku
                        </button>

                        <?php if (!empty($buku['file_pdf'])): ?>
                            <a href="<?= base_url('Uploads/pdf/' . esc($buku['file_pdf'])) ?>" 
                            class="btn btn-success" target="_blank">Baca Buku</a>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled>Baca Buku</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($similarBooks)): ?>
        <h3 class="mt-5 mb-4 text-center text-black">Buku Serupa</h3>
        <div class="row">
            <?php foreach ($similarBooks as $similar): ?>
                <div class="col-md-3 mb-4">
                    <div class="card card-transparan shadow-sm h-100">
                        <div class="card-body text-center">
                            <img src="<?= base_url('Uploads/cover/' . esc($similar['cover'] ?? 'default.jpg')) ?>" 
                                 class="img-fluid rounded" 
                                 alt="Cover Buku <?= esc($similar['judul']) ?>" 
                                 style="max-height: 200px; object-fit: cover;">
                            <h6 class="card-title mt-2"><?= esc($similar['judul']) ?></h6>
                            <p class="card-text text-muted"><?= esc($similar['penulis']) ?></p>
                            <a href="<?= base_url('anggota/detail/' . esc($similar['id'])) ?>" 
                               class="btn btn-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="confirmBorrowModal" tabindex="-1" aria-labelledby="confirmBorrowModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="borrowForm" action="<?= base_url('anggota/borrow/' . esc($buku['id'])) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="confirmBorrowModalLabel">Konfirmasi Peminjaman</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          Apakah Anda yakin ingin mengajukan peminjaman buku ini?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Ya, Pinjam</button>
        </div>
      </form>
    </div>
  </div>
</div>


<?= $this->include('layout/footer') ?>