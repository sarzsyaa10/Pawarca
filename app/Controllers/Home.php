<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\UlasanModel;
use App\Models\HomeContentModel;

class Home extends BaseController
{
    protected $productModel;
    protected $ulasanModel;
    protected $homeModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->ulasanModel  = new UlasanModel();
        $this->homeModel    = new HomeContentModel(); 
    }

    public function index()
    {
        $dataUlasan = $this->ulasanModel->getUlasanLengkap();
        $dataHome = $this->homeModel->first(); 

        return view('home', [
            'title'    => 'Pawarca',
            'products' => $this->productModel->findAll(12),
            'ulasan'   => array_slice($dataUlasan, 0, 9),
            'home'     => $dataHome 
        ]);
    }
}
