<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table      = 'buku';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'judul', 'penulis', 'penerbit', 'tahun_terbit',
        'kategori', 'deskripsi', 'stok', 'file_pdf', 'kategori_id',
        'cover', 'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;

    public function getBukuWithKategori()
    {
        return $this->select('buku.*, kategori_buku.nama_kategori AS kategori')
                    ->join('kategori_buku', 'kategori_buku.id = buku.kategori_id')
                    ->findAll();
    }

    public function getBukuByKategori($kategori)
    {
        return $this->select('buku.*, kategori_buku.nama_kategori AS kategori')
                    ->join('kategori_buku', 'kategori_buku.id = buku.kategori_id')
                    ->where('kategori_buku.nama_kategori', $kategori)
                    ->findAll();
    }

    public function getBeberapaBukuWithKategori()
    {
        return $this->db->table('buku')
            ->join('kategori_buku', 'kategori_buku.id = buku.kategori_id')
            ->limit(6)
            ->get()
            ->getResultArray();
    }

    public function searchBukuWithKategori($keyword)
    {
        return $this->db->table('buku')
            ->select('buku.*, kategori_buku.nama_kategori as kategori')
            ->join('kategori_buku', 'kategori_buku.id = buku.kategori_id')
            ->like('buku.judul', $keyword)
            ->orLike('buku.penulis', $keyword)
            ->orLike('kategori_buku.nama_kategori', $keyword)
            ->get()
            ->getResultArray();
    }

    public function getRekapBukuPerKategori()
    {
        return $this->db->table('kategori_buku')
            ->select('kategori_buku.nama_kategori AS kategori, COUNT(buku.id) AS jumlah_judul, SUM(IFNULL(buku.stok, 0)) AS total_stok')
            ->join('buku', 'buku.kategori_id = kategori_buku.id', 'left')
            ->groupBy('kategori_buku.nama_kategori')
            ->get()
            ->getResultArray();
    }

    public function getRekapBukuPerKategoriByMonthYear($bulan, $tahun)
    {
        return $this->db->table('kategori_buku')
            ->select('kategori_buku.nama_kategori AS kategori, COUNT(buku.id) AS jumlah_judul, SUM(IFNULL(buku.stok, 0)) AS total_stok')
            ->join('buku', 'buku.kategori_id = kategori_buku.id AND MONTH(buku.created_at) = '.$this->db->escape($bulan).' AND YEAR(buku.created_at) = '.$this->db->escape($tahun), 'left')
            ->groupBy('kategori_buku.nama_kategori')
            ->get()
            ->getResultArray();
    }

}
