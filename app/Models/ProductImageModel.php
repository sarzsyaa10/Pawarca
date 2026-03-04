<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductImageModel extends Model
{
    protected $table = 'product_image';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_products', 'filename'];
}
