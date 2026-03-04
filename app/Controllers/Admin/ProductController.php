<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController; 
use App\Models\ProductModel;
use App\Models\ProductImageModel; 

class ProductController extends BaseController
{
    protected $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    public function index() {
        $products = $this->productModel->findAll();
        return view('admin/products/index', compact('products'));
    }

    public function create() {
        return view('admin/products/create');
    }

   public function store() {
    $validation = $this->validate([
        'name' => 'required',
        'price' => 'required|decimal',
        'image' => 'uploaded[image]|is_image[image]|max_size[image,2048]'
    ]);

    if(!$validation) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $image = $this->request->getFile('image');
    $imageName = $image->getName();

    $image->move(ROOTPATH . 'public/assets/img', $imageName);

    $this->productModel->insert([
        'name' => $this->request->getPost('name'),
        'slug' => url_title($this->request->getPost('name'), '-', true),
        'price' => $this->request->getPost('price'),
        'description' => $this->request->getPost('description'),
        'image' => $imageName,
        'category' => $this->request->getPost('category'),
        'stock' => $this->request->getPost('stock')
    ]);

    return redirect()->to('/admin/products');
}

   public function edit($id)
{
    $product = $this->productModel->find($id);

    $imageModel = new ProductImageModel();
    $images = $imageModel
        ->where('id_products', $id)
        ->findAll();

    return view('admin/products/edit', [
        'product' => $product,
        'images'  => $images
    ]);
}

   public function update($id)
{
    $product = $this->productModel->find($id);
    $imageModel = new ProductImageModel();

    $data = [
        'name'        => $this->request->getPost('name'),
        'price'       => $this->request->getPost('price'),
        'description' => $this->request->getPost('description'),
    ];

    // ================= GAMBAR UTAMA =================
    $image = $this->request->getFile('image');
    if ($image && $image->isValid()) {

        if ($product['image']) {
            @unlink(FCPATH.'assets/img/'.$product['image']);
        }

        $name = $image->getName();
        $image->move(FCPATH.'assets/img', $name);
        $data['image'] = $name;
    }

    // ================= GAMBAR TAMBAHAN =================
    $extraImages = $this->request->getFiles()['extra_images'] ?? [];

    foreach ($extraImages as $imgId => $file) {
        if ($file->isValid()) {

            $filename = $file->getName();
            $file->move(FCPATH.'assets/img/products', $filename);

            $imageModel->update($imgId, [
                'filename' => $filename
            ]);
        }
    }

    $this->productModel->update($id, $data);

    return redirect()->back()->with('success', 'Produk berhasil diperbarui');
}

    public function delete($id) {
        $product = $this->productModel->find($id);
        if ($product['image'] && file_exists(WRITEPATH . 'uploads/' . $product['image'])) {
            unlink(WRITEPATH . 'uploads/' . $product['image']);
        }
        $this->productModel->delete($id);
        return redirect()->to('admin/products');
    }
}
