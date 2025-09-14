<div class="bg-white sidebar p-3" style="min-height: 100vh; width: 280px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);">
    <div class="text-center py-4">
        <img style="width: 70px; height: auto;" src="<?= base_url('assets/img/logo.png') ?>" alt="Logo">
        </div>

    <hr class="sidebar-divider my-0">

    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
        <span>DASHBOARD</span>
    </h6>
    <ul class="nav flex-column mb-2">
        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center" href="/petugas">
                <i class="fas fa-fw fa-tachometer-alt me-2"></i>
                Dashboard
            </a>
        </li>
    </ul>

    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
        <span>PENGELOLAAN PENGGUNA</span>
    </h6>
    <ul class="nav flex-column mb-2">
        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseAnggota" aria-expanded="false" aria-controls="collapseAnggota">
                <i class="fas fa-fw fa-users me-2"></i>
                Anggota
                <i class="fas fa-chevron-down ms-auto"></i>
            </a>
            <div class="collapse" id="collapseAnggota">
                <ul class="nav flex-column sub-menu ps-4">
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="/petugas/kelola-anggota/pengajuan">Pengajuan Anggota</a> </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="/petugas/kelola-anggota">Daftar Anggota</a>
                    </li>
                </ul>
            </div>
        </li>
    </ul>

    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
        <span>PENGELOLAAN BUKU</span>
    </h6>
    <ul class="nav flex-column mb-2">

        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseBuku" aria-expanded="false" aria-controls="collapseBuku">
                <i class="fas fa-fw fa-book me-2"></i>
                Buku
                <i class="fas fa-chevron-down ms-auto"></i>
            </a>
                <div class="collapse" id="collapseBuku">
                    <ul class="nav flex-column sub-menu ps-4">
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="/petugas/kelola-kategori">Kelola Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="/petugas/kelola-buku">Kelola Buku</a>
                        </li>
                    </ul>
                </div>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePeminjaman" aria-expanded="false" aria-controls="collapsePeminjaman">
                <i class="fas fa-fw fa-arrow-right me-2"></i>
                Peminjaman
                <i class="fas fa-chevron-down ms-auto"></i>
            </a>
                <div class="collapse" id="collapsePeminjaman">
                    <ul class="nav flex-column sub-menu ps-4">
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="/petugas/kelola-peminjaman/pengajuan">Pengajuan Peminjaman</a> </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="/petugas/kelola-peminjaman">Data Peminjaman</a> </li>
                    </ul>
                </div>
        </li>

        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePengembalian" aria-expanded="false" aria-controls="collapsePengembalian">
                <i class="fas fa-fw fa-arrow-left me-2"></i>
                Pengembalian
                <i class="fas fa-chevron-down ms-auto"></i>
            </a>
                <div class="collapse" id="collapsePengembalian">
                    <ul class="nav flex-column sub-menu ps-4">
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="/petugas/kelola-pengembalian/pengajuan">Pengajuan Pengembalian</a> </li>
                        <li class="nav-item">
                            <a class="nav-link text-dark" href="/petugas/kelola-pengembalian">Data Pengembalian </a> </li>
                    </ul>
                </div>
        </li>
    </ul>

    <hr class="sidebar-divider my-0">
    <ul class="nav flex-column mt-2">
        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center" href="/petugas/kelola-laporan">
                <i class="fas fa-fw fa-file-alt me-2"></i>
                Laporan
            </a>
        </li>
    </ul>
</div>

