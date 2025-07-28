<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('rekam_medis') ?>"> Rekam Medis</a></li>
                </ol>
            </nav>
            <!-- konten -->
            <div class="match-height">
                <h3 class="mb-2">Rekam Medis</h3>
                <section class="card">
                    <div class="xcard-content">
                        <div class="xcard-body">
                            <!-- data rekam-medis-->
                            <div class="table-responsive">
                                <table class="table table-hovertable-xl mb-0">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="border-top-0">Tanggal</th>
                                            <th class="border-top-0">Pasien</th>
                                            <th class="border-top-0">Keluhan</th>
                                            <th class="border-top-0">Diagnosis</th>
                                            <th class="border-top-0">Tindakan</th>
                                            <th class="border-top-0">Resep</th>
                                            <th class="border-top-0">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($view_rekammedis as $view) : ?>

                                            <?php
                                            if ($view['diagnosis'] === '') {
                                                $warna = 'warning';
                                                $label = 'Menunggu';
                                                $ikon = 'pencil';
                                                $title = 'Edit';
                                                $link = base_url('rekam_medis/edit/' . $view['id_kunjungan']);
                                            } else {
                                                $warna = 'success';
                                                $label = 'Selesai';
                                                $ikon = 'info';
                                                $title = 'Detail';
                                                $link = base_url('rekam_medis/detail/' . $view['id_kunjungan']);
                                            };
                                            ?>

                                            <tr>
                                                <?php
                                                $tanggal = date('d-m-Y', strtotime($view['tanggal']));
                                                ?>
                                                <td class="text-center"><?= $tanggal; ?></td>
                                                <td>
                                                    <br>
                                                    <b>
                                                        <!-- nama -->
                                                        <?= $view['nama']; ?>
                                                        <!-- gender -->
                                                        (<?= $view['gender']; ?>)
                                                    </b><br>
                                                </td>
                                                <td>
                                                    <?php
                                                    $lahir = new DateTime($view['tgl_lahir']);
                                                    $sekarang = new DateTime();
                                                    $umur = $sekarang->diff($lahir)->y;
                                                    ?>
                                                    <span class="badge badge-info"><?= $umur ?>th</span>
                                                    <span class="badgebadge-danger"><?= $view['tekanan_darah']; ?></span>
                                                    <span class="badge badge-warning"><?= $view['berat_badan']; ?></span>
                                                    <p class="mt-1 mb-0"><i><b><?= $view['keluhan']; ?></b></i></p>
                                                </td>
                                                <td><?= $view['diagnosis']; ?></td>
                                                <td><?= $view['solusi_tindakan']; ?></td>
                                                <td><?= $view['resep_obat']; ?></td>
                                                <td class="text-center">
                                                    <a href="<?= $link ?>" title="<?= $title ?>"><i class="icon-<?= $ikon ?>"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- data rekam-medis-->
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>