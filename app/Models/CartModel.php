<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table = 'cart';
    protected $primaryKey = 'id_cart';
    protected $allowedFields = ['id_user', 'id_products', 'qty']; 
    
    protected $useTimestamps = true; 

    public function getUserCart($userId)
    {
        return $this->select('
            cart.*, 
            products.name, 
            products.price, 
            products.image, 
            products.description
        ')
        ->join('products', 'products.id_products = cart.id_products')
        ->where('cart.id_user', $userId)
        ->findAll();
    }
}