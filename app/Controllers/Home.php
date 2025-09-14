<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;

class Home extends BaseController
{
    public function index()
    {
        $bukuModel = new BukuModel();
        $kategoriModel = new KategoriModel();

        $data['buku'] = $bukuModel->getBukuWithKategori();
        $data['beberapabuku'] = $bukuModel->getBeberapaBukuWithKategori();
        $data['kategori'] = $kategoriModel->findAll();
        $data['selectedKategori'] = 'Semua';

        return view('welcome_message', $data);
    }

    public function tentang()
    {
        $kategoriModel = new KategoriModel();
        
        $data['kategori'] = $kategoriModel->findAll();

        return view('tentang', $data);
    }

    public function filter($kategori)
    {
        $bukuModel = new BukuModel();
        $kategoriModel = new KategoriModel();

        if ($kategori === 'Semua') {
            $buku = $bukuModel->getBukuWithKategori();
        } else {
            $buku = $bukuModel->getBukuByKategori($kategori);
        }

        $data['buku'] = $buku;
        $data['kategori'] = $kategoriModel->findAll();
        $data['selectedKategori'] = $kategori;

        return view('welcome_message', $data);
    }

    public function cari()
    {
        $keyword = $this->request->getGet('q'); 

        $bukuModel = new BukuModel();
        $kategoriModel = new KategoriModel();

        if ($keyword) {
            $buku = $bukuModel->searchBukuWithKategori($keyword);
        } else {
            $buku = $bukuModel->getBukuWithKategori();
        }

        $data['buku'] = $buku;
        $data['kategori'] = $kategoriModel->findAll();
        $data['selectedKategori'] = 'Semua';
        $data['keyword'] = $keyword;

        return view('hasil_pencarian_buku', $data);
    }
}
