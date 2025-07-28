<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>">Home</a></li>
                </ol>
            </nav>

            <!-- Welcome Section -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card bg-primary text-white shadow-sm mb-3">
                        <div class="card-body d-flex align-items-center">
                            <div class="mr-3">
                                <i class="ft-heart" style="font-size:40px;"></i>
                            </div>
                            <div>
                                <h4 class="mb-1 text-white">
                                    Selamat Datang, <?= session()->get('nama') ?>!
                                </h4>
                                <p class="mb-0 text-white" style="font-size: 15px;">
                                    Sistem Informasi Klinik – Pantau Data Pasien, Kunjungan, dan Rekam Medis Secara Cepat dan Tepat.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="row">

                <!-- Card 1: Pasien -->
                <div class="col-xl-4 col-md-6">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="mb-2">
                                <i class="ft-users text-primary" style="font-size:32px;"></i>
                            </div>
                            <h5 class="card-title">Data Pasien</h5>
                            <p class="card-text text-muted">Kelola data pasien yang terdaftar di klinik.</p>
                            <a href="<?= base_url('pasien') ?>" class="btn btn-outline-primary btn-sm">Lihat Data</a>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Kunjungan -->
                <div class="col-xl-4 col-md-6">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="mb-2">
                                <i class="ft-activity text-success" style="font-size:32px;"></i>
                            </div>
                            <h5 class="card-title">Kunjungan</h5>
                            <p class="card-text text-muted">Pantau riwayat kunjungan pasien.</p>
                            <a href="<?= base_url('kunjungan') ?>" class="btn btn-outline-success btn-sm">Lihat Data</a>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Rekam Medis -->
                <div class="col-xl-4 col-md-6">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <div class="mb-2">
                                <i class="ft-file-text text-danger" style="font-size:32px;"></i>
                            </div>
                            <h5 class="card-title">Rekam Medis</h5>
                            <p class="card-text text-muted">Data rekam medis pasien.</p>
                            <a href="<?= base_url('rekam-medis') ?>" class="btn btn-outline-danger btn-sm">Lihat Data</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>