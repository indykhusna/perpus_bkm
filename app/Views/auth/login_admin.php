<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Masuk ke akun E-Library untuk mengakses layanan perpustakaan." />
    <meta name="author" content="SMK Binakarya Mandiri Bekasi" />
    <title>Login Admin - E-Library </title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/favicon.ico') ?>" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('css/styles.css') ?>" rel="stylesheet" />
    <style>
        body {
            background-image: none;
            background-color: #f8f9fa;
            display: flex;
            align-items: stretch;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            overflow: hidden;
        }
        .split-screen-container {
            display: flex;
            width: 100vw;
            min-height: 100vh;
        }
        .left-panel {
            background-color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-grow: 1;
            padding: 2rem;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .right-panel {
            /* Pastikan path gambar ini benar. bkm.jpg adalah nama file dari gambar yang Anda berikan terakhir. */
            background-image: url("<?= base_url('assets/img/bkm.jpg') ?>");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            flex-grow: 1;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .right-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }
        .login-card {
            max-width: 400px;
            width: 100%;
            padding: 0;
            border-radius: 0;
            box-shadow: none;
            background-color: transparent;
            position: relative;
            z-index: 2;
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
            background-color: transparent;
            border: 1px solid #ced4da;
            border-right: none;
        }
        .input-group > .form-control {
            border-left: 1px solid #ced4da;
        }
        .text-danger {
            font-size: 0.85rem;
        }
        .form-control-custom {
            border: none;
            border-bottom: 1px solid #ccc;
            border-radius: 0;
            padding-left: 0;
            box-shadow: none;
        }
        .form-control-custom:focus {
            border-color: #007bff;
            box-shadow: none;
        }
        .input-group-custom .form-control-custom {
            flex: 1;
        }
        .input-group-custom .input-group-text-custom {
            background-color: transparent;
            border: none;
            padding-right: 0;
            cursor: pointer;
            font-size: 1.25rem;
        }
        .login-card p a {
            font-weight: bold;
        }
        @media (min-width: 768px) {
            .left-panel {
                width: 50%;
            }
            .right-panel {
                width: 50%;
            }
        }
        @media (max-width: 767.98px) {
            .split-screen-container {
                flex-direction: column;
            }
            .left-panel, .right-panel {
                width: 100%;
                min-height: auto;
            }
            .right-panel {
                height: 250px;
            }
            .login-card {
                padding: 1.5rem;
                box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
                border-radius: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="split-screen-container">
        <div class="left-panel">
            <div class="login-card">
                <div class="text-center mb-4">
                    <h2 class="mt-0" style="font-weight: bold;">LOGIN PETUGAS</h2>
                    <p class="text-muted">Selamat Datang Di E-Library</p>
                </div>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                <form id="loginForm" action="<?= base_url('/login_admin') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-5">
                        <label for="email" class="form-label d-none">Email</label>
                        <div class="input-group input-group-custom">
                            <input type="email" class="form-control form-control-custom" id="email" name="email" placeholder="Masukkan Email Anda" required aria-describedby="emailHelp" />
                        </div>
                        <div id="emailHelp" class="form-text text-danger d-none">Masukkan email yang valid.</div>
                    </div>
                    <div class="mb-2">
                        <label for="password" class="form-label d-none">Kata Sandi</label>
                        <div class="input-group input-group-custom">
                            <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="Masukkan Password Anda" required />
                            <span class="input-group-text input-group-text-custom" id="togglePassword">
                                <i class="bi bi-eye-slash"></i> </span>
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary ">Login</button>
                    </div>

                </form>
            </div>
        </div>

        <div class="right-panel">
            </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const emailHelp = document.getElementById('emailHelp');

            emailInput.addEventListener('input', function () {
                const val = this.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(val) && val !== '') {
                    emailHelp.classList.remove('d-none');
                    this.classList.add('is-invalid');
                } else {
                    emailHelp.classList.add('d-none');
                    this.classList.remove('is-invalid');
                }
            });

            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

           if (togglePassword) {
            let icon = togglePassword.querySelector('i'); // Akan menemukan ikon yang sudah ada di HTML
            
            // Bagian ini adalah fallback; jika ikon tidak ada di HTML, ia akan membuatnya.
            // Jika Anda sudah menaruh <i class="bi bi-eye-slash"></i> di HTML, bagian ini tidak akan terpicu.
            if (!icon) { 
                icon = document.createElement('i');
                icon.classList.add('bi', 'bi-eye-slash');
                togglePassword.appendChild(icon);
            }
            
            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Ini yang membuat ikon berganti:
                icon.classList.toggle('bi-eye'); // Menambahkan/menghapus kelas untuk mata terbuka
                icon.classList.toggle('bi-eye-slash'); // Menambahkan/menghapus kelas untuk mata tertutup
            });
        }
    });
    </script>
</body>
</html>