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
            <a class="navbar-brand" href="#"><img style="width: 50px; height: 50px;" src="<?= base_url('assets/img/logo.png') ?>"> E-Library SMK Binakarya Mandiri Bekasi</a>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto my-2 my-lg-0 align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#katalog">Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                    <!-- <li class="nav-item"><a class="btn btn-primary nav-login-btn ms-3" href="<?= base_url('login') ?>" aria-label="Masuk ke akun perpustakaan"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a></li>
                    <li class="nav-item"><a class="btn btn-outline-primary nav-login-btn ms-3" href="<?= base_url('register') ?>" aria-label="Daftar akun baru di perpustakaan"><i class="bi bi-person-plus-fill me-1"></i>Register</a></li> -->
                    <li class="nav-item border-start border-2 ms-3 me-3 d-none d-lg-block" style="height: 25px;"></li> <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>">Masuk</a></li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-3" href="<?= base_url('register') ?>" style="background-color: #004080; border-color: #004080;">Daftar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="masthead">
        <div class="container px-4 px-lg-5 h-100">
            <div class="row gx-4 gx-lg-5 h-100 align-items-center justify-content-center text-center">
                <div class="col-lg-10 align-self-end">
                    <h1 class="text-white font-weight-bold">Selamat Datang di E-Library <br> SMK Binakarya Mandiri Bekasi</h1>
                    <hr class="divider" />
                </div>
                <div class="col-lg-8 align-self-baseline">
                    <form action="<?= base_url('cari') ?>" method="get" class="input-group w-50 mx-auto mt-4">
                        <input type="text" name="q" class="form-control" placeholder="Cari Buku..." value="<?= isset($keyword) ? esc($keyword) : '' ?>">
                        <button class="btn btn-primary" type="submit">Cari</button>
                    </form>
                </div>
            </div>
        </div>
    </header>  

    <!-- About Section -->
    <section id="about" class="py-5 bg-primary text-white">
        <div class="container text-center">
           <h2> <strong> Tentang E-Library </strong> </h2> 
           <hr class="divider" />
           <div class="row gx-4 gx-lg-5 align-items-center justify-content-center"> <div class="col-lg-6 col-md-8 order-md-2 mb-4 mb-md-0"> <img src="<?= base_url('assets/img/bkm.jpg') ?>" alt="Tentang E-Library" class="img-fluid rounded shadow-lg"> </div>
            <div class="col-lg-6 col-md-8 order-md-1"> 
                <p class="lead mb-0" style="text-align: justify;"> E-Library SMK BKM adalah platform digital yang memudahkan siswa dan guru dalam mencari, membaca, dan meminjam buku secara online. 
                Aplikasi ini mendukung proses belajar mengajar secara efisien dengan akses cepat terhadap berbagai koleksi buku.
                </p>
            </div>
        </div>
    </section>

    <!-- Modal Tentang
    <div class="modal fade" id="modalTentang" tabindex="-1" aria-labelledby="modalTentangLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="modalTentangLabel">Tentang E-Library</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-dark">
            <div class="mb-3">
                <h5 class="fw-semibold">Apa itu E-Library SMK Binakarya Mandiri Bekasi?</h5>
                <p>
                    E-Perpustakaan SMK adalah platform digital yang memudahkan siswa dan guru dalam mencari, membaca, dan meminjam buku secara online. 
                    Aplikasi ini mendukung proses belajar mengajar secara efisien dengan akses cepat terhadap berbagai koleksi buku.
                </p>
            </div>
            <div class="mb-3">
                <h5 class="fw-semibold">Fitur Unggulan</h5>
                <ul>
                    <li>Pencarian buku berdasarkan kategori, judul, atau penulis</li>
                    <li>Peminjaman dan pengembalian buku secara online</li>
                    <li>Antarmuka yang mudah digunakan dan ramah pengguna</li>
                    <li>Dukungan untuk pembelajaran jarak jauh</li>
                </ul>
            </div>
            <div>
                <h5 class="fw-semibold">Tujuan</h5>
                <p>
                    Meningkatkan literasi dan minat baca di lingkungan sekolah serta mendukung digitalisasi perpustakaan agar dapat diakses kapan saja dan di mana saja.
                </p>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
        </div>
    </div>
    </div> -->

    <!-- Book Categories -->
   <section id="katalog" class="py-5 bg-white">
        <div class="container">
            <h2 class="mb-4 text-center">Katalog Buku</h2>
            <hr class="divider" />
            <!-- <p class="text-muted mb-4 text-center">Koleksi buku yang ada di perpustakaaan SMK Binakarya Mandiri</p> -->
            <!-- Kategori -->
            <div class="row mb-4 category-scroll">
                <div class="col-md-2 mb-2">
                    <a href="<?= base_url('/') ?>#katalog" class="text-decoration-none">
                        <div class="category-box <?= ($selectedKategori == 'Semua') ? 'active' : '' ?>">Semua</div>
                    </a>
                </div>
                <?php foreach ($kategori as $kat): ?>
                    <div class="col-md-2 mb-2">
                        <a href="<?= base_url('/kategori/' . urlencode($kat['nama_kategori'])) ?>#katalog" class="text-decoration-none">
                            <div class="category-box <?= ($selectedKategori == $kat['nama_kategori']) ? 'active' : '' ?>">
                                <?= esc($kat['nama_kategori']) ?>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Daftar Buku -->
            <div class="row">
                <?php foreach ($buku as $b): ?>
                    <div class="col-md-4 text-center mb-4">
                        <?php if ($b['cover']): ?>
                            <img src="<?= base_url('uploads/cover/' . $b['cover']) ?>" class="img-fluid mb-2" style="height: 200px; object-fit: cover;" alt="Cover Buku">
                        <?php else: ?>
                            <div class="placeholder-img"></div>
                        <?php endif; ?>
                        <p class="fw-bold mb-1"><?= esc($b['judul']) ?></p>
                        <p class="text-muted"><?= esc($b['kategori']) ?> - <?= esc($b['penulis']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

         <!-- Mengapa Memilih E-Library SMK BKM? -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-3">Mengapa Memilih E-Library SMK BKM?</h2>
            <p class="mb-4 text-muted">Kami menyediakan akses mudah ke berbagai koleksi buku, mendukung proses belajar mengajar, dan meningkatkan minat baca siswa.</p>
            <div class="row">
                <div class="col-md-4">
                    <i class="bi bi-book fs-1 mb-3"></i>
                    <h5>Koleksi Lengkap</h5>
                    <p class="text-muted">Akses ke puluhan buku dari berbagai kategori dan genre.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-search fs-1 mb-3"></i>
                    <h5>Pencarian Mudah</h5>
                    <p class="text-muted">Fitur pencarian yang cepat dan efisien untuk menemukan buku yang Anda butuhkan.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-check-circle-fill fs-1 mb-3"></i>
                    <h5>Peminjaman Instan</h5>
                    <p class="text-muted">Dapatkan buku yang kamu inginkan dengan proses yang cepat dan mudah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Books -->
    <section class="py-5">
        <div class="container">
            <h2 class="mb-4 text-center">Beberapa Koleksi Buku Kami</h2>
            <hr class="divider" />
            <!-- <p class="text-muted mb-4">"There is no one who loves pain itself, who seeks after it and wants to have it..."</p> -->
            <p class="text-muted mb-4 text-center">Temukan berbagai koleksi buku terbaru dan terpopuler yang siap mendukung kebutuhan belajar dan hiburan Anda di perpustakaan kami.</p>
            <div class="row">
                <?php if (!empty($beberapabuku)): ?>
                    <?php foreach ($beberapabuku as $item): ?>
                        <div class="col-md-4 text-center mb-4">
                            <img src="<?= base_url('uploads/cover/' . $item['cover']) ?>" alt="<?= esc($item['judul']) ?>" class="img-fluid mb-2" style="height: 200px; object-fit: cover;">
                            <h5><?= esc($item['judul']) ?></h5>
                            <p class="text-muted"><strong>Kategori :</strong> <?= esc($item['nama_kategori']) ?></p>
                            <p class="text-muted"><strong>Penulis :</strong> <?= esc($item['penulis']) ?></p>
                            <!-- <a href="<?= base_url('uploads/pdf/' . $item['file_pdf']) ?>" class="btn btn-sm btn-outline-primary" target="_blank">Baca PDF</a> -->
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Tidak ada data buku tersedia.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Bergabunglah dengan Kami! -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center">
            <h2 class="mb-3">Bergabunglah dengan Kami!</h2>
            <p class="mb-4">Daftar sekarang untuk mendapatkan akses penuh ke koleksi buku kami dan nikmati pengalaman membaca yang menyenangkan.</p>
            <a href="<?= base_url('register') ?>" class="btn btn-light ">Daftar Sekarang</a>
        </div>
    </section>

    <section>
        <div class="container text-center py-5">
            <h2 class="mb-3">Galeri Perpustakaan</h2>
            <hr class="divider" />
            
            <div class="row gx-4 gx-lg-2 " style="width: 100%; height: 100%; margin: 0 auto;">
                <img src="<?= base_url('assets/img/gambar1.jpg') ?>" class="col-md-4 img-fluid mb-3" alt="Galeri 1">
                <img src="<?= base_url('assets/img/gambar2.jpg') ?>" class="col-md-4 img-fluid mb-3" alt="Galeri 2">
                <img src="<?= base_url('assets/img/gambar3.jpg') ?>" class="col-md-4 img-fluid mb-3" alt="Galeri 3">
                <img src="<?= base_url('assets/img/gambar4.jpg') ?>" class="col-md-4 img-fluid mb-3" alt="Galeri 4">
                <img src="<?= base_url('assets/img/gambar5.jpg') ?>" class="col-md-4 img-fluid mb-3" alt="Galeri 5">
                <img src="<?= base_url('assets/img/gambar2.jpg') ?>" class="col-md-4 img-fluid mb-3" alt="Galeri 6">
                </div>
        </div> 
    </section>

    <!-- Contact Section -->
    <section class="page-section" id="kontak">
        <div class="container px-2 px-lg-2">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-lg-8 col-xl-6 text-center">
                    <h2 class="mt-0">Hubungi Kami!</h2>
                    <hr class="divider" />
                    <p class="text-muted mb-5">Ingin tahu lebih banyak tentang perpustakaan kami atau memiliki pertanyaan? Kirim pesan, dan kami akan segera menghubungi Anda!</p>
                </div>
            </div>
            <div class="row gx-4 gx-lg-5 justify-content-center mb-5">
                <div class="col-lg-6">
                    <form id="contactForm">
                        <!-- Name input-->
                        <div class="form-floating mb-3">
                            <input class="form-control" id="name" type="text" placeholder="Masukkan nama Anda..." required />
                            <label for="name" >Nama Lengkap</label>
                            <!-- <div class="invalid-feedback">Nama wajib diisi.</div> -->
                        </div>
                        <!-- Email address input-->
                        <div class="form-floating mb-3">
                            <input class="form-control" id="email" type="email" placeholder="nama@contoh.com" required />
                            <label for="email">Alamat Email</label>
                            <div class="invalid-feedback">Email wajib diisi dan harus valid.</div>
                        </div>
                        <!-- Phone number input-->
                        <div class="form-floating mb-3">
                            <input class="form-control" id="phone" type="tel" placeholder="(123) 456-7890" required />
                            <label for="phone">Nomor Telepon</label>
                            <div class="invalid-feedback">Nomor telepon wajib diisi.</div>
                        </div>
                        <!-- Message input-->
                        <div class="form-floating mb-3">
                            <textarea class="form-control" id="message" placeholder="Masukkan pesan Anda..." style="height: 10rem" required></textarea>
                            <label for="message">Pesan</label>
                            <div class="invalid-feedback">Pesan wajib diisi.</div>
                        </div>
                        <!-- Submit Button-->
                        <div class="d-grid">
                            <button class="btn btn-primary btn-xl" id="submitButton" type="submit">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-lg-4 text-center mb-5 mb-lg-0">
                    <i class="bi-phone fs-2 mb-3 text-muted"></i>
                    <div>+62 812-3456-7890</div>
                </div>
            </div> -->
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
                        <li><a href="#katalog" class="text-white text-decoration-none">Buku</a></li>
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
