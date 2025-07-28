<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $table            = 'pengguna';
    protected $primaryKey       = 'username';
    protected $allowedFields    = [
        'username',
        'password',
        'nama',
        'foto',
        'level',
        'status',
    ];
}
