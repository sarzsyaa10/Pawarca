<?php

namespace App\Models;

use CodeIgniter\Model;

class ClinicModel extends Model
{
    protected $table = 'clinic';
    protected $primaryKey = 'id_clinic';
    protected $allowedFields = ['nama', 'harga', 'deskripsi', 'gambar'];
}
