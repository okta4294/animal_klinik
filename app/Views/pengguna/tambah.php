<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('pengguna') ?>">Pengguna</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $title; ?></li>
                </ol>
            </nav>

            <!-- konten -->
            <div class="match-height">
                <h3 class="mb-2">
                    Tambah Pengguna
                    <span class="float-right">
                        <a href="<?= base_url('pengguna') ?>" title="Kembali"><i class="icon-arrow-left"></i></a>
                    </span>
                </h3>

                <section class="card">
                    <!-- formulir pengguna -->
                    <div class="col-12">
                        <form class="form-horizontal row" action="<?= base_url('pengguna/simpan') ?>" method="post" enctype="multipart/form-data">
                            <div class="col-md-12">

                                <div class="row">
                                    <div class="col-md-2">
                                        <label class="pt-1">Username</label>
                                        <input type="text" class="form-control" name="username" placeholder="Huruf kecil semua" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="pt-1">Nama</label>
                                        <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="pt-1">Level</label>
                                        <select class="form-control" name="level" required style="height:46px">
                                            <option value="">--pilih level--</option>
                                            <option value="1">Petugas</option>
                                            <option value="2">Dokter</option>
                                            <option value="9">Admin</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="pt-1">Foto</label>
                                        <input type="file" class="form-control" name="foto" required>
                                    </div>
                                </div>

                                <div class="row pt-3">
                                    <div class="col-md-9 pb-2 text-danger">
                                        <p>
                                            Pastikan <b>username</b> tidak ada yang sama.
                                            Sandi otomatis akan dibuat sama dengan username.
                                            Status pengguna akan langsung aktif setelah data disimpan.
                                            Format foto yang diizinkan hanya <b>.jpg</b>.
                                        </p>
                                    </div>
                                    <div class="col-md-3 text-right">
                                        <button type="submit" class="btn-gradient-primary my-1">Simpan</button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                    <!-- formulir pengguna -->
                </section>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>