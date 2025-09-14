<?= $this->include('layout/header') ?>
<?= $this->include('layout/navbar_anggota') ?>

<br><br><br>


<div class="container mt-5">
    <h3 class="mb-4 text-dark">History Peminjaman</h3>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <div class="mb-3">
        <a href="<?= base_url('/anggota') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if (!empty($pinjaman)): ?>
        <div class="row">
            <?php foreach ($pinjaman as $item): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                        <img src="<?= base_url('uploads/cover/' . esc($item['cover'] ?? 'default.jpg')) ?>"
                            class="img-fluid mx-auto d-block mb-3"
                            alt="Cover Buku <?= esc($item['judul']) ?>"
                            style="height: 160px; width: auto;">
                        <h5 class="card-title"><?= esc($item['judul']) ?></h5>
                        <p class="mb-1"><strong>Tanggal Pinjam:</strong> <?= date('d-m-Y', strtotime($item['tanggal_pinjam'])) ?></p>
                        <p class="mb-1"><strong>Batas Kembali:</strong> <?= date('d-m-Y', strtotime($item['tanggal_kembali'])) ?></p>
                        <p class="mb-2">
                        <strong>Status:</strong>
                         <?php if ($item['status_pengembalian'] === 'diajukan'): ?>
                            <span class="badge bg-warning text-dark">Menunggu Persetujuan Petugas</span>
                        <?php elseif ($item['status_pengembalian'] === 'dipinjam'): ?>
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        <?php elseif ($item['status_pengembalian'] === 'dikembalikan'): ?>
                            <span class="badge bg-info text-dark"> Menunggu Konfirmasi Pengembalian</span> 
                            <?php elseif ($item['status_pengembalian'] === 'selesai'):?>
                            <span class="badge bg-success">Selesai</span>
                        <?php elseif ($item['status_pengembalian'] === 'ditolak'):?>
                            <span class="badge bg-danger">Ditolak</span>
                        <?php endif; ?>
                    </p>

                        <?php if ($item['denda'] > 0): ?>
                            <p class="text-danger"><strong>Denda:</strong> Rp<?= number_format($item['denda'], 0, ',', '.') ?></p>
                        <?php endif; ?>

                       <div class="mt-auto">
                        <?php if ($item['status_pengembalian'] === 'dipinjam'): ?>
                            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalKonfirmasi<?= $item['id'] ?>">
                                Ajukan Pengembalian
                            </button>
                        <?php elseif ($item['status_pengembalian'] === 'dikembalikan'): ?>
                            <!-- <button class="btn btn-secondary w-100" disabled>Menunggu Konfirmasi Pengembalian</button> -->
                        <?php elseif ($item['status_pengembalian'] === 'selesai'): ?>
                            <!-- <button class="btn btn-secondary w-100" disabled> Pengembalian Selesai</button> -->
                        <?php elseif ($item['status_pengembalian'] === 'diajukan'): ?>
                            <button class="btn btn-secondary w-100" disabled>Menunggu Persetujuan Peminjaman</button>
                        <?php elseif ($item['status_pengembalian'] === 'ditolak'): ?>
                            <!-- <button class="btn btn-danger w-100" disabled>Peminjaman Ditolak</button> -->
                        <?php endif; ?>
                    </div>
                    </div>

                    </div>
                </div>

                <?php if ($item['status_pengembalian'] === 'dipinjam'): ?>
                <!-- Modal Konfirmasi -->
                <div class="modal fade" id="modalKonfirmasi<?= $item['id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $item['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                    <form action="<?= base_url('anggota/ajukan-pengembalian/' . $item['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel<?= $item['id'] ?>">Konfirmasi Pengembalian</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                        Apakah Anda yakin ingin mengajukan pengembalian untuk buku <strong><?= esc($item['judul']) ?></strong>?
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                        <button type="submit" class="btn btn-primary">Ya, Ajukan</button>
                        </div>
                    </form>
                    </div>
                </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Belum ada buku yang sedang dipinjam.</div>
    <?php endif; ?>
</div>

 

<?= $this->include('layout/footer') ?>
