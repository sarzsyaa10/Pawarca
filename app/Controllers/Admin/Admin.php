<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\BookingModel;
use App\Models\ShopOrderModel;

class Admin extends BaseController
{
    protected $bookingModel;
    protected $shopOrderModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->shopOrderModel = new ShopOrderModel();
    }

    public function index()
    {
        
        $bookings = $this->bookingModel->orderBy('created_at', 'DESC')->findAll();
        $orders = $this->shopOrderModel->orderBy('created_at', 'DESC')->findAll();
        $data = [
            'title' => 'Dashboard Admin',
            'bookings' => $bookings,
            'orders' => $orders
        ];

        return view('admin/dashboard', $data);
    }

    public function detail($id)
    {
        $transaksi = null;
        $type = '';

        if (strpos($id, 'SHOP') === 0) {
            $transaksi = $this->shopOrderModel->find($id);
            $type = 'shop';
        } else {
            $transaksi = $this->bookingModel->find($id);
            $type = 'booking';
        }

        if (!$transaksi) {
            return redirect()->to('/admin')->with('error', 'Data tidak ditemukan');
        }

        return view('admin/detail', [
            'title' => 'Validasi Pembayaran',
            'data' => $transaksi,
            'type' => $type
        ]);
    }

    public function updateStatus()
    {
        $id = $this->request->getPost('id_transaksi');
        $status = $this->request->getPost('status_pembayaran');
        
        $updateData = ['status_pembayaran' => $status];
        
        if($status == 'Lunas') {
            $existing = (strpos($id, 'SHOP') === 0) 
                ? $this->shopOrderModel->find($id) 
                : $this->bookingModel->find($id);
            if(empty($existing['id_pembayaran'])) {
                $updateData['id_pembayaran'] = 'PAY-' . date('ymd') . '-' . rand(1000, 9999);
            }
        }

        if (strpos($id, 'SHOP') === 0) {
            $this->shopOrderModel->update($id, $updateData);
        } else {
            $this->bookingModel->update($id, $updateData);
        }

        return redirect()->to('/admin/detail/' . $id)->with('success', 'Status berhasil diperbarui!');
    }
}
