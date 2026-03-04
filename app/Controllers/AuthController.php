<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Myth\Auth\Models\UserModel;
use Myth\Auth\Entities\User;

class AuthController extends Controller
{
    protected $auth;
    protected $config;
    protected $session;

    public function __construct()
    {
        $this->session = service('session');
        $this->config  = config('Auth');
        $this->auth    = service('authentication');
    }

    /* ==========================================================
     *  LOGIN
     * ========================================================== */
    public function login()
    {
        if ($this->auth->check()) {
            return redirect()->to('/');
        }
        return view('auth/login', ['config' => $this->config]);
    }

 public function attemptLogin()
    {
        $login    = $this->request->getPost('login');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel
            ->groupStart()
                ->where('username', $login)
                ->orWhere('email', $login)
                ->orWhere('nohp', $login)
            ->groupEnd()
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Akun tidak ditemukan!');
        }

        if (! $this->auth->attempt(['email' => $user->email, 'password' => $password])) {
            return redirect()->back()->with('error', 'Password salah!');
        }
        

        $authorize = service('authorization');
        $redirectURL = '/'; 

        if ($authorize->inGroup('admin', $this->auth->id())) { 
            $redirectURL = '/admin'; 
        }
        
        return redirect()->to($redirectURL)->with('message', 'Login berhasil!');
    }
    
    /* ==========================================================
     *  REGISTER
     * ========================================================== */
    public function register()
    {
        return view('auth/register', ['config' => $this->config]);
    }

    public function attemptRegister()
    {
        $userModel = new UserModel();

        $email     = $this->request->getPost('email');
        $username  = $this->request->getPost('username');
        $nohp      = $this->request->getPost('nohp');
        $alamat    = $this->request->getPost('alamat'); 

        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->with('error', 'Email sudah digunakan!');
        }

        $user = new User([
            'email'    => $email,
            'username' => $username,
            'nohp'     => $nohp,
            'alamat'   => $alamat, 
            'password' => $this->request->getPost('password'),
            'active'   => 1
        ]);

        $userModel->save($user);

        return redirect()->to('/login')->with('message', 'Akun berhasil dibuat!');
    }
    /* ==========================================================
     *  LOGOUT
     * ========================================================== */
    public function logout()
    {
        $this->auth->logout();
        return redirect()->to('/login');
    }

    /* ==========================================================
     *  FORGOT PASSWORD
     * ========================================================== */
    public function forgot()
    {
        return view('auth/forgot');
    }

    public function attemptForgot()
    {
        $email = $this->request->getPost('email');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (! $user) {
            return redirect()->back()->with('error', 'Email tidak ditemukan!');
        }

        $token = bin2hex(random_bytes(16));

        $userModel->update($user->id, [
            'reset_hash'    => $token,
            'reset_expires' => date('Y-m-d H:i:s', time() + 3600)
        ]);

        $resetLink = base_url('reset-password/' . $token);

        $mail = service('email');
        $mail->setTo($email);
        $mail->setSubject('Reset Password Pawarca');
        $mail->setMailType('html');

        $mail->setMessage("
            <p>Hai <strong>{$user->username}</strong>,</p>
            <p>Klik link berikut untuk mengatur ulang password kamu:</p>
            <p>
                <a href='{$resetLink}'
                style='display:inline-block;padding:10px 18px;background:#007bff;color:white;text-decoration:none;border-radius:5px;'>
                Reset Password
                </a>
            </p>
            <p>Jika kamu tidak meminta reset password, abaikan email ini.</p>
        ");

        $mail->send();

        return redirect()->to('/login')->with('message', 'Link reset telah dikirim!');
    }


    /* ==========================================================
     *  RESET PASSWORD
     * ========================================================== */
    public function showResetForm($token)
    {
        return view('auth/reset', ['token' => $token]);
    }

 public function processReset()
    {
            $token    = $this->request->getPost('token');
            $password = $this->request->getPost('password');
            $confirm  = $this->request->getPost('pass_confirm');

            if ($password !== $confirm) {
                return redirect()->back()->with('error', 'Konfirmasi password tidak cocok!');
            }

            $userModel = new UserModel();
            $user = $userModel->where('reset_hash', $token)->first();

            if (! $user) {
                return redirect()->to('/login')->with('error', 'Token tidak valid!');
            }

            if (strtotime($user->reset_expires) < time()) {
                return redirect()->to('/forgot')->with('error', 'Token telah expired!');
            }

            $user->password = $password;   
            $user->reset_hash = null;
            $user->reset_expires = null;

            $userModel->save($user);

            return redirect()->to('/login')->with('message', 'Password berhasil diubah!');
    }

}
