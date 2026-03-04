<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ClinicModel;
use App\Models\ServicesModel;
use App\Models\ShopOrderModel;
use App\Models\ShopOrderItemModel;

class Booking extends BaseController
{
    protected $bookingModel;
    protected $clinicModel;
    protected $servicesModel;
    protected $shopOrderModel;
    protected $shopOrderItemModel;

    public function __construct()
    {
        $this->bookingModel       = new BookingModel();
        $this->clinicModel        = new ClinicModel();
        $this->servicesModel      = new ServicesModel();
        $this->shopOrderModel     = new ShopOrderModel();
        $this->shopOrderItemModel = new ShopOrderItemModel();
        
        helper('auth');
    }

    public function index($jenis = null, $id = null)
    {
        if (! logged_in()) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $data = [
            'layanan_display' => '', 
            'jenis_layanan'   => '', 
            'harga_satuan'    => 0,  
            'validation'      => \Config\Services::validation()
        ];

        if ($jenis == 'clinic' && $id != null) {
            $item = $this->clinicModel->find($id);
            if ($item) {
                $data['layanan_display'] = "Pet Clinic - " . $item['nama']; 
                $data['jenis_layanan']   = "Pet Clinic"; 
                $data['harga_satuan']    = $item['harga'];
            }
        } 
        elseif ($jenis == 'grooming' && $id != null) {
            $item = $this->servicesModel->find($id);
            if ($item) {
                $data['layanan_display'] = "Pet Grooming - " . $item['nama'];
                $data['jenis_layanan']   = "Pet Grooming"; 
                $data['harga_satuan']    = $item['harga'];
            }
        }

        return view('booking/form_view', $data);
    }

    public function checkout()
    {
        if (! logged_in()) {
            return redirect()->to('/login');
        }

        $postData = $this->request->getPost();

        if (!$postData) {
            return redirect()->to('/booking/form');
        }

        $deskripsi = 'Layanan perawatan hewan profesional.'; 

        $rawName = $postData['detail_layanan'] ?? '';
        $parts = explode('-', $rawName);
        $realName = trim(end($parts)); 

        $clinic = $this->clinicModel->where('nama', $realName)->first();
        if ($clinic) {
            $deskripsi = $clinic['deskripsi'];
        } else {
            $grooming = $this->servicesModel->where('nama', $realName)->first();
            if ($grooming) {
                $deskripsi = $grooming['deskripsi'];
            }
        }

        $data = [
            'booking_data'      => $postData,
            'harga_satuan'      => $postData['harga_satuan'],
            'deskripsi_layanan' => $deskripsi, 
        ];
        
        return view('booking/checkout_view', $data);
    }

    public function process()
    {
        if (! logged_in()) {
            return redirect()->to('/login');
        }

        $userId = user_id(); 

        $metode        = $this->request->getPost('metode_pembayaran');
        $nama_lengkap  = $this->request->getPost('detail_layanan'); 
        
        $harga_satuan_raw  = $this->request->getPost('harga_satuan');
        $jumlah_hewan_raw  = $this->request->getPost('jumlah_hewan');
        
        $harga_satuan = (int) preg_replace('/[^0-9]/', '', $harga_satuan_raw);
        
        $jumlah_hewan = (int) $jumlah_hewan_raw;
        
        $total_harga = $harga_satuan * $jumlah_hewan;
        
        $id_booking  = $this->bookingModel->generateID();

        $data = [
            'id_booking'        => $id_booking,
            'id_user'           => $userId,
            'nama_pemilik'      => $this->request->getPost('nama_pemilik'),
            'tanggal_booking'   => $this->request->getPost('tanggal_booking'),
            'jam_kedatangan'    => $this->request->getPost('jam_kedatangan'),
            'ras_kucing'        => $this->request->getPost('ras_kucing'),
            'umur_kucing'       => $this->request->getPost('umur_kucing'),
            'jumlah_hewan'      => $jumlah_hewan,
            'jenis_layanan'     => $nama_lengkap, 
            'pesan_opsional'    => $this->request->getPost('pesan'),
            'total_harga'       => $total_harga,
            'metode_pembayaran' => $metode,
            'status_pembayaran' => 'Menunggu Pembayaran',
        ];

        $this->bookingModel->insert($data);

        return redirect()->to('/booking/success/' . $id_booking);
    }

