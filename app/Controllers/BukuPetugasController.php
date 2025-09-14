<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class BukuPetugasController extends BaseController
{
    public function index()
    {
        $model = new BukuModel();
        $modelKategori = new KategoriModel();
        $data['title'] = 'Data Buku';
        $data['buku'] = $model->getBukuWithKategori(); 
        $data['kategori'] = $modelKategori->findAll();
        // return var_dump($data['buku']);
        $keyword = $this->request->getVar('keyword'); // Ambil keyword dari URL (GET request)
        if ($keyword) {
            // Jika ada keyword, lakukan pencarian berdasarkan 'judul' atau 'penulis'
            $data['buku'] = $model->like('judul', $keyword)
                                  ->orLike('penulis', $keyword)
                                  ->getBukuWithKategori();
        } else {
            // Jika tidak ada keyword, tampilkan semua buku
            $data['buku'] = $model->getBukuWithKategori();
        }
        // Kirim keyword ke view agar nilai input search tetap terisi
        $data['keyword'] = $keyword;

        return view('petugas/data-buku', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Buku';
        $kategoriModel = new KategoriModel();
        $data['kategori'] = $kategoriModel->findAll(); // Ambil semua kategori
        return view('petugas/create-buku', $data);
    }

    public function store()
    {
        $model = new BukuModel();

        $filePdf = $this->request->getFile('file_pdf');
        $cover = $this->request->getFile('cover');

        $pdfName = $filePdf->isValid() ? $filePdf->getRandomName() : null;
        $coverName = $cover->isValid() ? $cover->getRandomName() : null;

        if ($pdfName) {
            $filePdf->move('uploads/pdf', $pdfName);
        }

        if ($coverName) {
            $cover->move('uploads/cover', $coverName);
        }

        $data = [
            'judul'        => $this->request->getPost('judul'),
            'penulis'      => $this->request->getPost('penulis'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'kategori_id'  => $this->request->getPost('kategori_id'), // UPDATE
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'stok'         => $this->request->getPost('stok'),
            'file_pdf'     => $pdfName,
            'cover'        => $coverName,
        ];

        if ($model->insert($data)) {
            return redirect()->to('/petugas/kelola-buku')->with('success', 'Buku berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
    }

    public function edit($id)
    {
        $model = new BukuModel();
        $data['buku'] = $model->find($id);

        if (!$data['buku']) {
            return redirect()->to('/petugas/kelola-buku')->with('error', 'Data buku tidak ditemukan.');
        }

        $kategoriModel = new KategoriModel();
        $data['kategori'] = $kategoriModel->findAll(); // Untuk dropdown kategori

        $data['title'] = 'Edit Buku';
        return view('petugas/edit-buku', $data);
    }

    public function update($id)
    {
        $model = new BukuModel();
        $buku = $model->find($id);

        $filePdf = $this->request->getFile('file_pdf');
        $cover = $this->request->getFile('cover');

        $pdfName = $buku['file_pdf'];
        $coverName = $buku['cover'];

        if ($filePdf->isValid()) {
            $pdfName = $filePdf->getRandomName();
            $filePdf->move('uploads/pdf', $pdfName);
        }

        if ($cover->isValid()) {
            $coverName = $cover->getRandomName();
            $cover->move('uploads/cover', $coverName);
        }

        $data = [
            'judul'        => $this->request->getPost('judul'),
            'penulis'      => $this->request->getPost('penulis'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'kategori_id'  => $this->request->getPost('kategori_id'), // UPDATE
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'stok'         => $this->request->getPost('stok'),
            'file_pdf'     => $pdfName,
            'cover'        => $coverName,
        ];

        if ($model->update($id, $data)) {
            return redirect()->to('/petugas/kelola-buku')->with('success', 'Buku berhasil diperbarui!');
        } else {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
    }

    public function delete($id)
    {
        $model = new BukuModel();
        $model->delete($id);

        return redirect()->to('/petugas/kelola-buku')->with('success', 'Buku berhasil dihapus!');
    }

    public function cetakPdf()
    {
        $model = new BukuModel();
        $data['buku'] = $model->getBukuWithKategori(); 

        $session = session();
        $data['nama_petugas_login'] = $session->get('nama');

        $html = view('petugas/data_buku_pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("data buku.pdf", ["Attachment" => 1]);
    }

    public function viewPdf($filename)
    {
        $path = WRITEPATH . '../public/uploads/pdf/' . $filename;

        if (!file_exists($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setBody(file_get_contents($path));
    }
}
