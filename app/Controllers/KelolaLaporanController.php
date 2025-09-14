<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\UserModel;
use App\Models\PeminjamanModel;
use App\Models\PengembalianModel;
use App\Models\KategoriModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class KelolaLaporanController extends BaseController
{
    protected $bukuModel;
    protected $userModel;
    protected $peminjamanModel;
    protected $pengembalianModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
        $this->userModel = new UserModel();
        $this->peminjamanModel = new PeminjamanModel();
        $this->pengembalianModel = new PengembalianModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');

        if ($bulan && $tahun) {
            $rekapBuku = $this->bukuModel->getRekapBukuPerKategoriByMonthYear($bulan, $tahun);
            $anggota = [
                'aktif' => $this->userModel->countAllAnggotaByMonthYear($bulan, $tahun),
                'nonaktif' => $this->userModel->countAllNonaktifAnggotaByMonthYear($bulan, $tahun),
                'total' => $this->userModel->countAllAnggotaByMonthYear($bulan, $tahun) + $this->userModel->countAllNonaktifAnggotaByMonthYear($bulan, $tahun)
            ];

            $peminjamanData = $this->peminjamanModel->getGrafikPeriode('month');
            $filteredPeminjaman = array_filter($peminjamanData, function ($item) use ($bulan, $tahun) {
                return strpos($item['periode'], $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT)) !== false;
            });
        } else {
            $rekapBuku = $this->bukuModel->getRekapBukuPerKategori();
            $anggota = [
                'aktif' => $this->userModel->countAllAnggota(),
                'nonaktif' => $this->userModel->countAllNonaktifAnggota(),
                'total' => $this->userModel->countAllAnggota() + $this->userModel->countAllNonaktifAnggota()
            ];
            $filteredPeminjaman = $this->peminjamanModel->getGrafikPeriode('month');
        }

        $categoryCounts = [];
        foreach ($rekapBuku as $item) {
            $categoryCounts[$item['kategori']] = [
                'judul' => $item['jumlah_judul'],
                'stok' => $item['total_stok']
            ];
        }

        // Ambil nama petugas dari sesi untuk ditampilkan di view
        $session = session();
        $namaPetugasLogin = $session->get('nama');

        $data = [
            'title' => 'Laporan Perpustakaan',
            'categoryCounts' => $categoryCounts,
            'anggota' => $anggota,
            'peminjaman' => $filteredPeminjaman,
            'selected_bulan' => $bulan,
            'selected_tahun' => $tahun,
            'nama_petugas_login' => $namaPetugasLogin, // Tambahkan ini
        ];

        return view('petugas/kelola_laporan', $data);
    }

    public function generatePdf($tanggal = null, $tahun = null)
    {
        // Ambil filter dari query string juga jika ada
        $bulan = $this->request->getGet('bulan') ?? $tanggal;
        $tahun = $this->request->getGet('tahun') ?? $tahun;

        // Ambil data buku dengan filter
        if ($bulan && $tahun) {
            $bukuData = $this->bukuModel->getRekapBukuPerKategoriByMonthYear($bulan, $tahun);
            $anggotaData = [
                'aktif' => $this->userModel->countAllAnggotaByMonthYear($bulan, $tahun),
                'nonaktif' => $this->userModel->countAllNonaktifAnggotaByMonthYear($bulan, $tahun),
                'total' => $this->userModel->countAllAnggotaByMonthYear($bulan, $tahun) + $this->userModel->countAllNonaktifAnggotaByMonthYear($bulan, $tahun),
            ];
        } else {
            $bukuData = $this->bukuModel->getRekapBukuPerKategori();
            $anggotaData = [
                'aktif' => $this->userModel->countAllAnggota(),
                'nonaktif' => $this->userModel->countAllNonaktifAnggota(),
                'total' => $this->userModel->countAllAnggota() + $this->userModel->countAllNonaktifAnggota(),
            ];
        }

        // Ambil data peminjaman & filter
        $peminjamanData = $this->peminjamanModel->getGrafikPeriode('month');
        $filteredPeminjaman = $peminjamanData;
        if ($bulan && $tahun) {
            $filteredPeminjaman = array_filter($peminjamanData, function ($item) use ($bulan, $tahun) {
                return strpos($item['periode'], $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT)) !== false;
            });
        }

        // Ambil nama petugas dari sesi untuk PDF
        $session = session();
        $namaPetugasLogin = $session->get('nama');

        // Generate HTML
        $html = $this->generateHtmlContent($bukuData, $anggotaData, $filteredPeminjaman, $bulan, $tahun, $namaPetugasLogin);

        // Setup Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output ke browser
        $filename = 'laporan perpustakaan ' . ($bulan ? date('F', mktime(0, 0, 0, $bulan, 10)) : '') . '' . ($tahun ?: '') . '.pdf';
        $dompdf->stream($filename, ['Attachment' => true]);
    }

    private function generateHtmlContent($bukuData, $anggotaData, $peminjamanData, $bulan, $tahun, $namaPetugasLogin)
    {
        // Proses data buku ke format array kategori => [judul, total stok]
        $categoryCounts = [];
        foreach ($bukuData as $item) {
            $categoryCounts[$item['kategori']] = [
                'judul' => $item['jumlah_judul'],
                'total' => $item['total_stok']
            ];
        }

        // CSS ringan untuk styling PDF
        $html = '<style>
            body { font-family: Arial, sans-serif; font-size: 12px; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
            th, td { border: 1px solid #000; padding: 8px; text-align: center; }
            th { background-color: #f2f2f2; }
            h2 { text-align: left; }
            h1 { text-align: center; }
            p.info { text-align: center; font-weight: bold; }
            .info-cetak {
                float: right;
                width: 350px;
                margin-top: 5px;
                text-align: right;
            }
            .info-cetak .tanggal-cetak {
                margin-bottom: 0;
            }
            .info-cetak .menyetujui p {
                margin: 0;
                padding: 0;
            }
            .info-cetak .menyetujui .nama-petugas {
                margin-top: 15px;
                font-weight: bold;
                border-bottom: 1px solid #000;
                display: inline-block;
                padding-bottom: 2px;
            }
        </style>';

        $html .= '<h1>LAPORAN PERPUSTAKAAN</h1>';
        $html .= '<p class="info">Periode: ' . ($bulan ? date('F', mktime(0, 0, 0, $bulan, 10)) : 'Semua Bulan') . ' ' . ($tahun ?: 'Semua Tahun') . '</p>';

        // Tabel Buku
        $html .= '<h2>Data Buku</h2>';
        $html .= '<table>';
        $html .= '<tr><th>Kategori Buku</th><th>Jumlah Judul</th></tr>';
        foreach ($categoryCounts as $category => $count) {
            $html .= "<tr><td>$category</td><td>{$count['judul']}</td></tr>";
        }
        $html .= '<tr><td><b>TOTAL BUKU</b></td><td><b>' . array_sum(array_column($categoryCounts, 'judul')) . '</b></td></tr>';
        $html .= '</table>';

        // Tabel Anggota
        $html .= '<h2>Data Anggota</h2>';
        $html .= '<table>';
        $html .= '<tr><th>Jenis Anggota</th><th>Total Anggota</th></tr>';
        $html .= '<tr><td>Anggota Aktif</td><td>' . $anggotaData['aktif'] . '</td></tr>';
        $html .= '<tr><td>Anggota Nonaktif</td><td>' . $anggotaData['nonaktif'] . '</td></tr>';
        $html .= '<tr><td><b>TOTAL ANGGOTA</b></td><td><b>' . $anggotaData['total'] . '</b></td></tr>';
        $html .= '</table>';

        // Tabel Peminjaman
        $html .= '<h2>Data Peminjaman</h2>';
        $html .= '<table>';
        $html .= '<tr><th>Bulan-Tahun</th><th>Jumlah Peminjam</th><th>Jumlah Buku Dipinjam</th><th>TOTAL PEMINJAMAN</th></tr>';

        $peminjamanTotal = [0, 0, 0];
        foreach ($peminjamanData as $peminjaman) {
            $dateParts = explode('-', $peminjaman['periode']); // ['tahun','bulan']
            $monthName = date('F', mktime(0, 0, 0, $dateParts[1], 10));
            $jumlahPeminjaman = $peminjaman['total'];
            $jumlahPeminjam = $jumlahPeminjaman; // asumsikan sama
            $jumlahBukuDipinjam = $jumlahPeminjaman; // asumsikan sama

            $html .= '<tr>';
            $html .= '<td>' . $monthName . ' ' . $dateParts[0] . '</td>';
            $html .= '<td>' . $jumlahPeminjam . '</td>';
            $html .= '<td>' . $jumlahBukuDipinjam . '</td>';
            $html .= '<td>' . $jumlahPeminjaman . '</td>';
            $html .= '</tr>';

            $peminjamanTotal[0] += $jumlahPeminjam;
            $peminjamanTotal[1] += $jumlahBukuDipinjam;
            $peminjamanTotal[2] += $jumlahPeminjaman;
        }
        $html .= '<tr><td><b>Total</b></td><td><b>' . $peminjamanTotal[0] . '</b></td><td><b>' . $peminjamanTotal[1] . '</b></td><td><b>' . $peminjamanTotal[2] . '</b></td></tr>';
        $html .= '</table>';

        // Bagian tanda tangan petugas
        $html .= '<div class="info-cetak">';
        $html .= '<div class="tanggal-cetak">';
        $html .= '<p>Tanggal : ' . date('d F Y') . '</p>';
        $html .= '</div>';
        $html .= '<div class="menyetujui">';
        $html .= '<p>Menyetujui,</p>';
        $html .= '<p class="nama-petugas">' . esc($namaPetugasLogin ?? '_______________________') . '</p>';
        $html .= '</div>';
        $html .= '</div>';


        // $html .= '<p style="text-align: right;">Dicetak pada: ' . date('d-m-Y H:i:s') . '</p>';

        return $html;
    }
}