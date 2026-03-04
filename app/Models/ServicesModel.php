<?php

namespace App\Models;

use CodeIgniter\Model;

class ServicesModel extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id_grooming';
    protected $allowedFields = ['nama', 'harga', 'deskripsi', 'gambar'];
}
