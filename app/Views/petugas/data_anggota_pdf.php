<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan SMK Binakarya Mandiri Bekasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;        
        }
        h1, h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .info-cetak {
            float: right; /* Geser blok ke kanan */
            width: 350px; /* Atur lebar agar tidak terlalu lebar */
            margin-top: 10px; /* Jarak dari bawah tabel */
            text-align: right; /* Ratakan teks di dalam blok ke kanan */
        }

        .info-cetak .tanggal-cetak {
            margin-bottom: 10px; /* Jarak antara tanggal dan bagian menyetujui */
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

    <h1>Data Anggota Perpustakaan <br> SMK Binakarya Mandiri Bekasi</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($anggota as $ag): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $ag['nis'] ?></td>
                    <td><?= $ag['nama'] ?></td>
                    <td><?= $ag['email'] ?></td>
                    <td><?= $ag['status'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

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