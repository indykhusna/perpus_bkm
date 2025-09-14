<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Selamat datang di E-Library SMK Binakarya Mandiri Bekasi, tempat terbaik untuk mengakses koleksi buku dan mendukung pembelajaran siswa." />
        <meta name="author" content="SMK Binakarya Mandiri Bekasi" />
        <title>E-Library SMK Binakarya Mandiri Bekasi</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap Icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css" />
        <!-- SimpleLightbox plugin CSS-->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="<?= base_url('css/styles.css') ?>" rel="stylesheet" />
        <!-- Custom CSS for Login Button -->
        <style>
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
            .category-box {
                border: 1px solid #ddd;
                border-radius: 25px;
                padding: 10px 20px;
                text-align: center;
                cursor: pointer;
                transition: all 0.3s ease;
                font-weight: 500;
            }

            .category-box:hover {
                background-color: #0d6efd;
                color: #fff;
            }

            .category-box.active {
                background-color: #0d6efd;
                color: #fff;
            }

            .custom-btn-hover:hover {
                background-color: #0d6efd !important;
                color: white !important;
                border-color: #0d6efd !important;
            }

            @media (max-width: 768px) {
                .category-scroll {
                    overflow-x: auto;
                    white-space: nowrap;
                }

                .category-scroll .col-md-2 {
                    display: inline-block;
                    float: none;
                    width: auto;
                    margin-right: 10px;
                }
            @media (max-width: 991px) {
                .nav-login-btn {
                    margin: 0.5rem 1rem;
                    display: inline-block;
                    width: auto;
                }
            }
        }
        </style>
    </head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand" href="<?= base_url() ?>"><i class="bi bi-book"></i> E-Library SMK Binakarya Mandiri bekasi</a>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto my-2 my-lg-0 align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#katalog">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                    <li class="nav-item"><a class="btn btn-primary nav-login-btn ms-3" href="<?= base_url('login') ?>" aria-label="Masuk ke akun perpustakaan"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="masthead" style="min-height: 40vh; height: auto;">
        <div class="container px-4 px-lg-5 my-5 text-center">
            <h1 class="text-white display-4 fw-bolder">Selamat Datang di E-Library <br> SMK Binakarya Mandiri Bekasi</h1>
            <hr class="divider" />
    </header>  

    <section class="py-5" id="about">
        <div class="container px-4 px-lg-5">
            <div class="text-center mb-5">
                <h2 class="fw-bolder">Tentang E-Library</h2>
                <p class="lead mb-4">E-Library SMK Binakarya Mandiri Bekasi adalah platform digital yang memudahkan siswa dan guru dalam mencari, membaca, dan meminjam buku secara online.</p>
            </div>
            <div class="row gx-4 gx-lg-5">
                <div class="col-md-6">
                    <p style="font-size: 14px; text-align:justify">Aplikasi ini mendukung proses belajar mengajar secara efisien dengan akses cepat terhadap berbagai koleksi buku. Dengan antarmuka yang user-friendly, siswa dapat dengan mudah menemukan buku yang mereka butuhkan untuk menunjang pembelajaran.</p>
                </div>
                <div class="col-md-6" style=" width: 50%;">
                    <img src="<?= base_url('assets/img/bkm.jpg') ?>" alt="Tentang E-Library" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>  



        <!-- Footer -->
   <footer style="background-color:#336699;" class="text-white mt-5 pt-5 pb-3 bg-primary">
        <div class="container">
            <div class="row">
                <!-- Kolom 1 -->
                <div class="col-md-4 mb-4">
                    <h5><i class="bi bi-book"></i><strong> E-LIBRARY </strong></h5>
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
                    <h5><strong>KATALOG</strong></h5>
                    <ul class="list-unstyled" style="font-size:14px;">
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
                    <h5><strong>KONTAK</strong></h5>
                    <p style="color: white; font-size:14px;"><i class="bi bi-envelope"></i> smk_bkm@ymail.com</a></p>
                    <p style="font-size:14px;"><i class="bi bi-telephone"></i> (021) 8242-7708</a></p>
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
        document.getElementById('currentYear').textContent = new Date().getFullYear();
        document.getElementById('contactForm').addEventListener('submit', function(event){
            event.preventDefault();

            // Ambil value inputan
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const message = document.getElementById('message').value.trim();

            // Validasi sederhana
            if (!name || !email || !phone || !message) {
                alert('Semua field wajib diisi!');
                return;
            }
            // Validasi format email sederhana
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Format email tidak valid!');
                return;
            }

            // Format pesan untuk WA
            const text = 
                `Halo, saya ingin menghubungi E-Libraray SMK Binakarya Mandiri Bekasi.%0A` +
                `Nama: ${name}%0A` +
                `Email: ${email}%0A` +
                `Nomor Telepon: ${phone}%0A` +
                `Pesan: ${message}`;

            // Nomor WA tujuan (ganti dengan nomor kamu)
            const waNumber = '6281234567890'; // contoh nomor Indonesia +62...

            // URL WhatsApp dengan pesan
            const waUrl = `https://wa.me/${waNumber}?text=${text}`;

            // Redirect ke WhatsApp
            window.open(waUrl, '_blank');
        });
    </script>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SimpleLightbox plugin JS-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.js"></script>
    <!-- Core theme JS-->
    <script src="<?= base_url('js/scripts.js') ?>"></script>
    <!-- SB Forms JS-->
    <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
</body>
</html>
