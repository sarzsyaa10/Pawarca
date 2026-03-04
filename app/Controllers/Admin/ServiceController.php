<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServicesModel;

class ServiceController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ServicesModel();
    }

    // INDEX
    public function index()
    {
        return view('admin/services/grooming/index', [
            'services' => $this->model->findAll()
        ]);
    }

    // CREATE
    public function create()
    {
        return view('admin/services/grooming/create');
    }

    // STORE
    public function store()
    {
        $this->validate([
            'nama'   => 'required',
            'harga'  => 'required|numeric',
            'gambar' => 'uploaded[gambar]|is_image[gambar]'
        ]);

        $img = $this->request->getFile('gambar');
        $imgName = $img->getRandomName();
        $img->move('assets/img', $imgName);

        $this->model->insert([
            'nama'      => $this->request->getPost('nama'),
            'harga'     => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'gambar'    => $imgName
        ]);

        return redirect()->to('/admin/services');
    }

    // EDIT
    public function edit($id)
    {
        return view('admin/services/grooming/edit', [
            'service' => $this->model->find($id)
        ]);
    }

    // UPDATE
    public function update($id)
    {
        $data = [
            'nama'      => $this->request->getPost('nama'),
            'harga'     => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];

        $img = $this->request->getFile('gambar');
        if ($img && $img->isValid()) {
            $imgName = $img->getRandomName();
            $img->move('assets/img', $imgName);
            $data['gambar'] = $imgName;
        }

        $this->model->update($id, $data);
        return redirect()->to('/admin/services/grooming');
    }

    // DELETE
    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/services/grooming');
    }
}
