<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Masuk ke akun E-Library SMK untuk mengakses layanan perpustakaan." />
    <meta name="author" content="SMK Perpustakaan" />
    <title>Masuk - E-Library SMK</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/favicon.ico') ?>" />
    <!-- Bootstrap Icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="<?= base_url('css/styles.css') ?>" rel="stylesheet" />
    <!-- Custom CSS for Login Page -->
    <style>
        body {
            background-image: url("<?= base_url('assets/img/books-2596809_1280.jpg') ?>");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            position: relative;
        }
        /* Overlay untuk keterbacaan */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Overlay gelap semi-transparan */
            z-index: 1;
        }
        .login-card {
            max-width: 400px;
            width: 100%;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            background-color: rgba(255, 255, 255, 0.95); /* Sedikit transparansi */
            position: relative;
            z-index: 2; /* Di atas overlay */
        }
        .login-card .btn-primary {
            border-radius: 20px;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }
        .login-card .btn-primary:hover {
            background-color: #005f99;
            transform: translateY(-1px);
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
        }
        .form-control {
            border-left: none;
        }
        .text-danger {
            font-size: 0.85rem;
        }
        @media (max-width: 576px) {
            .login-card {
                margin: 1rem;
                padding: 1.5rem;
            }
        }
        /* Fallback jika gambar gagal dimuat */
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h2 class="mt-0">Masuk</h2>
            <p class="text-muted">E-Library SMK Binakarya Mandiri Bekasi</p>
        </div>
         <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <!-- Display error message if any -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" role="alert">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        <form id="loginForm" action="/login" method="post">
            <!-- CSRF Token -->
            <?= csrf_field() ?>
            <!-- Input untuk NIS atau Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" required aria-describedby="emailHelp" />
                </div>
                <div id="emailHelp" class="form-text text-danger d-none">Masukkan email yang valid.</div>
            </div>
            <!-- Password Input -->
            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required />
                </div>
            </div>
            <!-- Submit Button -->
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary">Masuk</button>
            </div>
        </form>
        <!-- Links -->
        <div class="text-center">
            <p class="mb-2"><a href="<?= base_url() ?>" class="text-primary">Kembali ke Beranda</a></p>
            <p>Belum punya akun? <a href="<?= base_url('register') ?>" class="text-primary">Daftar sekarang</a></p>
        </div>
    </div>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Client-side validation -->
    <script>
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            const identifier = document.getElementById('identifier').value.trim();
            const identifierHelp = document.getElementById('identifierHelp');

            // Cek apakah input valid: 
            // Jika angka semua dan 8 karakter (NIS) atau valid email
            const nisRegex = /^\d{10}$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!(nisRegex.test(identifier) || emailRegex.test(identifier))) {
                e.preventDefault();
                identifierHelp.classList.remove('d-none');
                document.getElementById('identifier').classList.add('is-invalid');
            } else {
                identifierHelp.classList.add('d-none');
                document.getElementById('identifier').classList.remove('is-invalid');
            }
        });

        // Remove error on input
        document.getElementById('identifier').addEventListener('input', function () {
            const val = this.value.trim();
            const nisRegex = /^\d{10}$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (nisRegex.test(val) || emailRegex.test(val)) {
                document.getElementById('identifierHelp').classList.add('d-none');
                this.classList.remove('is-invalid');
            }
        });
    </script>
</body>
</html>
