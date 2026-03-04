<?php namespace App\Controllers;

use App\Models\ServicesModel;


class Grooming extends BaseController
{
    protected $ServicesModel;

    public function __construct()
    {
        $this->ServicesModel = new ServicesModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Pet Grooming',
            'services' => $this->ServicesModel->findAll()
        ];

        return view('Service/grooming', $data);
    }

}
