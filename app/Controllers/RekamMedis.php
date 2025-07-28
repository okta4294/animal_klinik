<?php

namespace App\Controllers;

use App\Models\KunjunganModel;
use App\Models\ViewRekamMedisModel;
use DateTime;

class RekamMedis extends BaseController
{
    protected $kunjunganModel;
    protected $viewRekamMedisModel;

    public function __construct()
    {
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
            'title' => 'Halaman Rekam Medis',
            'tgl_lahir' => $this->tanggal($pasien['tgl_lahir']),
            'usia'      => $this->usia($pasien['tgl_lahir']),
            'view_rekammedis' => $this->viewRekamMedisModel->findAll(),
        ];
        return view('rekam_medis/index', $data);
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
            return view('rekam_medis/detail', $data);
        }
    }
}
