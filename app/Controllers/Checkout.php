<?php 

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CartModel; 

class Checkout extends BaseController
{
    protected $productModel;
    protected $cartModel; 

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->cartModel    = new CartModel(); 
        
        helper('auth');
    }

    public function buyNow()
    {

        if (! logged_in()) return redirect()->to('/login');

        $productId = $this->request->getPost('product_id'); 
        $qty       = $this->request->getPost('qty');

        if (!$productId) return redirect()->back();

        $product = $this->productModel->find($productId);

        if ($product) {
            $item = $product;
            $item['qty'] = $qty;
            
            session()->set('checkout_items', [$item]);
            return redirect()->to('/checkout');
        }

        return redirect()->back()->with('error', 'Produk tidak ditemukan');
    }

    public function checkoutCart()
    {

        if (! logged_in()) return redirect()->to('/login');

        $userId = user_id();
        
        $selectedIds = $this->request->getPost('selected'); 

        if (empty($selectedIds)) {
            return redirect()->back()->with('error', 'Pilih minimal satu produk.');
        }

        $checkoutItems = $this->cartModel
            ->select('products.*, cart.qty')
            ->join('products', 'products.id_products = cart.id_products')
            ->where('cart.id_user', $userId)
            ->whereIn('cart.id_products', $selectedIds)
            ->findAll();

        session()->set('checkout_items', $checkoutItems);
        
        return redirect()->to('/checkout');
    }

    public function index()
    {

        if (! logged_in()) return redirect()->to('/login');

        $items = session()->get('checkout_items');

        if (empty($items)) {
            return redirect()->to('/shop')->with('info', 'Belum ada item yang di-checkout.');
        }

        $total = 0;
        foreach($items as $i) {
            $total += ($i['price'] * $i['qty']);
        }
        
        $username = user()->username; 

        return view('Checkout', [
            'booking_data' => ['nama_pemilik' => $username], 
            'cartItems'    => $items,
            'total'        => $total
        ]);
    }
}