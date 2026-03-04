<?php namespace App\Models;

use CodeIgniter\Model;

class ShopOrderItemModel extends Model
{
    protected $table = 'shop_order_items';
    protected $primaryKey = 'id_item';
    protected $allowedFields = ['id_order', 'id_products', 'nama_produk', 'harga_satuan', 'qty', 'subtotal'];
}