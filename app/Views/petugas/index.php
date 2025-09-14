<?php
// Include header and navbar
echo $this->include('layout/header');
echo $this->include('layout/navbar_pertugas');
?>

<style>
    /* Styling for hover effect on cards */
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
        transform: scale(1.05);
        box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
    }
    body {
        padding-left: 280px; /* Adjust for sidebar width (280px as per sidebar.php) */
        padding-top: 70px; /* Add padding-top to body to prevent content being hidden by fixed navbar */
        background-color: #f0f2f5; /* Light grey background for content area */
    }
    .sidebar {
        position: fixed;
        top: 0; /* Keep top: 0, but body padding will shift content */
        left: 0;
        width: 280px; /* Updated width to match sidebar.php */
        min-height: 100vh;
        background: #ffffff; /* Background for the sidebar */
        padding-top: 70px; /* Add padding-top to sidebar as well */
        z-index: 1000;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); /* Added shadow for sidebar */
    }
    .content-wrapper { /* New wrapper for main content to handle padding and background */
        margin-left: 0; /* Reset margin for content area */
        padding: 20px;
        min-height: calc(100vh - 70px); /* Adjust min-height if body padding is used */
        background-color: #f0f2f5; /* Consistent background for content area */
    }

    @media (max-width: 768px) {
        body {
            padding-left: 0; /* Remove padding-left on small screens */
            padding-top: 0; /* Remove padding-top on small screens, sidebar will cover */
        }
        .sidebar {
            width: 250px; /* Adjusted width for mobile sidebar if needed */
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
            padding-top: 0; /* Remove padding-top for mobile sidebar */
        }
        .sidebar.active {
            transform: translateX(0);
        }
        .content-wrapper {
            margin-left: 0;
            padding: 15px; /* Adjust padding for smaller screens */
            min-height: 100vh; /* Reset min-height for mobile */
        }
        .navbar-toggler {
            display: block; /* Ensure toggler is visible on mobile */
        }
    }

    .dashboard-header {
        margin-top: 0; /* No need for margin-top here if body has padding-top */
        padding-bottom: 20px;
        border-bottom: 1px solid #e0e0e0;
        margin-bottom: 30px;
    }


    .card-dashboard {
        background-color: #ffffff;
        border-radius: 8px;
        padding: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        display: flex; /* Menggunakan flexbox untuk mensejajarkan ikon dan konten teks */
        align-items: center; /* Menyelaraskan item secara vertikal di tengah */
        min-height: 120px; /* Ensure consistent card height */
    }
    .card-dashboard i {
        /* Warna ikon dari screenshot baru adalah hitam/abu-abu gelap */
        color: #336699;
        margin-right: 10px; /* Memberi jarak antara ikon dan teks */
        flex-shrink: 0; /* Mencegah ikon menyusut */
        font-size: 2rem; /* Memperbesar ukuran ikon */
    }
    .card-dashboard .card-content { /* Membungkus teks label dan nilai */
        display: flex;
        flex-direction: column; /* Menata teks label dan nilai secara vertikal */
        justify-content: center; /* Menyelaraskan teks di tengah jika ada ruang lebih */
        flex-grow: 1; /* Memungkinkan konten teks memenuhi sisa ruang */
        margin-right: 0; /* Memberi jarak antara konten teks dan tepi kanan */
        text-align: left; /* Menyelaraskan teks ke kiri */
        width: 100%; /* Memastikan konten teks mengambil lebar penuh */
        padding-left: 10px; /* Memberi jarak antara ikon dan teks */
        box-sizing: border-box; /* Memastikan padding tidak menambah lebar total */
        height: 100%; /* Memastikan konten teks mengisi tinggi penuh kartu */
    }
    .card-dashboard .card-title {
        color: #6c757d;
        font-size: 1.1rem; /* Ukuran font lebih besar untuk label */
        margin-bottom: 2px; /* Mengurangi jarak antara label dan nilai */
    }
    .card-dashboard .card-text {
        /* Warna teks nilai dari screenshot baru adalah hitam */
        color: #343a40;
        font-size: 2rem; /* Ukuran font lebih besar untuk nilai */
        font-weight: bold; /* Mengatur bobot font tebal */
        align-items: center; /* Menyelaraskan item secara vertikal di tengah */
        justify-content: center;   /* Menyelaraskan item secara horizontal di tengah */
    }
    .chart-container {
        background-color: #ffffff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }
    .chart-container h5 {
        margin-bottom: 20px;
        color: #343a40;
    }

    /* Style for the "Belum Diverifikasi" and "Request Pinjam Buku" sections */
    .request-card {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }
    .request-item {
        display: flex; /* Use flexbox */
        align-items: center; /* Vertically align items */
        margin-bottom: 15px;
    }
    .request-item:last-child {
        margin-bottom: 0;
    }
    .request-item .avatar {
        flex-shrink: 0; /* Prevent avatar from shrinking */
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e9ecef;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 15px;
        color: #6c757d;
        font-size: 1.2rem;
    }
    .request-item .info {
        flex-grow: 1; /* Allow info div to take available space */
        display: flex; /* Use flexbox for info content */
        flex-direction: column; /* Stack h6 and p vertically */
    }
    .request-item .info h6 {
        margin-bottom: 0;
        color: #343a40;
    }
    .request-item .info p {
        margin-bottom: 0;
        font-size: 0.85rem;
        color: #6c757d;
    }
</style>
<div class="d-flex">
    <?php echo $this->include('layout/sidebar'); ?>

    <div class="content-wrapper w-100">
        <div class="container-fluid">
             <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <div class="row">
                <div class="col-12 dashboard-header">
                    <h1 class="mb-0 text-dark">DASHBOARD</h1>
                </div>
            </div>

             <div class="row mt-2">
                <div class="col-lg-2 mb-4">
                    <div class="card card-dashboard h-100 hover-scale">
                        <div class="card-content">
                            <h5 class="card-title"><i class="fas fa-users"></i>Anggota</h5>
                            <p class="card-text"><?= $total_anggota ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 mb-4">
                    <div class="card card-dashboard h-100 hover-scale">
                        <div class="card-content">
                            <h5 class="card-title "><i class="fas fa-book-open"></i>Dipinjam</h5>
                            <p class="card-text"><?= $total_peminjaman ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 mb-4">
                    <div class="card card-dashboard h-100 hover-scale">
                        <div class="card-content">
                            <h5 class="card-title"><i class="fas fa-book"></i>Total Buku</h5>
                            <p class="card-text"><?= $total_buku ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 mb-4">
                    <a href="/petugas/kelola-peminjaman/pengajuan" class="text-decoration-none text-dark">
                        <div class="card card-dashboard h-100 hover-scale">
                            <div class="card-content">
                                <h5 class="card-title "><i class="fas fa-hourglass-half" style="color:darkorange"></i>Request Pinjam</h5>
                                <p class="card-text"><?= $request_pinjam_buku ?></p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-2 mb-4">
                    <div class="card card-dashboard h-100 hover-scale">
                        <div class="card-content">
                            <h5 class="card-title"><i class="fas fa-user" style="color:darkorange"></i>Request Member</h5>
                            <p class="card-text"><?= $anggota_nonaktif ?></p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mt-2">
                <div class="col-md-6 mb-4">
                    <div class="chart-container">
                        <h6>Banyaknya Buku Yang Dipinjam</h6>
                        <hr class="divider" />
                        <canvas id="grafikBulanan"></canvas>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="chart-container">
                        <h6>Buku Yang Sering Dipinjam</h6>
                        <hr class="divider" />
                        <canvas id="grafikPopuler"></canvas>
                    </div>
                </div>

                <!-- <div class="col-md-3 mb-4">
                    <div class="request-card">
                        <h6>Anggota Belum Diverifikasi <i class="fas fa-info-circle text-info" style="font-size: 1.5rem;"></i></h6>
                        <hr class="divider" />
                        <?php if (!empty($anggota_belum_diverifikasi)): ?>
                            <?php foreach ($anggota_belum_diverifikasi as $anggota): ?>
                                <a href="/petugas/kelola-anggota" class="text-decoration-none text-dark">
                                    <div class="request-item py-2" style="background-color: #f7f7f7; border-radius: 5px; margin-bottom: 10px; display: flex; padding: 10px;
                                    border: 1px solid #ddd; ">
                                        <div class="avatar"><i class="fas fa-user"></i></div>
                                        <div class="info">
                                            <h6><?= $anggota['nama'] ?></h6>
                                            <p><?= $anggota['email'] ?></p>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p class="text-muted">Tidak ada anggota yang perlu diverifikasi.</p>
                        <?php endif; ?>
                    </div>

                    <div class="request-card">
                        <h6>Request Pinjaman Buku <i class="fas fa-info-circle text-info" style="font-size: 1.5rem;"></i></h6>
                        <hr class="divider" />
                        <?php if (!empty($request_pinjam_buku_list)): ?>
                            <?php foreach ($request_pinjam_buku_list as $request): ?>
                                <a href="/petugas/kelola-peminjaman/pengajuan" class="text-decoration-none text-dark">
                                    <div class="request-item py-2" style="background-color: #f7f7f7; border-radius: 5px; margin-bottom: 10px; display: flex; padding: 10px;
                                    border: 1px solid #ddd; ">
                                        <div class="avatar"><i class="fas fa-book"></i></div>
                                        <div class="info">
                                            <h6><?= $request['judul_buku'] ?></h6>
                                            <p><?= $request['nama_anggota'] ?></p>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">Tidak ada request pinjaman buku.</p>
                        <?php endif; ?>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctxBulanan = document.getElementById('grafikBulanan').getContext('2d');
    const grafikBulanan = new Chart(ctxBulanan, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($grafik_bulanan, 'periode')) ?>,
            datasets: [{
                label: 'Total Peminjaman',
                data: <?= json_encode(array_column($grafik_bulanan, 'total')) ?>,
                backgroundColor: 'rgb(41, 128, 185)'
            }]
        },
        options: {
            plugins: {
                legend: {
                    labels: {
                        color: 'black'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: 'black'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                }
            },
            y: {
                ticks: {
                    color: 'black'
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.1)'
                }
            }
        }
    });

    const ctxPopuler = document.getElementById('grafikPopuler').getContext('2d');
    const grafikPopuler = new Chart(ctxPopuler, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($buku_terpopuler, 'judul')) ?>,
            datasets: [{
                label: 'Jumlah Dipinjam',
                data: <?= json_encode(array_column($buku_terpopuler, 'total')) ?>,
                backgroundColor: [
                    'rgb(231, 76, 60)',
                    'rgb(52, 152, 219)',
                    'rgb(46, 204, 113)',
                    'rgb(241, 196, 15)',
                    'rgb(155, 89, 182)'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: 'black'
                    }
                }
            }
        }
    });

    // Toggle sidebar on mobile
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.querySelector('.sidebar');
        const toggler = document.querySelector('.navbar-toggler');
        if (toggler) {
            toggler.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
        }
    });
</script>

<?php
// Include footer
echo $this->include('layout/footer');
?>