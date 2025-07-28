<?php

namespace App\Models;

use CodeIgniter\Model;

class PasienModel extends Model
{
    protected $table            = 'pasien';
    protected $primaryKey       = 'nik';
    protected $allowedFields    = [
        'nik',
        'nama',
        'gender',
        'tgl_lahir',
        'foto',
        'alamat',
    ];
}
