<?php

namespace App\Controllers;

use App\Models\LoginModel as ModelsLoginModel;
use Models\LoginModel;

class Login extends BaseController
{
    protected $LoginModel;

    public function __construct()
    {
        $this->LoginModel = new ModelsLoginModel();
    }

    public function index()
    {
        $data = [
            'pesan' => service('validation'),
        ];
        return view('login', $data);
    }

    public function proses()
    {
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $aturan = [
            'username' => [
                'label'  => 'Username',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                ]
            ],
            'password' => [
                'label'  => 'Password',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                ]
            ]
        ];

        // jika validasi atau aturannnya tidak terpenuhi
        if (!$this->validate($aturan)) {
            $data = [
                'pesan' => service('validation'),
            ];
            return view('login', $data);
        } else {
            // cek username
            $cek_username = $this->LoginModel->where('username', $username)->first();
            if ($cek_username) {
                $data = [
                    'login' => TRUE,
                    'username' => $cek_username['username'],
                    'nama' => $cek_username['nama'],
                    'level' => $cek_username['level'],
                ];
                session()->set($data);

                // cek password di database
                $password_db = $cek_username['password'];
                // cek password hash yg di input 
                $cek_password = password_verify($password, $password_db);
                if ($cek_password) {
                    switch ($cek_username['level']) {
                        case '1':
                            session()->setFlashdata('pesan', 'Selamat Anda Berhasil Login');
                            return redirect()->to('home');
                            break;
                        case '2':
                            session()->setFlashdata('pesan', 'Selamat Anda Berhasil Login');
                            return redirect()->to('home');
                            break;
                        case '9':
                            session()->setFlashdata('pesan', 'Selamat Anda Berhasil Login');
                            return redirect()->to('home');
                            break;
                        default:
                            session()->setFlashdata('errors', 'Akun tidak ditemukan!');
                            return redirect()->to('/');
                    }
                } else {
                    // jika password tidak ada
                    session()->setFlashdata('errors', 'Password salah, silahkan coba lagi!');
                    // kembalikan ke halaman login
                    return redirect()->to('/');
                }
            } else {
                // jika username tidak ada
                session()->setFlashdata('errors', 'Username salah, silahkan coba lagi!');
                // kembalikan ke halaman login
                return redirect()->to('/');
            }
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }
}
