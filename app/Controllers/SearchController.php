<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ServicesModel;
use CodeIgniter\Controller;

class SearchController extends Controller
{
    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $products = [];
        $services = [];

        if (!$keyword || trim($keyword) === '') {
            return view('search/results', [
                'keyword'  => $keyword,
                'products' => $products,
                'services' => $services
            ]);
        }

        $productModel  = new ProductModel();
        $servicesModel = new ServicesModel();

        $products = $productModel
            ->groupStart()
                ->like('name', $keyword)
                ->orLike('description', $keyword)
                ->orLike('category', $keyword)
            ->groupEnd()
            ->findAll();

        $services = $servicesModel
            ->groupStart()
                ->like('nama', $keyword)
                ->orLike('deskripsi', $keyword)
            ->groupEnd()
            ->findAll();

        return view('search/results', [
            'keyword'  => $keyword,
            'products' => $products,
            'services' => $services
        ]);
    }
}
