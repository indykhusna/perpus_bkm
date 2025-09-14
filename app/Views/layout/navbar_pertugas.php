<nav class="navbar navbar-expand-lg fixed-top" style="background-color: white;">
    <div class="container ps-2 pe-2">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarCollapse" aria-controls="sidebarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
            <!-- <a class="navbar-brand" href="/petugas">
                <img src="<?= base_url('assets/img/book.png') ?>" alt="Logo" style="height: 60px;">
            </a> -->
            <!-- <h5 class="navbar-brand mb-0" style="color: black;">
                E-Library SMK Binakarya Mandiri Bekasi
            </h5> -->

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                </ul>

            <div class="d-flex ms-auto align-items-center" >
                <div class="dropdown">
                    <a class="fw-bold dropdown-toggle text-decoration-none" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: black;">
                        <!-- <i class="bi bi-person-circle fs-4"></i> -->
                        <img src="<?= base_url('assets/img/user.png') ?>" alt="User Icon" class="rounded-circle" style="width: 25px ; height: 25px; margin-right: 5px;">
                        <?php
                            $session = session();
                            echo $session->get('nama') . ' | ' . ucwords($session->get('peran'));
                        ?>

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                        <li>
                            <a class="dropdown-item" href="auth/login_admin" style="color: #336699; font-weight: bold;" onclick="confirmLogout(event)">Logout</a>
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
            window.location.href = '/logout_admin'; // Jika konfirmasi, arahkan ke /logout
        }
    }
</script>