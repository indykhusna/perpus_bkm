<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Hasil Pencarian' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url('css/styles.css') ?>" rel="stylesheet" />
    <style>
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        body {
            background: lightgray;
            background-size: cover;
            background-position: center;
            background-repeat: repeat;
            background-color: #f8f9fa;
        }

        main {
            flex: 1;
            padding: 20px;
        }

        .sidebar {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .sidebar h4 {
            font-size: 1.25rem;
            margin-bottom: 20px;
            color: #333;
        }

        /* .nav-item a {
            font-size: 1rem;
            color: #333;
        }

        .nav-item a:hover {
            background-color: #f1f1f1;
            color: #915a4d !important;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        } */

        /* CSS untuk navbar saat sudah discroll */
        .#mainNav .nav-link,
        #mainNav .navbar-brand {
            color: white;
            transition: color 0.3s ease;
        }

        /* Navbar saat discroll */
        #mainNav.scrolled .nav-link,
        #mainNav.scrolled .navbar-brand {
            color: black !important;
        }
        
        .nav-login-btn {
            padding: 0.5rem 1.2rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border-radius: 20px;
        }
        .nav-login-btn:hover {
            background-color: #005f99;
            transform: translateY(-1px);
        }
        .nav-login-btn i {
            font-size: 0.85rem;
            vertical-align: middle;
        }

        .content {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        footer {
            background-color: rgb(210, 90, 56);
            backdrop-filter: blur(10px);
            color: #fff;
            padding: 15px 0;
            text-align: center;
        }

        footer .text-muted {
            margin: 0;
        }
    </style>
</head>

<body>
    
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav" >
        <div class="container px-4 px-lg-5 ">
            <a class="navbar-brand fw-bold text-dark" href="#page-top"><img style="width: 50px; height: 50px;" src="<?= base_url('assets/img/logo.png') ?>"> E-Library SMK Binakarya Mandiri Bekasi</a>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false"
                aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto my-2 my-lg-0 align-items-center">
                    <!-- <li class="nav-item"><a class="nav-link fw-bold" href="#about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold" href="#katalog">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold" href="#kontak">Kontak</a></li> -->
                    <li class="nav-item"><a class="btn btn-primary nav-login-btn ms-3" href="<?= base_url('login') ?>" aria-label="Masuk ke akun perpustakaan"><b><i class="bi bi-box-arrow-in-right me-1"></i>Login</a></b></li>
                </ul>
            </div>
        </div>
    </nav>

    <br><br><br><br>

    <!-- Tombol Kembali -->
    <div class="mb-3 ms-4 py-2">
        <a href="<?= base_url() ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h4 class="mt-2" style="text-align: center;">Hasil Pencarian Buku</h4>
    </div>


    <!-- Pesan Pencarian -->
    <?php if (isset($keyword) && $keyword != ''): ?>
        <div class="alert alert-info shadow-sm text-center" role="alert">
            Hasil pencarian untuk: <strong><?= esc($keyword) ?></strong>
        </div>
    <?php endif; ?>

    <main>
                
        <div class="row">
            <?php if (!empty($buku)): ?>
                <?php foreach ($buku as $item): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 ">
                        <div class="card h-100 shadow-sm border-0 py-3">
                           <img src="<?= base_url('Uploads/cover/' . esc($item['cover'] ?? 'default.jpg')) ?>" 
                                class="img-fluid rounded" 
                                alt="Cover Buku <?= esc($item['judul']) ?>" 
                                style="height: 200px; width: 100%; object-fit: contain; background-color: white;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title" style="text-align: center;"><?= esc($item['judul']) ?></h5>
                                <p class="card-text mb-1" style="text-align: justify;"><i class="bi bi-tags-fill me-1"></i> <strong>Kategori:</strong> <?= esc($item['kategori']) ?></p>
                                <p class="card-text" style="text-align: justify;"><i class="bi bi-person-fill me-1"></i> <strong>Penulis:</strong> <?= esc($item['penulis']) ?></p>
                                <!-- <div class="mt-auto text-center">
                                    <a href="<?= base_url('uploads/pdf/' . $item['file_pdf']) ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-book me-1"></i> Baca PDF
                                    </a>
                                </div> -->
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center shadow-sm">
                        <i class="bi bi-exclamation-triangle me-1"></i> Tidak ada buku yang ditemukan.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

   <!-- Footer -->
   <footer style="background-color:#336699;" class="text-white mt-5 pt-5 pb-3 bg-primary">
        <div class="container">
            <div class="row">
                <!-- Kolom 1 -->
                <div class="col-md-4 mb-4">
                    <h5 style="text-align: left;"><i class="bi bi-book"></i><strong> E-LIBRARY </strong></h5>
                    <p style="font-size: 14px; text-align:justify" > 
                        E-Library SMK BKM adalah platform digital yang memudahkan siswa dan guru dalam mencari, membaca, dan meminjam buku secara online. Aplikasi ini mendukung proses belajar mengajar secara efisien dengan akses cepat terhadap berbagai koleksi buku.</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="text-white"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-twitter"></i></a>
                    </div>
                </div>

                <!-- Kolom Menu (dipindah ke tengah dengan offset) -->
                <div class="col-md-2 mb-4">
                    <h5><strong>MENU</strong></h5>
                    <ul class="list-unstyled" style="font-size:14px;" >
                        <li><a href="#" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="#about" class="text-white text-decoration-none">Tentang</a></li>
                        <li><a href="#katalog" class="text-white text-decoration-none">Katalog</a></li>
                        <li><a href="#kontak" class="text-white text-decoration-none">Kontak</a></li>
                    </ul>
                </div>

                <!-- Kolom 3 -->
                <div class="col-md-3 mb-4">
                    <h5 style="text-align: left;"><strong>KATALOG</strong></h5>
                    <ul class="list-unstyled" style="font-size:14px; text-align:left">
                        <?php foreach ($kategori as $kat): ?>
                            <li>
                                <a href="<?= base_url('/kategori/' . urlencode($kat['nama_kategori'])) ?>" class="text-white text-decoration-none">
                                    <?= esc($kat['nama_kategori']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                </div>

                <!-- Kolom 4 -->
                <div class="col-md-3 mb-4">
                    <h5 style="text-align: left;"><strong>KONTAK</strong></h5>
                    <p style="color: white; font-size:14px; text-align:left"><i class="bi bi-envelope"></i> smk_bkm@ymail.com</a></p>
                    <p style="font-size:14px; text-align:left"><i class="bi bi-telephone"></i> (021) 8242-7708</a></p>
                    <p style="font-size: 14px; text-align:justify"><i class="bi bi-geo-alt"></i> Jl. Raya Jatimulya (samping SPBU) No.25 Pondok Hijau Permai, Pengasinan, Rawalumbu, Kota Bekasi Kode Pos 17115
                    </p>
                </div>
            </div>
            <hr class="text-white">
            <div class="text-center" style="font-size:14px;">
                <p class="mb-0"><b>&copy; <span id="currentYear"></span> SMK Binakarya Mandiri Bekasi. All Rights Reserved.</b></p>
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNav');
            if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
            } else {
            navbar.classList.remove('scrolled');
            }
        });
    </script>

    <!-- Scripts -->
     <script> document.getElementById('currentYear').textContent = new Date().getFullYear();</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.js"></script>
    <script src="<?= base_url('js/scripts.js') ?>"></script>
    <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
</body>
</html>
