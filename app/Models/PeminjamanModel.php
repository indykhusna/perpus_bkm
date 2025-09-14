<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table      = 'peminjaman';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali',
        'status', 'denda', 'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime'; // Penting jika tanggal_pinjam dan tanggal_kembali adalah datetime

    /**
     * Mengambil data grafik peminjaman berdasarkan periode (hari, bulan, atau tahun).
     * @param string $periode 'day', 'month', atau 'year'
     * @return array Hasil query dalam bentuk array.
     */
    public function getGrafikPeriode($periode = 'month')
    {
        $selectClause = '';
        if ($periode == 'day') {
            $selectClause = "DATE_FORMAT(tanggal_pinjam, '%Y-%m-%d') as periode";
        } elseif ($periode == 'month') {
            $selectClause = "DATE_FORMAT(tanggal_pinjam, '%Y-%m') as periode";
        } elseif ($periode == 'year') {
            $selectClause = "YEAR(tanggal_pinjam) as periode";
        } else {
            // Default ke bulan jika periode tidak valid atau kosong
            $selectClause = "DATE_FORMAT(tanggal_pinjam, '%Y-%m') as periode";
        }

        return $this->select($selectClause . ', COUNT(*) as total')
                    ->groupBy('periode')
                    ->orderBy('periode', 'ASC')
                    ->findAll(); // Menggunakan findAll() untuk mendapatkan semua hasil
    }

    /**
     * Mengambil daftar buku terpopuler berdasarkan jumlah peminjaman.
     * @param int $limit Batasan jumlah buku yang diambil.
     * @return array Hasil query dalam bentuk array.
     */
    public function getBukuTerpopuler($limit = 5)
    {
        return $this->select('buku.judul, COUNT(peminjaman.buku_id) as total') // Menggunakan buku_id dari tabel peminjaman
                    ->join('buku', 'buku.id = peminjaman.buku_id') // Join dengan tabel buku
                    ->groupBy('peminjaman.buku_id') // Group by buku_id
                    ->orderBy('total', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Menghitung jumlah peminjaman berdasarkan kondisi tertentu.
     * @param array $where Kondisi WHERE untuk filter.
     * @return int Jumlah hasil.
     */
    public function countBy(array $where = [])
    {
        // CodeIgniter 4 Model method 'where' langsung bisa digunakan
        if (!empty($where)) {
            $this->where($where);
        }
        return $this->countAllResults();
    }

    public function getAllWithPengembalian()
    {
        // Menggunakan Query Builder CI4
        return $this->select('peminjaman.*, pengembalian.tanggal_kembali as tgl_kembali_aktual, pengembalian.denda')
                    ->join('pengembalian', 'pengembalian.peminjaman_id = peminjaman.id', 'left') // Sesuaikan kolom join jika nama berbeda
                    ->findAll();
    }

    public function getByMonthYearWithPengembalian($bulan, $tahun)
    {
        // Menggunakan Query Builder CI4
        return $this->select('peminjaman.*, pengembalian.tanggal_kembali as tgl_kembali_aktual, pengembalian.denda')
                    ->join('pengembalian', 'pengembalian.peminjaman_id = peminjaman.id', 'left') // Sesuaikan kolom join jika nama berbeda
                    ->where('MONTH(peminjaman.tanggal_pinjam)', $bulan)
                    ->where('YEAR(peminjaman.tanggal_pinjam)', $tahun)
                    ->findAll();
    }

     public function getRequestPinjamBuku($limit = 5)
    {
        return $this->select('peminjaman.id, buku.judul as judul_buku, users.nama as nama_anggota')
                    ->join('buku', 'buku.id = peminjaman.buku_id')
                    ->join('users', 'users.id = peminjaman.user_id')
                    ->where('peminjaman.status', 'diajukan')
                    ->orderBy('peminjaman.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}