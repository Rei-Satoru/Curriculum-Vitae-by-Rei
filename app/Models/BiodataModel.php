<?php

namespace App\Models;

use CodeIgniter\Model;

class BiodataModel extends Model
{
    protected $table = 'biodata';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    
    // Walaupun tidak ada CRUD, ini adalah praktik yang baik
    protected $allowedFields = [
        'nama', 'gelar', 'tempat_tanggal_lahir', 'alamat', 'email', 'telepon', 
        'deskripsi', 'pengalaman', 'foto'
    ];
}