<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\HomeContentModel;

class HomeEditor extends BaseController
{
    protected $home;

    public function __construct()
    {
        $this->home = new HomeContentModel();
    }

    public function edit()
    {
        $data = $this->home->first();
        if (!$data) {
            $this->home->insert(['id' => 1, 'hero_title' => 'Default']);
            $data = $this->home->first();
        }
        return view('admin/home/edit', ['home' => $data]);
    }

    public function update()
    {
        if (!$this->validate([
            'hero_bg'   => 'is_image[hero_bg]',   
            'about_img' => 'is_image[about_img]', 
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $currentData = $this->home->first();
        $id = $currentData['id'];

        $data = [
            'hero_title'  => $this->request->getPost('hero_title'),
            'hero_desc'   => $this->request->getPost('hero_desc'),
            'about_title' => $this->request->getPost('about_title'),
            'about_desc'  => $this->request->getPost('about_desc'),
        ];

        $this->uploadFile('hero_bg', 'hero_', $data, $currentData['hero_bg'] ?? null);

        $this->uploadFile('about_img', 'about_', $data, $currentData['about_image'] ?? null, 'about_image');

        for ($i = 1; $i <= 6; $i++) {
            $inputName = "promo_$i";
            $this->uploadFile($inputName, "promo{$i}_", $data, $currentData[$inputName] ?? null);
        }

        $this->home->update($id, $data);
        return redirect()->to(base_url('admin/home/edit'))->with('success', 'Berhasil disimpan!');
    }

    private function uploadFile($inputName, $prefix, &$data, $oldFile, $dbCol = null)
    {
        $file = $this->request->getFile($inputName);
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($oldFile && file_exists('assets/img/' . $oldFile)) unlink('assets/img/' . $oldFile);
            $newName = $prefix . time() . '.' . $file->getExtension();
            $file->move('assets/img', $newName);
            $data[$dbCol ?? $inputName] = $newName;
        }
    }
}