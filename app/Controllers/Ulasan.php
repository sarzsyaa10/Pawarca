<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UlasanModel;

class Ulasan extends BaseController
{
    protected $ulasanModel;

    public function __construct()
    {
        $this->ulasanModel = new UlasanModel();
        helper('auth');
    }

    public function index()
    {
        return view('ulasan/indexulasan', [
            'title'  => 'Ulasan Pelanggan',
            'ulasan' => $this->ulasanModel->getUlasanLengkap()
        ]);
    }

public function create()
{
    if (!logged_in()) return redirect()->to('/login');

    return view('ulasan/create', [
        'target_type' => $this->request->getGet('type'),
        'target_id'   => $this->request->getGet('id'),
    ]);
}


public function store()
{
    if (!logged_in()) return redirect()->to('/login');

    $file = $this->request->getFile('media');
    $mediaPath = null;

    if ($file && $file->isValid()) {

        if (!is_dir(FCPATH . 'uploads/ulasan')) {
            mkdir(FCPATH . 'uploads/ulasan', 0777, true);
        }

        if (strpos($file->getMimeType(), 'image') === false) {
            return redirect()->back()->with('error', 'File harus gambar');
        }

        $fileName = time() . '_' . $file->getRandomName();
        $file->move(FCPATH . 'uploads/ulasan', $fileName);

        $mediaPath = 'uploads/ulasan/' . $fileName;
    }

    $this->ulasanModel->insert([
        'user_id'     => user_id(),
        'target_type' => $this->request->getPost('target_type'), 
        'target_id'   => $this->request->getPost('target_id'),  
        'rating'      => $this->request->getPost('rating'),
        'komentar'    => $this->request->getPost('komentar'),
        'media_path'  => $mediaPath,
        'created_at'  => date('Y-m-d H:i:s')
    ]);

    return redirect()->to('/ulasan')->with('success', 'Ulasan berhasil dikirim ❤️');
}

}