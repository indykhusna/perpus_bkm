<?= $this->include('layout/header') ?>

<nav class="navbar navbar-expand-lg fixed-top" style="background-color: #336699; ">
    <div class="container ps-2 pe-2">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarCollapse" aria-controls="sidebarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
            <a class="navbar-brand" href="<?=
                session()->get('peran') === 'petugas' ? '/petugas' :
                (session()->get('peran') === 'anggota' ? '/anggota' : '#')
            ?>">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo" style="height: 60px;">
            </a>

            <?php if (session()->get('peran') === 'anggota'): ?>
                <ul class="navbar-nav ms-3 mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="/anggota/history-peminjaman" style="color: #fff; font-weight: bold;">
                            <i class="fas fa-history"></i> History Peminjaman
                        </a>
                    </li>
                </ul>
            <?php endif; ?>

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <?php if (session()->get('peran') === 'petugas'): ?>
                    <?php endif; ?>
            </ul>

            <div class="d-flex ms-auto align-items-center">
                <div class="dropdown">
                    <a class="fw-bold dropdown-toggle text-decoration-none" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #fff;">
                        <?php
                            $session = session();
                            echo $session->get('nama') . ' | ' . ucwords($session->get('peran'));
                        ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                        <li>
                            <a class="dropdown-item" href="/logout" style="color: #915a4d; font-weight: bold;" onclick="confirmLogout(event)">Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function confirmLogout(event) {
        event.preventDefault(); // Mencegah tindakan default (mengarah ke /logout langsung)
        const confirmation = confirm("Apakah Anda yakin ingin logout?");

        if (confirmation) {
            window.location.href = '/logout'; // Jika konfirmasi, arahkan ke /logout
        }
    }
</script>