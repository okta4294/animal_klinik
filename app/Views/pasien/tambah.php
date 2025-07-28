<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('pasien') ?>">Pasien</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $title; ?></li>
                </ol>
            </nav>

            <!-- konten -->
            <div class="match-height">
                <h3 class="mb-2">
                    Tambah Pasien
                    <span class="float-right">
                        <a href="<?= base_url('pasien') ?>" title="Kembali"><i class="icon-arrow-left"></i></a>
                    </span>
                </h3>

                <section class="card">
                    <!-- formulir pasien -->
                    <div class="col-12">
                        <form class="form-horizontal row" action="<?= base_url('pasien/simpan') ?>" method="post" enctype="multipart/form-data">
                            <div class="col-md-8">
                                <!-- Baris NIK dan Nama -->
                                <div class="row">
                                    <div class="col-md-5">
                                        <label class="pt-1">NIK</label>
                                        <input type="text" class="form-control" name="nik" placeholder="NIK (hanya angka)" required>
                                    </div>
                                    <div class="col-md-7">
                                        <label class="pt-1">Nama</label>
                                        <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                                    </div>
                                </div>

                                <!-- Baris Tanggal Lahir dan Gender -->
                                <div class="row mt-2">
                                    <div class="col-md-4">
                                        <label class="pt-1">Tanggal Lahir</label>
                                        <input type="date" class="form-control" name="tgl_lahir" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="pt-1">Jenis Kelamin</label>
                                        <select class="form-control" name="gender" required style="height:46px">
                                            <option value="">--pilih gender--</option>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="pt-1">Foto</label>
                                        <input type="file" class="form-control" name="foto">
                                    </div>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="col-md-4 mt-2">
                                <label class="pt-1">Alamat</label>
                                <textarea class="form-control" name="alamat" placeholder="Tuliskan alamat lengkap sesuai KTP" rows="5" required></textarea>
                            </div>

                            <!-- Catatan dan Tombol -->
                            <div class="col-sm-12 mt-3">
                                <div class="row">
                                    <div class="col-sm-9 pt-1 text-danger">
                                        <u>Catatan:</u>
                                        <i>
                                            Pastikan NIK dan Tanggal Lahir sesuai kartu identitas.
                                            Format foto yang diizinkan hanya <b>.jpg</b>.
                                        </i>
                                    </div>
                                    <div class="col-sm-3 text-right">
                                        <button type="submit" class="btn-gradient-primary my-1">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- formulir pasien -->
                </section>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>