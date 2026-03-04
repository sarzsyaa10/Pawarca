<?php namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id_products';
    protected $allowedFields = ['name','slug','price','description','image','category','stock'];
    protected $returnType = 'array';


}
