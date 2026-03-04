<?php

namespace App\Controllers;

use App\Models\ClinicModel;

class Clinic extends BaseController
{
    protected $clinicModel;

    public function __construct()
    {
        $this->clinicModel = new ClinicModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Pet Clinic',
            'clinic' => $this->clinicModel->findAll()
        ];

        return view('Service/clinic', $data);
    }
}
