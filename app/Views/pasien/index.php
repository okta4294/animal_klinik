<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('pasien') ?>"> Pasien</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $title; ?></li>
                </ol>
            </nav>
            <div class="match-height">
                <h3 class="mb-2">
                    Pasien
                    <span class="float-right">
                        <a href="<?php echo base_url('pasien/tambah') ?>" title="Tambah"><i class="icon-plus"></i></a>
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
                                            <th class="border-top-0">NIK</th>
                                            <th class="border-top-0">Nama</th>
                                            <th class="border-top-0">L/P</th>
                                            <th class="border-top-0">Tanggal Lahir</th>
                                            <th class="border-top-0">Alamat</th>
                                            <th class="border-top-0">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pasien as $p) { ?>
                                            <tr class="text-center">
                                                <td>
                                                    <img src="<?= base_url('uploads/' . $p['foto']) ?>"
                                                        alt="Foto"
                                                        style="width:50px;height:50px;object-fit:cover;">
                                                </td>
                                                <td><?= $p['nik']; ?></td>
                                                <td><?= $p['nama']; ?></td>
                                                <td>
                                                    <?php echo ($p === 'L') ? 'Laki-laki' : 'Perempuan'; ?>
                                                <td><?= $p['tgl_lahir']; ?></td>
                                                <td><?= $p['alamat']; ?></td>
                                                <td>
                                                    <a href="<?php echo base_url('pasien/edit/' . $p['nik']) ?>" title="edit"><i class="icon-pencil"></i>
                                                    </a>
                                                    <a href="<?= base_url('pasien/hapus/' . $p['nik']) ?>"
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