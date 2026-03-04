<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClinicModel;

class ClinicController extends BaseController
{
    protected $clinicModel;

    public function __construct()
    {
        $this->clinicModel = new ClinicModel();
    }

    public function index()
    {
        $services = $this->clinicModel->findAll();

        return view('admin/services/clinic/index', [
            'services' => $services
        ]);
    }

    public function create()
    {
        return view('admin/services/clinic/create');
    }

    public function store()
    {
        $image = $this->request->getFile('gambar');
        $imageName = null;

        if ($image && $image->isValid()) {
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/assets/img', $imageName);
        }

        $this->clinicModel->insert([
            'nama'      => $this->request->getPost('nama'),
            'harga'     => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'gambar'    => $imageName
        ]);

        return redirect()->to('/admin/services/clinic');
    }

    public function edit($id)
    {
        $service = $this->clinicModel->find($id);

        return view('admin/services/clinic/edit', [
            'service' => $service
        ]);
    }

    public function update($id)
    {
        $service = $this->clinicModel->find($id);

        $data = [
            'nama'      => $this->request->getPost('nama'),
            'harga'     => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi')
        ];

        $image = $this->request->getFile('gambar');
        if ($image && $image->isValid()) {
            if ($service['gambar'] && file_exists(ROOTPATH.'public/assets/img/'.$service['gambar'])) {
                unlink(ROOTPATH.'public/assets/img/'.$service['gambar']);
            }

            $imageName = $image->getRandomName();
            $image->move(ROOTPATH.'public/assets/img', $imageName);
            $data['gambar'] = $imageName;
        }

        $this->clinicModel->update($id, $data);
        return redirect()->to('/admin/services/clinic');
    }

    public function delete($id)
    {
        $service = $this->clinicModel->find($id);

        if ($service['gambar'] && file_exists(ROOTPATH.'public/assets/img/'.$service['gambar'])) {
            unlink(ROOTPATH.'public/assets/img/'.$service['gambar']);
        }

        $this->clinicModel->delete($id);
        return redirect()->to('/admin/services/clinic');
    }
}
