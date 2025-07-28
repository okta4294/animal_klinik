<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('pengguna') ?>"> Pengguna</a></li>
                </ol>
            </nav>
            <div class="match-height">
                <h3 class="mb-2">
                    Pengguna
                    <span class="float-right">
                        <a href="<?= base_url('pengguna/tambah') ?>" title="Tambah"><i class="icon-plus"></i></a>
                    </span>
                </h3>
                <section class="card">
                    <div class="xcard-content">
                        <div class="xcard-body">
                            <!-- tabel data pasien-->
                            <div class="table-responsive">
                                <table class="table table-hovertable-xl mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="border-top-0">Foto</th>
                                            <th class="border-top-0">Username</th>
                                            <th class="border-top-0">Nama</th>
                                            <th class="border-top-0">Level</th>
                                            <th class="border-top-0">Status</th>
                                            <th class="border-top-0">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pengguna as $p) { ?>
                                            <tr class="text-center">
                                                <td>
                                                    <img src="<?= base_url('uploads/' . $p['foto']) ?>"
                                                        alt="Foto"
                                                        style="width:50px;height:50px;object-fit:cover;">
                                                </td>
                                                <td><?= $p['username']; ?></td>
                                                <td><?= $p['nama']; ?></td>
                                                <td>
                                                    <?php if ($p['level'] == 1) {
                                                        echo "Petugas";
                                                    } else if ($p['level'] == 2) {
                                                        echo "Dokter";
                                                    } else if ($p['level'] == 9) {
                                                        echo "Admin";
                                                    } else {
                                                        echo "Lainnya";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php echo ($p['status'] == 'Y') ? 'Aktif' : 'Tidak Aktif'; ?>
                                                </td>
                                                <td>
                                                    <a href="<?php echo base_url('pengguna/edit/' . $p['username']) ?>" title="Edit"><i class="icon-pencil"></i>
                                                    </a>
                                                    <a href="<?= base_url('pengguna/hapus/' . $p['username']) ?>"
                                                        title="Hapus"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data pasien ini?');">
                                                        <i class="icon-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- tabel data pasien-->
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
</div>

<?= $this->endSection() ?>