<style>
    /* CSS untuk link sidebar yang aktif */
    .active-sidebar-link {
        background-color: #e0e0e0 !important; /* Gunakan !important untuk memastikan override */
        color: #343a40 !important;
        border-left: 5px solid #007bff !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');

    // Fungsi untuk mengatur link aktif dan membuka parent collapse
    function setActiveLink(linkToActivate) {
        // Hapus kelas 'active-sidebar-link' dari semua link
        sidebarLinks.forEach(link => {
            link.classList.remove('active-sidebar-link');
            // Pastikan ikon panah kembali ke bawah jika collapse ditutup
            const icon = link.querySelector('.fa-chevron-down, .fa-chevron-up');
            if (icon && icon.classList.contains('fa-chevron-up')) {
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        });

        // Tambahkan kelas 'active-sidebar-link' ke link yang diklik/sesuai
        linkToActivate.classList.add('active-sidebar-link');

        // Untuk menangani submenu: jika link yang diaktifkan ada di dalam submenu yang collapsable,
        // pastikan parent collapse-nya terbuka dan parent toggle-nya juga aktif
        let parentCollapse = linkToActivate.closest('.collapse');
        if (parentCollapse) {
            let parentToggle = document.querySelector(`[data-bs-target="#${parentCollapse.id}"]`);
            if (parentToggle) {
                // Pastikan collapse terbuka
                if (!parentCollapse.classList.contains('show')) {
                    new bootstrap.Collapse(parentCollapse, { toggle: true });
                }
                // Pastikan link toggle juga aktif secara visual
                parentToggle.classList.add('active-sidebar-link');
                // Ubah ikon panah parent ke atas
                const parentIcon = parentToggle.querySelector('.fa-chevron-down, .fa-chevron-up');
                if (parentIcon) {
                    parentIcon.classList.remove('fa-chevron-down');
                    parentIcon.classList.add('fa-chevron-up');
                }
            }
        }
    }

    // Tangani klik pada setiap link sidebar
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            // Jika link adalah toggle collapse
            if (this.hasAttribute('data-bs-toggle')) {
                // Hapus aktif dari semua link lain sebelum mengaktifkan yang ini
                sidebarLinks.forEach(l => l.classList.remove('active-sidebar-link'));
                this.classList.add('active-sidebar-link');

                // Biarkan Bootstrap mengurus collapse, dan kita akan menangani ikon melalui event listener Bootstrap
            } else {
                // Untuk link navigasi biasa, atur link aktif
                setActiveLink(this);
            }
        });
    });

    // Bagian ini untuk memastikan link yang aktif tetap ditandai saat halaman dimuat ulang
    // berdasarkan URL saat ini dan menangani ikon panah
    const currentPath = window.location.pathname;
    let foundActiveLink = false; // Flag untuk melacak apakah link aktif sudah ditemukan

    sidebarLinks.forEach(link => {
        // Hanya proses link yang memiliki href yang valid dan bukan hanya '#'
        if (link.href && link.getAttribute('href') !== '#') {
            const linkPath = new URL(link.href).pathname;

            // Prioritaskan kecocokan persis
            if (currentPath === linkPath) {
                setActiveLink(link);
                foundActiveLink = true;
            }
        }
    });

    // Jika tidak ada kecocokan persis, cari kecocokan yang dimulai dengan,
    // yang akan menangani kasus seperti /petugas/kelola-peminjaman/pengajuan
    // yang harus membuat 'Peminjaman' juga aktif
    if (!foundActiveLink) {
        let longestMatchLink = null;
        let longestMatchLength = 0;

        sidebarLinks.forEach(link => {
            if (link.href && link.getAttribute('href') !== '#') {
                const linkPath = new URL(link.href).pathname;
                if (currentPath.startsWith(linkPath)) {
                    // Prioritaskan link yang lebih spesifik
                    if (linkPath.length > longestMatchLength) {
                        longestMatchLength = linkPath.length;
                        longestMatchLink = link;
                    }
                }
            }
        });

        if (longestMatchLink) {
            setActiveLink(longestMatchLink);
        }
    }

    // --- LOGIKA BARU UNTUK MENGUBAH IKON CHEVRON ---
    // Dengarkan event 'shown.bs.collapse' dan 'hidden.bs.collapse'
    document.querySelectorAll('.collapse').forEach(collapseEl => {
        collapseEl.addEventListener('shown.bs.collapse', function() {
            // Cari link yang memicu collapse ini
            const toggleLink = document.querySelector(`[data-bs-target="#${this.id}"]`);
            if (toggleLink) {
                const icon = toggleLink.querySelector('.fa-chevron-down, .fa-chevron-up');
                if (icon) {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                }
            }
        });

        collapseEl.addEventListener('hidden.bs.collapse', function() {
            // Cari link yang memicu collapse ini
            const toggleLink = document.querySelector(`[data-bs-target="#${this.id}"]`);
            if (toggleLink) {
                const icon = toggleLink.querySelector('.fa-chevron-down, .fa-chevron-up');
                if (icon) {
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                }
            }
        });
    });
});
</script>