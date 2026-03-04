<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductImageModel;
use App\Models\CartModel;
use App\Models\UlasanModel;
use App\Models\ShopOrderModel;
use App\Models\ShopOrderItemModel;

class Shop extends BaseController
{
    protected $productModel;
    protected $cartModel;
    protected $ulasanModel;
    protected $orderModel;
    protected $orderItemModel;

    public function __construct()
    {
        $this->productModel   = new ProductModel();
        $this->cartModel      = new CartModel();
        $this->ulasanModel    = new UlasanModel();
        $this->orderModel     = new ShopOrderModel();
        $this->orderItemModel = new ShopOrderItemModel();

        helper(['auth', 'text', 'number']);
    }

    public function index()
    {
        $food        = $this->productModel->where('category', 'cat food')->limit(4)->find();
        $supplies    = $this->productModel->where('category', 'cat supplies')->limit(4)->find();
        $accessories = $this->productModel->where('category', 'cat accessories')->limit(4)->find();

        $food        = $this->attachRating($food);
        $supplies    = $this->attachRating($supplies);
        $accessories = $this->attachRating($accessories);

        return view('shop/index', [
            'title'       => 'Pet Shop',
            'food'        => $food,
            'supplies'    => $supplies,
            'accessories' => $accessories,
        ]);
    }

    public function category($category)
    {
        $categoryName = urldecode($category);
        $products = $this->productModel
                         ->where('category', $categoryName)
                         ->paginate(16, 'shop'); 
        $products = $this->attachRating($products);

        return view('shop/category', [
            'title'    => ucfirst($categoryName),
            'category' => $categoryName,
            'products' => $products,
            'pager'    => $this->productModel->pager 
        ]);
    }

    public function detail($slug)
    {
        $product = $this->productModel->where('slug', $slug)->first();

        if (!$product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
        }

        $imgModel = new ProductImageModel();
        $image    = $imgModel->where('id_products', $product['id_products'])->findAll();
        
        $rating   = $this->ulasanModel->getRating($product['id_products']);

        return view('shop/detail', [
            'title'   => $product['name'],
            'product' => $product,
            'image'   => $image,
            'rating'  => $rating
        ]);
    }

    public function addToCart()
    {
        if (!logged_in()) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Silakan login terlebih dahulu'
            ]);
        }

        $json      = $this->request->getJSON();
        $productId = $json->product_id;
        $qty       = $json->qty;
        $userId    = user_id();

        $existing = $this->cartModel
            ->where('id_user', $userId)
            ->where('id_products', $productId)
            ->first();

        if ($existing) {
            $this->cartModel->update($existing['id_cart'], [
                'qty' => $existing['qty'] + $qty
            ]);
        } else {
            $this->cartModel->insert([
                'id_user'     => $userId,
                'id_products' => $productId,
                'qty'         => $qty
            ]);
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function checkout()
    {
        if (!logged_in()) return redirect()->to('/login');

        $selected = $this->request->getPost('selected');

        if (empty($selected)) {
            return redirect()->back()->with('error', 'Pilih minimal 1 produk untuk checkout.');
        }

        $userId = user_id();

        $items = $this->cartModel
            ->select('cart.*, products.name, products.price, products.image, products.slug, products.stock')
            ->join('products', 'products.id_products = cart.id_products')
            ->where('cart.id_user', $userId)
            ->whereIn('cart.id_products', $selected)
            ->findAll();

        if (empty($items)) {
            return redirect()->back()->with('error', 'Item tidak ditemukan.');
        }

        session()->set('checkout_items', $items);

        return view('checkout/index', [
            'items' => $items
        ]);
    }

    public function process_order()
    {
        if (!logged_in()) return redirect()->to('/login');
        
        $userId = user_id();
        $itemsToBuy = session()->get('checkout_items');

        if (empty($itemsToBuy)) {
            return redirect()->to('/shop')->with('error', 'Sesi transaksi habis. Silakan ulangi pembelian.');
        }

        $idOrder             = $this->orderModel->generateID();
        $totalHarga          = 0;
        $orderItemsBatch     = [];
        $processedProductIds = [];

        foreach ($itemsToBuy as $item) {
            $qty      = $item['qty'];
            $price    = $item['price'];
            $subtotal = $price * $qty;
            $totalHarga += $subtotal;
            
            $idProduk = $item['id_products'];

            // --- Cek Stok Realtime ---
            $currentProduct = $this->productModel->find($idProduk);
            
            if ($currentProduct) {
                $currentStock = (int) $currentProduct['stock'];
                
                if ($currentStock < $qty) {
                    return redirect()->back()->with('error', 'Stok ' . $currentProduct['name'] . ' habis / tidak cukup.');
                }

                // Kurangi stok di database
                $this->productModel->update($idProduk, ['stock' => $currentStock - $qty]);
            }
            
            // Siapkan data detail order
            $orderItemsBatch[] = [
                'id_order'     => $idOrder,
                'id_products'  => $idProduk, 
                'nama_produk'  => $item['name'],       
                'harga_satuan' => $price,              
                'qty'          => $qty,
                'subtotal'     => $subtotal
            ];

            $processedProductIds[] = $idProduk;
        }

        // Simpan Order Utama
        $this->orderModel->insert([
            'id_order'          => $idOrder,
            'id_user'           => $userId,
            'nama_pemilik'      => user()->username, 
            'tanggal_order'     => date('Y-m-d H:i:s'), 
            'total_harga'       => $totalHarga,
            'metode_pembayaran' => $this->request->getPost('metode_pembayaran'),
            'pesan_opsional'    => $this->request->getPost('pesan'),
            'status_pembayaran' => 'Menunggu Pembayaran'
        ]);

        // Simpan Detail Item Order
        if (!empty($orderItemsBatch)) {
            $this->orderItemModel->insertBatch($orderItemsBatch);
        }

        // Hapus item yang sudah dibeli dari Keranjang
        if (!empty($processedProductIds)) {
            $this->cartModel->where('id_user', $userId)
                            ->whereIn('id_products', $processedProductIds)
                            ->delete();
        }
        
        // Hapus session checkout
        session()->remove('checkout_items');
        
        return redirect()->to('/booking/success/' . $idOrder);
    }


    private function attachRating(array $products): array
    {
        if (empty($products)) return [];

        foreach ($products as &$p) {
            $rating = $this->ulasanModel->getRating($p['id_products']);

            $p['avg_rating']   = $rating['avg_rating'] ?? 0;
            $p['rating_count'] = $rating['total'] ?? 0;
        }
        return $products;
    }
}