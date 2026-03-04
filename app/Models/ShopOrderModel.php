<?php namespace App\Models;

use CodeIgniter\Model;

class ShopOrderModel extends Model
{
    protected $table = 'shop_orders';
    protected $primaryKey = 'id_order';
    protected $allowedFields = [
        'id_order', 'id_user', 'id_pembayaran', 'nama_pemilik', 'tanggal_order',
        'total_harga', 'metode_pembayaran', 'status_pembayaran', 'bukti_transfer', 'pesan_opsional'
    ];

    public function generateID()
    {
        return 'SHOP-' . date('ymd') . '-' . rand(100, 999);
    }
}