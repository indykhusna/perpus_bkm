<!DOCTYPE html>
<html>
<head>
    <title><?= esc($judul_laporan) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
        }
        .info-anggota {
            margin-bottom: 20px;
            font-size: 1.1em;
        }
        .info-cetak {
            float: right; /* Geser blok ke kanan */
            width: 350px; /* Atur lebar agar tidak terlalu lebar */
            margin-top: 30px; /* Jarak dari bawah tabel */
            text-align: right; /* Ratakan teks di dalam blok ke kanan */
        }

        .info-cetak .tanggal-cetak {
            margin-bottom: 20px; /* Jarak antara tanggal dan bagian menyetujui */
        }

        .info-cetak .menyetujui p {
            margin: 0; /* Hapus margin default pada paragraf */
            padding: 0;
        }

        .info-cetak .menyetujui .nama-petugas {
            margin-top: 60px; /* Ruang untuk tanda tangan */
            font-weight: bold;
            border-bottom: 1px solid #000; /* Garis bawah untuk nama petugas */
            display: inline-block; /* Agar garis bawah hanya sepanjang teks */
            padding-bottom: 2px;
            margin-bottom: 5px; /* Sedikit jarak ke NIP */
        }
    </style>
</head>
<body>
    <h1><?= esc($judul_laporan) ?></h1>

    <div class="info-anggota">
        <strong>NIS :</strong> <?= esc($nis_anggota) ?><br> </div>
        <strong>Nama Anggota :</strong> <?= esc($nama_anggota) ?><br>

    </div>

    <?php if (count($peminjaman) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($peminjaman as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= esc($item['judul_buku']) ?></td>
                        <td><?= date('d-m-Y', strtotime($item['tanggal_pinjam'])) ?></td>
                        <td><?= date('d-m-Y', strtotime($item['tanggal_kembali'])) ?></td>
                        <td><?= esc($item['status']) ?></td>
                        <td>Rp. <?= number_format($item['denda'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <br>
        <table>
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada data peminjaman untuk anggota ini.</td>
            </tr>
        </table>

    <?php endif; ?>
    <div class="info-cetak">
        <div class="tanggal-cetak">
            <p>Tanggal : <?= date('d F Y'); ?></p>
        </div>
        <div class="menyetujui">
            <p>Menyetujui,</p>
            <p class="nama-petugas"><?= esc($nama_petugas_login ?? '_______________________') ?></p>
            </div>
    </div>
</body>
</html>