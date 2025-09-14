<!-- <footer class="text-center mt-4 py-3">
    <p class="text-white"><b> Hak Cipta © 2025 - Perpustakaan SMK </b></p>
</footer> -->

<?php if (session()->get('peran') === 'petugas'): ?>

<?php elseif (session()->get('peran') === 'anggota'): ?>

<br>
   <footer style="background-color:#336699;" class="text-white mt-5 pt-5 pb-3">
  <div class="container">
            <div class="row">
                <!-- Kolom 1 -->
                <div class="col-md-3 mb-4">
                    <h5 style="text-align: left;"><i class="bi bi-book"></i><strong> E- Library</strong></h5>
                    <p style="font-size: 14px; text-align:justify" > 
                        E-Library SMK BKM adalah platform digital yang memudahkan siswa dan guru dalam mencari, membaca, dan meminjam buku secara online. Aplikasi ini mendukung proses belajar mengajar secara efisien dengan akses cepat terhadap berbagai koleksi buku.</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="text-white"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-twitter"></i></a>
                    </div>
                </div>

                <!-- Kolom Menu (dipindah ke tengah dengan offset) -->
                <div class="col-md-3 offset-md-3 mb-4" style="text-align: left;">
                    <h6><strong>Menu</strong></h6>
                    <ul class="list-unstyled">
                        <li><a href="/anggota" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="/anggota/history-peminjaman" class="text-white text-decoration-none">History Peminjaman</a></li>
                    </ul>
                </div>

                <!-- Kolom 4 -->
                <div class="col-md-3 mb-4" style="text-align: left;">
                    <h5><strong>KONTAK</strong></h5>
                    <p style="color: white; font-size:14px;"><i class="bi bi-envelope"></i> smk_bkm@ymail.com</a></p>
                    <p style="font-size:14px;"><i class="bi bi-telephone"></i> (021) 8242-7708</a></p>
                    <p style="font-size: 14px; text-align:justify"><i class="bi bi-geo-alt"></i> Jl. Raya Jatimulya (samping SPBU) No.25 Pondok Hijau Permai, Pengasinan, Rawalumbu, Kota Bekasi Kode Pos 17115
                    </p>
                </div>
            </div>
            <hr class="text-white" >
            <div class="text-center" style="font-size:14px;">
                <p class="mb-0"><b>&copy; <span id="currentYear"></span> SMK Binakarya Mandiri Bekasi. All Rights Reserved.</b></p>
            </div>
        </div>
</footer>

<?php endif; ?>

<script>document.getElementById('currentYear').textContent = new Date().getFullYear(); </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
</body>
</html>
