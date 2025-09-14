<nav class="navbar navbar-expand-lg fixed-top" style="background-color: #336699;">
    <div class="container ps-2 pe-2">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
            <a class="navbar-brand" href="/anggota">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo" style="height: 60px;">
                <a class="navbar-brand text-white fw-bold" href="/anggota"> E-Library SMK Binakarya Mandiri Bekasi</a>

            </a>

            <!-- <ul class="navbar-nav ms-3 mb-2 mb-lg-0">
                <li class="nav-item">

                    <a class="nav-link" href="anggota/" style="color: #fff; font-weight: bold;">
                        <i class=""></i> E-Library SMK Binakarya Mandiri
                    </a>
                </li>
            </ul> -->

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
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
                            <a class="dropdown-item" href="/anggota/history-peminjaman" style="color: #336699; font-weight: bold;">History Peminjaman</a>
                            <a class="dropdown-item" href="/logout" style="color: #336699; font-weight: bold;" onclick="confirmLogout(event)">Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    function confirmLogout(event) {
        event.preventDefault(); // Mencegah tindakan default (mengarah ke /logout langsung)
        const confirmation = confirm("Apakah Anda yakin ingin logout?");

        if (confirmation) {
            window.location.href = '/logout'; // Jika konfirmasi, arahkan ke /logout
        }
    }
</script>