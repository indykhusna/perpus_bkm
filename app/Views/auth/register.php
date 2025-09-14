<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Daftar akun baru di E-Perpustakaan SMK untuk mengakses layanan perpustakaan." />
    <meta name="author" content="SMK Perpustakaan" />
    <title>Daftar - E-Perpustakaan SMK</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/favicon.ico') ?>" />
    <!-- Bootstrap Icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="<?= base_url('css/styles.css') ?>" rel="stylesheet" />
    <!-- Custom CSS -->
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
            background-color: #f8f9fa;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }
        .register-card {
            max-width: 700px;
            width: 100%;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            background-color: rgba(255, 255, 255, 0.95);
            position: relative;
            z-index: 2;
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
        @media (max-width: 768px) {
            .register-card {
                max-width: 90%;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="text-center mb-4">
            <h2>Daftar</h2>
            <p class="text-muted">E-Library SMK Binakarya Mandiri Bekasi</p>
        </div>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <form id="registerForm" action="/register" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nis">NIS</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="nis" name="nis" maxlength="10" placeholder="Masukkan NIS" />
                    </div>
                    <div id="nisHelp" class="form-text text-danger d-none">NIS harus 10 karakter.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap" required />
                    </div>
                    <div id="nameHelp" class="form-text text-danger d-none">Nama minimal 3 karakter.</div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email" required />
                    </div>
                    <div id="emailHelp" class="form-text text-danger d-none">Email tidak valid.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_hp">No. HP</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" required />
                    </div>
                    <div id="noHpHelp" class="form-text text-danger d-none">Nomor HP tidak valid.</div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Min. 6 karakter" required />
                    </div>
                    <div id="passwordHelp" class="form-text text-danger d-none">Minimal 6 karakter.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="confirm_password">Konfirmasi Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Ulangi kata sandi" required />
                    </div>
                    <div id="confirmPasswordHelp" class="form-text text-danger d-none">Kata sandi tidak cocok.</div>
                </div>
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary">Daftar</button>
            </div>
        </form>
        <div class="text-center">
            <p><a href="<?= base_url() ?>" class="text-primary">Kembali ke Beranda</a></p>
            <p>Sudah punya akun? <a href="<?= base_url('/login') ?>" class="text-primary">Masuk sekarang</a></p>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            let isValid = true;

            const nis = document.getElementById('nis');
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const noHp = document.getElementById('no_hp');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');

            if (nis.value && nis.value.length !== 10) {
                nis.classList.add('is-invalid');
                document.getElementById('nisHelp').classList.remove('d-none');
                isValid = false;
            } else {
                nis.classList.remove('is-invalid');
                document.getElementById('nisHelp').classList.add('d-none');
            }

            // Name
            if (name.value.trim().length < 3) {
                name.classList.add('is-invalid');
                document.getElementById('nameHelp').classList.remove('d-none');
                isValid = false;
            } else {
                name.classList.remove('is-invalid');
                document.getElementById('nameHelp').classList.add('d-none');
            }

            // Email
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email.value)) {
                email.classList.add('is-invalid');
                document.getElementById('emailHelp').classList.remove('d-none');
                isValid = false;
            } else {
                email.classList.remove('is-invalid');
                document.getElementById('emailHelp').classList.add('d-none');
            }

            // No. HP
            const phonePattern = /^08\d{8,11}$/;
            if (!phonePattern.test(noHp.value)) {
                noHp.classList.add('is-invalid');
                document.getElementById('noHpHelp').classList.remove('d-none');
                isValid = false;
            } else {
                noHp.classList.remove('is-invalid');
                document.getElementById('noHpHelp').classList.add('d-none');
            }

            // Password
            if (password.value.length < 6) {
                password.classList.add('is-invalid');
                document.getElementById('passwordHelp').classList.remove('d-none');
                isValid = false;
            } else {
                password.classList.remove('is-invalid');
                document.getElementById('passwordHelp').classList.add('d-none');
            }

            // Confirm Password
            if (confirmPassword.value !== password.value) {
                confirmPassword.classList.add('is-invalid');
                document.getElementById('confirmPasswordHelp').classList.remove('d-none');
                isValid = false;
            } else {
                confirmPassword.classList.remove('is-invalid');
                document.getElementById('confirmPasswordHelp').classList.add('d-none');
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
