<?php

namespace App\Models;

use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table = 'pengalaman';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'biodata_id', 'posisi', 'tempat', 'tahun_mulai', 'tahun_selesai', 'keterangan'
    ];
}