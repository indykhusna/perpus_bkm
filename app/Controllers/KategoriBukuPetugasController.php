<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class KategoriBukuPetugasController extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data['title'] = 'Data Kategori Buku';
        $data['kategori'] = $this->kategoriModel->findAll();

        return view('petugas/data-kategori', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Kategori Buku';
        return view('petugas/create-kategori', $data);
    }

    public function store()
    {
        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ];

        if ($this->kategoriModel->insert($data)) {
            return redirect()->to('/petugas/kelola-kategori')->with('success', 'Kategori berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->kategoriModel->errors());
        }
    }

    public function edit($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->to('/petugas/kelola-kategori')->with('error', 'Data kategori tidak ditemukan.');
        }

        $data['title'] = 'Edit Kategori Buku';
        $data['kategori'] = $kategori;

        return view('petugas/edit-kategori', $data);
    }

    public function update($id)
    {
        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ];

        if ($this->kategoriModel->update($id, $data)) {
            return redirect()->to('/petugas/kelola-kategori')->with('success', 'Kategori berhasil diperbarui!');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->kategoriModel->errors());
        }
    }

    public function delete($id)
    {
        $this->kategoriModel->delete($id);
        return redirect()->to('/petugas/kelola-kategori')->with('success', 'Kategori berhasil dihapus!');
    }

    public function cetakPdf()
    {
        $data['kategori'] = $this->kategoriModel->findAll();
        $data['title'] = 'Laporan Data Kategori Buku';

        $html = view('petugas/data_kategori_pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("data_kategori_buku.pdf", ["Attachment" => 1]);
    }
}
