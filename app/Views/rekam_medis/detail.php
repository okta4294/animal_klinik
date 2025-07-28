<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('rekam_medis') ?>">Rekam Medis</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $title; ?></li>
                </ol>
            </nav>

            <div class="match-height">
                <h3 class="mb-2">
                    Riwayat Rekam Medis
                    <span class="float-right">
                        <a href="<?= base_url('rekam_medis') ?>" title="Kembali">
                            <i class="icon-arrow-left"></i>
                        </a>
                    </span>
                </h3>

                <!-- Grid 2 kolom: identitas (kiri) dan riwayat (kanan) -->
                <div class="row">
                    <!-- Kolom Kiri -->
                    <div class="col-lg-3 col-md-4 mb-3">
                        <div class="card p-3">
                            <h5 class="mb-3">Identitas</h5>
                            <div class="mb-2">
                                <div class="text-primary">Nama</div>
                                <p class="mb-2"><?= $view_rekammedis['nama']; ?> (<?= $view_rekammedis['gender']; ?>)</p>
                            </div>
                            <div class="mb-2">
                                <div class="text-primary">NIK</div>
                                <p class="mb-2"><?= $view_rekammedis['nik']; ?></p>
                            </div>
                            <div class="mb-2">
                                <div class="text-primary">Tanggal Lahir</div>
                                <p class="mb-2"><?= $tgl_lahir; ?></p>
                            </div>
                            <div class="mb-2">
                                <div class="text-primary">Usia</div>
                                <p class="mb-2"><?= $usia; ?> Tahun</p>
                            </div>
                            <div class="mb-2">
                                <div class="text-primary">Alamat</div>
                                <p class="mb-0">alamat</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="col-lg-9 col-md-8 mb-3">
                        <div class="card p-3">
                            <h5 class="mb-3">Riwayat Pemeriksaan</h5>

                            <!-- Contoh looping data riwayat -->
                            <div class="pt-1">
                                <!-- Satu record riwayat -->
                                <div class="row pb-2 border-bottom mb-3">
                                    <div class="col-lg-3 text-primary">Tanggal</div>
                                    <div class="col-lg-9"><?= $view_rekammedis['tanggal']; ?></div>
                                </div>

                                <div class="row pb-2 border-bottom mb-3">
                                    <div class="col-lg-3 text-primary">Keluhan</div>
                                    <div class="col-lg-9">
                                        <p class="text-danger mb-1"><?= $view_rekammedis['tekanan_darah']; ?>, <?= $view_rekammedis['berat_badan']; ?>kg</p>
                                        <p class="mb-0"><i><b><?= $view_rekammedis['keluhan']; ?></b></i></p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 text-primary">Hasil Pemeriksaan</div>
                                    <div class="col-lg-9">
                                        Diagnosis ; <?= $view_rekammedis['diagnosis']; ?><br>
                                        Solusi/Tindakan: <?= $view_rekammedis['solusi_tindakan']; ?><br>
                                        Resep Obat: <?= $view_rekammedis['resep_obat']; ?>
                                    </div>
                                </div>
                            </div>
                            <!-- akhir satu record -->
                        </div>
                    </div>
                </div> <!-- end row -->
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>