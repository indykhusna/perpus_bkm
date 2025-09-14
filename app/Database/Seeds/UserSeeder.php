<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'       => 'Agus Santoso',
                'email'      => 'petugas@example.com',
                'password'   => password_hash('petugas123', PASSWORD_DEFAULT),
                'role'       => 'petugas',
                'nis'        => null,
                'status'     => 'aktif',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Rina Wulandari',
                'email'      => 'anggota@example.com',
                'password'   => password_hash('anggota123', PASSWORD_DEFAULT),
                'role'       => 'anggota',
                'nis'        => '12345678',
                'status'     => 'aktif',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert data ke tabel users
        $this->db->table('users')->insertBatch($data);
    }
}
