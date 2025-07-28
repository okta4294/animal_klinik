<?php

namespace App\Controllers;

use App\Models\PasienModel;
use App\Models\KunjunganModel;
use App\Models\ViewRekamMedisModel;

class Pasien extends BaseController
{
    protected $pasienModel;
    protected $kunjunganModel;
    protected $viewRekamMedisModel;

    public function __construct()
    {
        $this->pasienModel = new PasienModel();
        $this->kunjunganModel = new KunjunganModel();
        $this->viewRekamMedisModel = new ViewRekamMedisModel();
    }

    // READ
    public function index()
    {
        $data = [
            'title'  => 'Halaman Pasien',
            'pasien' => $this->pasienModel->findAll(),
        ];
        return view('pasien/index', $data);
    }

    // CREATE - Tampilkan form tambah
    public function tambah()
    {
        $data = [
            'title' => 'Halaman Tambah Pasien',
            'pasien' => $this->pasienModel->findAll(),
        ];

        return view('pasien/tambah', $data);
    }

    // CREATE - Simpan data
    public function simpan()
    {
        // Ambil file foto
        $fileFoto = $this->request->getFile('foto');

        // Generate nama acak untuk file foto
        $namaFoto = $fileFoto->getRandomName();

        // Pindahkan file ke folder public/uploads
        $fileFoto->move('uploads', $namaFoto);

        // Simpan data ke database
        $data = [
            'nik'       => $this->request->getPost('nik'),
            'nama'      => $this->request->getPost('nama'),
            'tgl_lahir' => $this->request->getPost('tgl_lahir'),
            'gender'    => $this->request->getPost('gender'),
            'foto'      => $namaFoto, // simpan nama file, bukan object file
            'alamat'    => $this->request->getPost('alamat'),
        ];
        $this->pasienModel->insert($data);
        return redirect()->to(base_url('pasien'))
            ->with('success', 'Data berhasil ditambahkan');
    }

    // EDIT - Tampilkan form edit
    public function edit($id)
    {
        $pasien = $this->pasienModel->find($id);

        if (!$pasien) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Data pasien tidak ditemukan");
        }

        $data = [
            'title'  => 'Edit Pasien',
            'pasien' => $pasien,
        ];

        return view('pasien/edit', $data);
    }

    // UPDATE - Simpan hasil edit
    public function update($id)
    {
        $pasienLama = $this->pasienModel->find($id);

        if (!$pasienLama) {
            return redirect()->to('/pasien')->with('error', 'Data tidak ditemukan');
        }

        // Ambil file foto baru
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $pasienLama['foto']; // default gunakan foto lama

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            // Generate nama acak
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFoto);

            // Hapus foto lama jika ada
            if ($pasienLama['foto'] && file_exists('uploads/' . $pasienLama['foto'])) {
                unlink('uploads/' . $pasienLama['foto']);
            }
        }

        $dataUpdate = [
            'nama'       => $this->request->getPost('nama'),
            'alamat'     => $this->request->getPost('alamat'),
            'gender'     => $this->request->getPost('gender'),
            'tgl_lahir'  => $this->request->getPost('tgl_lahir'),
            'foto'       => $namaFoto
        ];

        $this->pasienModel->update($id, $dataUpdate);

        return redirect()->to('/pasien')->with('success', 'Data berhasil diupdate');
    }


    public function hapus($id)
    {
        $pasien = $this->pasienModel->find($id);

        // Hapus file foto dulu
        if ($pasien && $pasien['foto'] && file_exists('uploads/' . $pasien['foto'])) {
            unlink('uploads/' . $pasien['foto']);
        }

        $this->pasienModel->delete($id);

        return redirect()->to('pasien')->with('success', 'Data berhasil dihapus');
    }
}
