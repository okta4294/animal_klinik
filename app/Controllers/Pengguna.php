<?php

namespace App\Controllers;

use App\Models\LoginModel;

class Pengguna extends BaseController
{
    protected $penggunaModel;

    public function __construct()
    {
        $this->penggunaModel = new LoginModel();
    }

    // LIST DATA
    public function index()
    {
        $data = [
            'title'    => 'Halaman Pengguna',
            'pengguna' => $this->penggunaModel->findAll(),
        ];
        return view('pengguna/index', $data);
    }

    // TAMPILKAN FORM TAMBAH
    public function tambah()
    {
        $data = [
            'title' => 'Tambah Pengguna'
        ];
        return view('pengguna/tambah', $data);
    }

    // SIMPAN DATA BARU
    public function simpan()
    {
        // Upload foto
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFoto);
        }

        // Sandi otomatis sama dengan username
        $username = $this->request->getPost('username');

        $data = [
            'username' => $username,
            'nama'     => $this->request->getPost('nama'),
            'level'    => $this->request->getPost('level'),
            'password' => password_hash($username, PASSWORD_BCRYPT),
            'foto'     => $namaFoto
        ];

        $this->penggunaModel->insert($data);

        return redirect()->to(base_url('pengguna'))->with('success', 'Data berhasil ditambahkan');
    }

    // TAMPILKAN FORM EDIT
    public function edit($username)
    {
        $data = [
            'title'    => 'Edit Pengguna',
            'pengguna' => $this->penggunaModel->find($username)
        ];

        return view('pengguna/edit', $data);
    }

    // UPDATE DATA
    public function update($id)
    {
        $penggunaLama = $this->penggunaModel->find($id);

        // Cek file foto baru
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $penggunaLama['foto'];

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFoto);

            // hapus foto lama
            if ($penggunaLama['foto'] && file_exists('uploads/' . $penggunaLama['foto'])) {
                unlink('uploads/' . $penggunaLama['foto']);
            }
        }

        $dataUpdate = [
            'nama'  => $this->request->getPost('nama'),
            'level' => $this->request->getPost('level'),
            'foto'  => $namaFoto
        ];

        $this->penggunaModel->update($id, $dataUpdate);

        return redirect()->to(base_url('pengguna'))->with('success', 'Data berhasil diupdate');
    }

    // HAPUS DATA
    public function hapus($username)
    {
        $pengguna = $this->penggunaModel->find($username);

        // hapus file foto jika ada
        if ($pengguna && $pengguna['foto'] && file_exists('uploads/' . $pengguna['foto'])) {
            unlink('uploads/' . $pengguna['foto']);
        }

        $this->penggunaModel->delete($username);

        return redirect()->to(base_url('pengguna'))->with('success', 'Data berhasil dihapus');
    }
}
