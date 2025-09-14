<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryBacaModel extends Model
{
    protected $table      = 'history_baca';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id', 'buku_id', 'tanggal_baca'
    ];

    protected $useTimestamps = false;
}
