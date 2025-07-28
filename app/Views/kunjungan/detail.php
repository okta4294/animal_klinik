<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('kunjungan') ?>">Kunjungan</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $title; ?></li>
                </ol>
            </nav>

            <div class="match-height">
                <h3 class="mb-2">
                    Detail Kunjungan
                    <span class="float-right">
                        <a href="<?= base_url('kunjungan') ?>" title="Kembali"><i class="icon-arrow-left"></i></a>
                    </span>
                </h3>

                <!-- detail kunjungan -->
                <div class="row p-0">
                    <!-- Card kiri -->
                    <div class="col-md-6">
                        <div class="card p-2">
                            <h5>Identitas & Keluhan</h5>

                            <div class="row pt-1">
                                <div class="col-sm-4 text-primary">Identitas</div>
                                <div class="col-sm-8">
                                    <?= $view_rekammedis['nama']; ?><br>
                                    <?= $view_rekammedis['nik']; ?><br>
                                    <?= $tgl_lahir; ?>, <?= $usia; ?>th<br>
                                </div>
                            </div>

                            <div class="row pt-1">
                                <div class="col-sm-4 text-primary">Darah/Berat</div>
                                <div class="col-sm-8">
                                    <?= $view_rekammedis['tekanan_darah']; ?>, <?= $view_rekammedis['berat_badan']; ?>
                                </div>
                            </div>

                            <div class="row pt-1">
                                <div class="col-sm-4 text-primary">Keluhan</div>
                                <div class="col-sm-8">
                                    <?= $view_rekammedis['keluhan']; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card kanan -->
                    <div class="col-md-6">
                        <div class="card p-2">
                            <h5>Hasil Pemeriksaan</h5>

                            <div class="row pt-1">
                                <div class="col-sm-4 text-success">Tanggal</div>
                                <div class="col-sm-8"><?= $view_rekammedis['tanggal']; ?></div>
                            </div>

                            <div class="row pt-1">
                                <div class="col-sm-4 text-success">Diagnosis</div>
                                <div class="col-sm-8"><?= $view_rekammedis['diagnosis']; ?></div>
                            </div>

                            <div class="row pt-1">
                                <div class="col-sm-4 text-success">Solusi/Tindakan</div>
                                <div class="col-sm-8"><?= $view_rekammedis['solusi_tindakan']; ?></div>
                            </div>

                            <div class="row pt-1">
                                <div class="col-sm-4 text-success">Resep Obat</div>
                                <div class="col-sm-8"><?= $view_rekammedis['resep_obat']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end detail kunjungan -->
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>