<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id_booking';
    protected $allowedFields = [
        'id_booking', 'id_user', 'id_pembayaran', 
        'nama_pemilik', 'tanggal_booking', 'jam_kedatangan',
        'ras_kucing', 'umur_kucing', 'jumlah_hewan', 'jenis_layanan',
        'pesan_opsional', 'total_harga', 'metode_pembayaran',
        'status_pembayaran', 'bukti_transfer'
    ];

    public function generateID()
    {
        return 'BOOK-' . date('md') . '-' . rand(100, 999);
    }
}