<?php

namespace App\Models;

use CodeIgniter\Model;

class KunjunganModel extends Model
{
    protected $table            = 'kunjungan';
    protected $primaryKey       = 'id_kunjungan';
    protected $allowedFields    = [
        'nik',
        'tanggal',
        'tekanan_darah',
        'berat_badan',
        'keluhan',
        'diagnosis',
        'solusi_tindakan',
        'resep_obat',
    ];
}
