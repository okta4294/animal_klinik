<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('kunjungan') ?>">Kunjungan</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $title; ?></li>
                </ol>
            </nav>

            <!-- Konten -->
            <div class="match-height">
                <h3 class="mb-2">
                    Edit Kunjungan
                    <span class="float-right">
                        <a href="<?= base_url('kunjungan') ?>" title="Kembali">
                            <i class="icon-arrow-left"></i>
                        </a>
                    </span>
                </h3>

                <section class="card p-3">
                    <?php $errors = session()->getFlashdata('errors'); ?>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif ?>

                    <!-- Formulir Edit Kunjungan -->
                    <form class="form-horizontal"
                        action="<?= base_url('kunjungan/update/' . $kunjungan['id_kunjungan']) ?>"
                        method="post">
                        <?= csrf_field() ?>

                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <label for="nik" class="pt-1">Pasien</label>
                                    <select name="nik" id="nik" class="form-control" required>
                                        <option value="">--pilih pasien--</option>
                                        <?php foreach ($pasien as $p): ?>
                                            <option value="<?= $p['nik']; ?>"
                                                <?= (old('nik', $kunjungan['nik']) == $p['nik']) ? 'selected' : '' ?>>
                                                <?= $p['nama']; ?> / <?= $p['nik']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <label for="tanggal" class="pt-1">Tanggal</label>
                                        <input type="date" class="form-control"
                                            name="tanggal" id="tanggal"
                                            value="<?= old('tanggal', $kunjungan['tanggal']) ?>">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label for="tekanan_darah" class="pt-1">Tekanan Darah</label>
                                        <input type="text" class="form-control"
                                            name="tekanan_darah" id="tekanan_darah"
                                            value="<?= old('tekanan_darah', $kunjungan['tekanan_darah']) ?>"
                                            placeholder="Sis/Dias">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label for="berat_badan" class="pt-1">Berat Badan</label>
                                        <input type="text" class="form-control"
                                            name="berat_badan" id="berat_badan"
                                            value="<?= old('berat_badan', $kunjungan['berat_badan']) ?>"
                                            placeholder="Tanpa satuan">
                                    </div>
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <label for="keluhan" class="pt-1">Keluhan</label>
                                    <textarea class="form-control"
                                        name="keluhan" id="keluhan" rows="6"
                                        placeholder="Tuliskan keluhan selengkap-lengkapnya untuk menghindari kesalahan diagnosis"><?= old('keluhan', $kunjungan['keluhan']) ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol -->
                        <div class="text-right">
                            <button type="submit" class="btn btn-gradient-primary my-1">Update</button>
                        </div>
                    </form>
                    <!-- End Formulir Kunjungan -->
                </section>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>