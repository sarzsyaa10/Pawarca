<?php

namespace App\Controllers;

use App\Models\UserModel;
use Myth\Auth\Models\UserModel as MythUserModel;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper('auth');
    }

    public function index()
    {
        $userId = user_id();
        $user   = $this->userModel->find($userId);

        return view('Auth/profile', [
            'user' => $user
        ]);
    }

    public function edit()
    {
        $userId = user_id();
        $user   = $this->userModel->find($userId);

        return view('Auth/edit_profile', [
            'user' => $user
        ]);
    }

    public function update()
    {
        $userId = user_id();
        if (! $userId) {
            return redirect()->to('/login');
        }

        $rules = [
            'username'   => 'required|min_length[3]|max_length[30]',
            'email'      => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'nohp'       => 'permit_empty|numeric|min_length[10]',
            'alamat'     => 'permit_empty|string',
            'user_image' => 'permit_empty|is_image[user_image]|max_size[user_image,2048]|mime_in[user_image,image/jpg,image/jpeg,image/png]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'alamat'   => $this->request->getPost('alamat'),
            'nohp'     => $this->request->getPost('nohp'),
        ];

        $file = $this->request->getFile('user_image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {

            $currentUser = $this->userModel->find($userId);

            if (!empty($currentUser->user_image) && $currentUser->user_image !== 'pawarcalogo.png') {
                $oldPath = 'assets/img/' . $currentUser->user_image;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $newName = $file->getRandomName();
            $file->move('assets/img', $newName);
            $data['user_image'] = $newName;
        }

        $this->userModel->skipValidation(true);
        $this->userModel->update($userId, $data);

        return redirect()->to('/profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }


    public function password()
    {
        return view('Auth/change_password');
    }

  public function updatePassword()
    {
        $userId = user_id();
        if (! $userId) {
            return redirect()->to('/login');
        }

        $rules = [
            'current_password' => 'required',
            'password'         => 'required|min_length[8]',
            'pass_confirm'     => 'required|matches[password]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $auth = service('authentication');

        if (! $auth->validate([
            'email'    => user()->email,
            'password' => $this->request->getPost('current_password')
        ])) {
            return redirect()->back()
                ->with('error', 'Password lama salah!');
        }

        // UPDATE PASSWORD
        $mythUserModel = new MythUserModel();
        $user = $mythUserModel->find($userId);

        $user->password = $this->request->getPost('password');
        $mythUserModel->save($user);

        return redirect()->to('/profile')
            ->with('success', 'Password berhasil diubah.');
    }

}