<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'nama',
        'email',
        'password',
        'peran',
        'nis',
        'status',
        'no_hp' 
    ];

    // Mengelola timestamp
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validasi
    protected $validationRules = [
        'nama' => 'required|min_length[3]|max_length[25]',
        'email' => 'required|valid_email|max_length[30]|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]|max_length[100]',
        'peran' => 'required|in_list[petugas,anggota]',
        'nis' => 'permit_empty|exact_length[10]|is_unique[users.nis,id,{id}]',
        'status' => 'required|in_list[aktif,nonaktif]',
        'no_hp' => 'permit_empty|regex_match[/^[0-9]{10,15}$/]' // Validasi nomor HP opsional
    ];

    protected $validationMessages = [
        'nama' => [
            'required' => 'Nama lengkap wajib diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
            'max_length' => 'Nama maksimal 25 karakter.'
        ],
        'email' => [
            'required' => 'Email wajib diisi.',
            'valid_email' => 'Email tidak valid.',
            'max_length' => 'Email maksimal 30 karakter.',
            'is_unique' => 'Email sudah terdaftar.'
        ],
        'password' => [
            'required' => 'Kata sandi wajib diisi.',
            'min_length' => 'Kata sandi minimal 6 karakter.',
            'max_length' => 'Kata sandi maksimal 100 karakter.'
        ],
        'peran' => [
            'required' => 'Role wajib dipilih.',
            'in_list' => 'Role harus petugas atau anggota.'
        ],
        'nis' => [
            'exact_length' => 'NIS harus tepat 10 karakter.',
            'is_unique' => 'NIS sudah terdaftar.'
        ],
        'status' => [
            'required' => 'Status wajib dipilih.',
            'in_list' => 'Status harus aktif atau nonaktif.'
        ],
        'no_hp' => [
            'regex_match' => 'Nomor HP harus terdiri dari 10-15 digit angka.'
        ]
    ];

    // Hash kata sandi sebelum menyimpan
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    public function countAllAnggota()
    {
        return $this->where('peran', 'anggota')
                    ->where('status', 'aktif')
                    ->countAllResults();
    }

    public function countAllNonaktifAnggota()
    {
        return $this->where(['peran' => 'anggota', 'status' => 'nonaktif'])->countAllResults();
    }

    public function countAllAnggotaByMonthYear($bulan, $tahun)
    {
        return $this->where('peran', 'anggota')
                    ->where('status', 'aktif')
                    ->where('MONTH(created_at)', $bulan)
                    ->where('YEAR(created_at)', $tahun)
                    ->countAllResults();
    }

    public function countAllNonaktifAnggotaByMonthYear($bulan, $tahun)
    {
        return $this->where('peran', 'anggota')
                    ->where('status', 'nonaktif')
                    ->where('MONTH(created_at)', $bulan)
                    ->where('YEAR(created_at)', $tahun)
                    ->countAllResults();
    }
    
    public function getAnggotaBelumDiverifikasi($limit = 5)
    {
        return $this->where(['peran' => 'anggota', 'status' => 'nonaktif'])
                    ->select('id, nama, email') // Pilih kolom yang diperlukan
                    ->limit($limit)
                    ->findAll();
    }

}
