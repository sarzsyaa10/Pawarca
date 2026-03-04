<?php 

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CartModel; 

class Cart extends BaseController
{
    protected $productModel;
    protected $cartModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->cartModel    = new CartModel();
        helper('auth');
    }

    public function add()
    {
        if (! logged_in()) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login dulu.');
        }

        $userId    = user_id();
        $productId = $this->request->getPost('id_products');
        $qty       = (int) $this->request->getPost('qty');

        if (! $productId || $qty < 1) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $product = $this->productModel->find($productId);
        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        if ($qty > $product['stock']) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia.');
        }

        $existingItem = $this->cartModel
            ->where('id_user', $userId)
            ->where('id_products', $productId)
            ->first();

        if ($existingItem) {
            $newQty = $existingItem['qty'] + $qty;
            if ($newQty > $product['stock']) {
                return redirect()->back()->with('error', 'Total jumlah di keranjang melebihi stok.');
            }
            $this->cartModel->update($existingItem['id_cart'], ['qty' => $newQty]);
        } else {
            $this->cartModel->insert([
                'id_user'     => $userId,
                'id_products' => $productId,
                'qty'         => $qty
            ]);
        }

        return redirect()->to('/cart')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function index()
    {
        if (! logged_in()) {
            return redirect()->to('/login');
        }

        $userId = user_id();
        $cartItems = $this->cartModel->getUserCart($userId);

        $grandTotal = 0;
        $totalQty = 0;
        
        foreach ($cartItems as $item) {
            $grandTotal += ($item['price'] * $item['qty']);
            $totalQty += $item['qty'];
        }

        return view('shop/cart', [
            'title'      => 'Keranjang Belanja',
            'cart'       => $cartItems,
            'grandTotal' => $grandTotal,
            'totalQty'   => $totalQty
        ]);
    }

    public function updateQty($productId = null, $action = null)
    {
        if (! logged_in()) return redirect()->to('/login');
        if (! $productId || ! $action) return redirect()->back();

        $userId = user_id();
        
        $item = $this->cartModel
            ->where('id_user', $userId)
            ->where('id_products', $productId)
            ->first();

        if (! $item) return redirect()->back();

        $product = $this->productModel->find($productId);
        $stock   = $product['stock'];

        if (is_numeric($action)) {
            $qty = (int) $action;

            if ($qty < 1) {
                $this->cartModel->delete($item['id_cart']);
            } elseif ($qty > $stock) {
                return redirect()->back()->with('error', "Stok tidak mencukupi (Tersedia: $stock)");
            } else {
                $this->cartModel->update($item['id_cart'], ['qty' => $qty]);
            }
        }
        
        elseif ($action === 'plus') {
            if ($item['qty'] < $stock) {
                $this->cartModel->update($item['id_cart'], ['qty' => $item['qty'] + 1]);
            } else {
                return redirect()->back()->with('error', 'Stok maksimal tercapai');
            }
        } 
        
        elseif ($action === 'minus') {
            if ($item['qty'] > 1) {
                $this->cartModel->update($item['id_cart'], ['qty' => $item['qty'] - 1]);
            } else {
                $this->cartModel->delete($item['id_cart']);
            }
        }

        return redirect()->back();
    }
}