    public function uploadBukti()
    {
        if (! logged_in()) {
            return redirect()->to('/login');
        }

        $rules = [
            'bukti_transfer' => [
                'rules' => 'uploaded[bukti_transfer]|is_image[bukti_transfer]|mime_in[bukti_transfer,image/jpg,image/jpeg,image/png]|max_size[bukti_transfer,2048]',
                'errors' => [
                    'uploaded' => 'Pilih foto bukti transfer terlebih dahulu.',
                    'is_image' => 'File harus berupa gambar.',
                    'mime_in'  => 'Format file harus JPG atau PNG.',
                    'max_size' => 'Ukuran file maksimal 2MB.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('bukti_transfer');
        $idBooking = $this->request->getPost('id_booking');

        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('assets/bukti', $newName);

            if (strpos($idBooking, 'SHOP') === 0) {
                $this->shopOrderModel->update($idBooking, [
                    'bukti_transfer'    => $newName,
                    'status_pembayaran' => 'Menunggu Konfirmasi'
                ]);
            } else {
                $this->bookingModel->update($idBooking, [
                    'bukti_transfer'    => $newName,
                    'status_pembayaran' => 'Menunggu Konfirmasi'
                ]);
            }

            return redirect()->to('/booking/success/' . $idBooking)->with('success', 'Bukti berhasil diupload!');
        }

        return redirect()->back()->with('error', 'Gagal mengupload file.');
    }

    public function success($id)
    {
        if (! logged_in()) {
            return redirect()->to('/login');
        }

        $data = [];

        if (strpos($id, 'SHOP') === 0) {
            $order = $this->shopOrderModel->find($id);

            if (!$order) return redirect()->to('/booking/history');

            $data['booking'] = [
                'id_booking'        => $order['id_order'],
                'id_pembayaran'     => $order['id_pembayaran'],
                'tanggal_booking'   => $order['tanggal_order'],
                'jam_kedatangan'    => '00:00:00', 
                'jenis_layanan'     => 'Pet Shop', 
                'detail_layanan'    => 'Lihat detail di struk', 
                'pesan_opsional'    => $order['pesan_opsional'],
                'total_harga'       => $order['total_harga'],
                'metode_pembayaran' => $order['metode_pembayaran'],
                'status_pembayaran' => $order['status_pembayaran'],
                'bukti_transfer'    => $order['bukti_transfer'] 
            ];

        } else {
            $data['booking'] = $this->bookingModel->find($id);
            if (!$data['booking']) return redirect()->to('/booking/history');
        }

        return view('booking/success_view', $data);
    }


   public function history()
    {
        $userId = user_id();
        if (!$userId) return redirect()->to('/login');
        
        $bookings = $this->bookingModel->where('id_user', $userId)->orderBy('created_at', 'DESC')->findAll();
        $shopOrders = $this->shopOrderModel->where('id_user', $userId)->orderBy('created_at', 'DESC')->findAll();

        $data = [
            'clinic_history'   => [],
            'grooming_history' => [],
            'shop_history'     => [] 
        ];

        foreach ($bookings as $row) {
            $gambar = 'default.png';
            $idLayanan = 0;

            if(strpos($row['jenis_layanan'], 'Clinic') !== false) {
                 $parts = explode('-', $row['jenis_layanan']);
                 $namaLayanan = trim(end($parts));
                 
                 $item = $this->clinicModel->where('nama', $namaLayanan)->first();
                 
                 if($item) {
                    if(!empty($item['gambar'])) $gambar = $item['gambar'];
                    $idLayanan = $item['id'] ?? $item['id_clinic'] ?? 0; 
                 }
                 
                 $row['gambar'] = $gambar;
                 $row['id_layanan'] = $idLayanan; 
                 $row['detail_layanan'] = $row['jenis_layanan'];

                 $data['clinic_history'][] = $row;

            } else {
                 $parts = explode('-', $row['jenis_layanan']);
                 $namaLayanan = trim(end($parts));
                 
                 $item = $this->servicesModel->where('nama', $namaLayanan)->first();
                 
                 if($item) {
                    if(!empty($item['gambar'])) $gambar = $item['gambar'];
                    $idLayanan = $item['id'] ?? $item['id_service'] ?? 0;
                 }
                 
                 $row['gambar'] = $gambar;
                 $row['id_layanan'] = $idLayanan;
                 $row['detail_layanan'] = $row['jenis_layanan'];

                 $data['grooming_history'][] = $row;
            }
        }

        foreach ($shopOrders as $order) {
            $items = $this->shopOrderItemModel->where('id_order', $order['id_order'])->findAll();
            $firstProduct = $this->shopOrderItemModel
                              ->select('products.image')
                              ->join('products', 'products.id_products = shop_order_items.id_products')
                              ->where('shop_order_items.id_order', $order['id_order'])
                              ->first();
            $gambarShop = ($firstProduct && !empty($firstProduct['image'])) ? $firstProduct['image'] : 'pawarcalogo.png';

            $namaProdukArray = [];
            $totalQty = 0;

            foreach ($items as $item) {
                $namaProdukArray[] = $item['nama_produk'];
                $totalQty += $item['qty'];
            }
            
            $detailString = implode(', ', $namaProdukArray);
            if (strlen($detailString) > 50) {
                $detailString = substr($detailString, 0, 50) . '...';
            }

            $data['shop_history'][] = [
                'id_booking'        => $order['id_order'], 
                'jenis_layanan'     => 'Pet Shop',         
                'detail_layanan'    => $detailString, 
                'total_harga'       => $order['total_harga'],
                'status_pembayaran' => $order['status_pembayaran'],
                'metode_pembayaran' => $order['metode_pembayaran'],
                'gambar'            => $gambarShop, 
                'jumlah_hewan'      => $totalQty,
                'items'             => $items 
            ];
        }

        return view('booking/history_view', $data);
    }

    public function cetakStruk($id)
    {
        if (! logged_in()) {
            return redirect()->to('/login');
        }

        $data = [];

        if (strpos($id, 'SHOP') === 0) {
            $order = $this->shopOrderModel->find($id);
            if (!$order) return redirect()->to('/booking/history');

            $items = $this->shopOrderItemModel->where('id_order', $id)->findAll();
            $listString = [];
            foreach($items as $item){
                $listString[] = $item['nama_produk'] . " (" . $item['qty'] . "x)";
            }
            $detailString = implode(", ", $listString);

            $data['booking'] = [
                'id_booking'        => $order['id_order'],
                'id_pembayaran'     => $order['id_pembayaran'],
                'tanggal_booking'   => $order['tanggal_order'],
                'jam_kedatangan'    => null, 
                'jenis_layanan'     => 'Pet Shop',
                'detail_layanan'    => $detailString, 
                'total_harga'       => $order['total_harga'],
                'metode_pembayaran' => $order['metode_pembayaran'],
                'status_pembayaran' => $order['status_pembayaran'],
                'pesan_opsional'    => $order['pesan_opsional']
            ];

        } else {
            $booking = $this->bookingModel->find($id);
            if (!$booking) return redirect()->to('/booking/history');

            $data['booking'] = $booking;
            
            $data['booking']['detail_layanan'] = ''; 
        }

        return view('booking/receipt_view', $data);
    }

    public function cetakTiket($id)
    {
        if (! logged_in()) {
            return redirect()->to('/login');
        }

        $data = [];

        if (strpos($id, 'SHOP') === 0) {
            $order = $this->shopOrderModel->find($id);
            if (!$order) return redirect()->to('/booking/history');

            $items = $this->shopOrderItemModel->where('id_order', $id)->findAll();
            
            $listString = [];
            foreach($items as $item){
                $listString[] = $item['nama_produk'] . " (" . $item['qty'] . "x)";
            }
            $detailString = implode(", ", $listString);

            $data['booking'] = [
                'id_booking'        => $order['id_order'],
                'id_pembayaran'     => $order['id_pembayaran'],
                'tanggal_booking'   => $order['tanggal_order'],
                'jam_kedatangan'    => null, 
                'jenis_layanan'     => 'Pet Shop',
                'detail_layanan'    => $detailString,
                'total_harga'       => $order['total_harga'],
                'metode_pembayaran' => $order['metode_pembayaran'],
                'status_pembayaran' => $order['status_pembayaran'],
                'pesan_opsional'    => $order['pesan_opsional']
            ];

        } else {
            $booking = $this->bookingModel->find($id);
            if (!$booking) return redirect()->to('/booking/history');

            $data['booking'] = $booking;
            
            $data['booking']['detail_layanan'] = ''; 
        }

        return view('booking/ticket_view', $data);
    }

}