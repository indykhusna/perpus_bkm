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