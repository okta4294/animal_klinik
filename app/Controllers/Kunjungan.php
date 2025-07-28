<?php

namespace App\Controllers;

use App\Models\PasienModel;
use App\Models\KunjunganModel;
use App\Models\ViewRekamMedisModel;
use DateTime;

class Kunjungan extends BaseController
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

    public function tanggal($tanggal)
    {
        $bulan = [
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $tgl = date('d', strtotime($tanggal));
        $bln = $bulan[(int)date('m', strtotime($tanggal))];
        $thn = date('Y', strtotime($tanggal));

        return $tgl . ' ' . $bln . ' ' . $thn;
    }

    public function usia($tanggal)
    {
        $lahir = new DateTime($tanggal);
        $sekarang = new DateTime();
        $umur = $sekarang->diff($lahir);

        return $umur->y; // hanya tahun
    }

    public function index()
    {
        $pasien = $this->viewRekamMedisModel->first();

        $data = [
            'title' => 'Halaman Kunjungan',
            'tgl_lahir' => $this->tanggal($pasien['tgl_lahir']),
            'usia'      => $this->usia($pasien['tgl_lahir']),
            'view_rekammedis' => $this->viewRekamMedisModel->findAll(),
        ];
        return view('kunjungan/index', $data);
    }

    public function detail($id)
    {
        if ($id == false) {
            echo "Data kunjungan tidak ada";
        } else {
            $pasien = $this->viewRekamMedisModel->first();

            $data = [
                'title' => 'Halaman Detail Kunjungan',
                'tgl_lahir' => $this->tanggal($pasien['tgl_lahir']),
                'usia'      => $this->usia($pasien['tgl_lahir']),
                'view_rekammedis' => $this->viewRekamMedisModel->where('id_kunjungan', $id)->first(),
            ];
            return view('kunjungan/detail', $data);
        }
    }

    public function tambah()
    {
        $data = [
            'title' => 'Halaman Tambah Kunjungan',
            'pasien' => $this->pasienModel->findAll(),
            'view_rekammedis' => $this->viewRekamMedisModel->findAll(),
        ];

        return view('kunjungan/tambah', $data);
    }

    public function simpan()
    {
        // Ambil input form
        $data = $this->request->getPost();

        // Gabungan rules + label + errors di satu array
        $aturan = [
            'nik' => [
                'label'  => 'Pasien',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} harus dipilih.'
                ]
            ],
            'tanggal' => [
                'label'  => 'Tanggal',
                'rules'  => 'required|valid_date',
                'errors' => [
                    'required'    => '{field} wajib diisi.',
                    'valid_date'  => '{field} tidak valid.'
                ]
            ],
            'tekanan_darah' => [
                'label'  => 'Tekanan Darah',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} wajib diisi.'
                ]
            ],
            'berat_badan' => [
                'label'  => 'Berat Badan',
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                    'numeric'  => '{field} harus berupa angka.'
                ]
            ],
            'keluhan' => [
                'label'  => 'Keluhan',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} wajib diisi.'
                ]
            ],
        ];

        // Validasi input
        if (!$this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Data untuk disimpan
        $insertData = [
            'nik'           => $data['nik'],
            'tanggal'       => $data['tanggal'],
            'tekanan_darah' => $data['tekanan_darah'],
            'berat_badan'   => $data['berat_badan'],
            'keluhan'       => $data['keluhan']
        ];
        $this->kunjunganModel->insert($insertData);

        return redirect()->to('kunjungan')->with('sukses', 'Data kunjungan berhasil disimpan.');
    }

    public function edit($id)
    {
        $kunjungan = $this->kunjunganModel->find($id);

        if (!$kunjungan) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data kunjungan dengan ID $id tidak ditemukan");
        }

        // jika ada tabel pasien untuk dropdown
        $pasien = $this->pasienModel->findAll();

        $data = [
            'title'     => 'Edit Kunjungan',
            'kunjungan' => $kunjungan,
            'pasien'    => $pasien
        ];

        return view('kunjungan/edit', $data);
    }

    public function update($id)
    {
        $data = $this->request->getPost();

        $aturan = [
            'nik' => [
                'label'  => 'Pasien',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} harus dipilih.'
                ]
            ],
            'tanggal' => [
                'label'  => 'Tanggal',
                'rules'  => 'required|valid_date',
                'errors' => [
                    'required'    => '{field} wajib diisi.',
                    'valid_date'  => '{field} tidak valid.'
                ]
            ],
            'tekanan_darah' => [
                'label'  => 'Tekanan Darah',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} wajib diisi.'
                ]
            ],
            'berat_badan' => [
                'label'  => 'Berat Badan',
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                    'numeric'  => '{field} harus berupa angka.'
                ]
            ],
            'keluhan' => [
                'label'  => 'Keluhan',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} wajib diisi.'
                ]
            ],
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Data untuk update
        $updateData = [
            'nik'           => $data['nik'],
            'tanggal'       => $data['tanggal'],
            'tekanan_darah' => $data['tekanan_darah'],
            'berat_badan'   => $data['berat_badan'],
            'keluhan'       => $data['keluhan'],
        ];

        $this->kunjunganModel->update($id, $updateData);

        return redirect()->to('kunjungan')->with('sukses', 'Data kunjungan berhasil diperbarui.');
    }


    // DELETE
    public function hapus($id)
    {
        $this->kunjunganModel->delete($id);

        return redirect()->to('kunjungan')->with('sukses', 'Data berhasil dihapus');
    }
}
