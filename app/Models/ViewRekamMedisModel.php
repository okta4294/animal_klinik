<?php

namespace App\Models;

use CodeIgniter\Model;

class ViewRekamMedisModel extends Model
{
    protected $table            = 'view_rekammedis';
    protected $primaryKey       = 'id_kunjungan';
    protected $allowedFields    = [
        'nik',
        'nama',
        'gender',
        'tgl_lahir',
        'foto',
        'tanggal',
        'tekanan_darah',
        'berat_badan',
        'keluhan',
        'diagnosis',
        'solusi_tindakan',
        'resep_obat',
    ];
}
