<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('/') ?>"> Pasien</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $title; ?></li>
                </ol>
            </nav>
            <!-- konten -->
            <div class="match-height">
                <h3 class="mb-2">
                    Kunjungan
                    <span class="float-right">
                        <a href="<?php echo base_url('kunjungan/tambah') ?>" title="Tambah"><i class="icon-plus"></i></a>
                    </span>
                </h3>

                <?php if ($sukses = session()->getFlashdata('sukses')): ?>
                    <div class="alert alert-success">
                        <?= esc($sukses) ?>
                    </div>
                <?php endif; ?>

                <section class="card">
                    <div class="xcard-content">
                        <div class="xcard-body">
                            <!-- data kunjungan-->
                            <div class="table-responsive">
                                <table class="table table-hovertable-xl mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="border-top-0">Tanggal</th>
                                            <th class="border-top-0">Pasien</th>
                                            <th class="border-top-0">Keluhan</th>
                                            <th class="border-top-0">Status</th>
                                            <th class="border-top-0">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                        <?php foreach ($view_rekammedis as $view) { ?>

                                            <?php
                                            if ($view['diagnosis'] === '') {
                                                $warna = 'warning';
                                                $label = 'Menunggu';
                                                $ikon = 'pencil';
                                                $title = 'Edit';
                                                $link = base_url('kunjungan/edit/' . $view['id_kunjungan']);
                                            } else {
                                                $warna = 'success';
                                                $label = 'Selesai';
                                                $ikon = 'info';
                                                $title = 'Detail';
                                                $link = base_url('kunjungan/detail/' . $view['id_kunjungan']);
                                            };
                                            ?>

                                            <tr class="text-center">
                                                <?php
                                                $tanggal = date('d-m-Y', strtotime($view['tanggal']));
                                                ?>
                                                <td class="text-center"><?= $tanggal; ?></td>
                                                <td class="text-left">
                                                    <?= $view['nik']; ?>
                                                    <br>
                                                    <b><?= $view['nama']; ?> (<?= $view['gender']; ?>)</b>
                                                    <br>
                                                    <?php
                                                    $lahir = new DateTime($view['tgl_lahir']);
                                                    $sekarang = new DateTime();
                                                    $umur = $sekarang->diff($lahir)->y;
                                                    ?>
                                                    <?= $umur ?>th
                                                </td>
                                                <td class="text-start">
                                                    <span class="badge bg-danger me-1"><?= $view['tekanan_darah']; ?></span>
                                                    <span class="badge bg-primary "><?= $view['berat_badan']; ?></span>
                                                    <p class="mt-2 mb-0 text-muted fst-italic"><?= $view['keluhan']; ?></p>
                                                </td>
                                                <td>
                                                    <span class="btn btn-sm btn-<?php echo $warna ?>">
                                                        <?= $label; ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <a href="<?= $link ?>" title="<?= $title ?>"><i class="icon-<?= $ikon ?>"></i></a>
                                                    <a href="<?= base_url('kunjungan/hapus/' . $view['id_kunjungan']) ?>"
                                                        title="Hapus"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                        <i class="icon-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php }; ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- data kunjungan-->
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>