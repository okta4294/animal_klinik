-- Adminer 4.8.1 MySQL 8.0.30 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `kunjungan`;
CREATE TABLE `kunjungan` (
  `id_kunjungan` int NOT NULL AUTO_INCREMENT COMMENT 'PK',
  `nik` varchar(16) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'FK dari tabel pasien',
  `tanggal` date NOT NULL COMMENT 'tanggal kunjungan',
  `tekanan_darah` varchar(10) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Berapa/berapa',
  `berat_badan` decimal(3,0) NOT NULL COMMENT 'Berat badan',
  `keluhan` text COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Keluhan pasien',
  `diagnosis` text COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Hasil diagnosis dokter',
  `solusi_tindakan` text COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Tindakan yang dilakukan ',
  `resep_obat` text COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Resep obat dari dokter',
  PRIMARY KEY (`id_kunjungan`),
  KEY `nik_tanggal` (`nik`,`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kunjungan` (`id_kunjungan`, `nik`, `tanggal`, `tekanan_darah`, `berat_badan`, `keluhan`, `diagnosis`, `solusi_tindakan`, `resep_obat`) VALUES
(1,	'11111',	'2025-12-10',	'150/100',	64,	'Tenggorokan sakit, batuk, demam, badan menggigil, kepala pusing, hidung tersumbat',	'Flu biasa',	'Disarankan istirahat dan minum obat flu',	'Obat flu 3x1'),
(2,	'22222',	'2025-03-26',	'110/90',	48,	'Mual dan Pusing',	'Vertigo',	'Sebaiknya istirahat dan jangan telat makan setelah itu habis makan wajib minum obat',	'Obat Vertigo dan Vitamin '),
(8,	'22222',	'2025-07-31',	'100/80',	72,	'Sakit Pinggang Belakang',	'',	'',	'');

DROP TABLE IF EXISTS `pasien`;
CREATE TABLE `pasien` (
  `nik` varchar(16) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'PK ',
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'nama lengkap pasien',
  `gender` enum('L','P') COLLATE utf8mb4_general_ci NOT NULL COMMENT 'L = Laki-laki dan P = Perempuan',
  `tgl_lahir` date NOT NULL COMMENT 'tanggal lahir',
  `foto` varchar(100) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'link foto',
  `alamat` varchar(200) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'alamat lengkap pasien',
  PRIMARY KEY (`nik`),
  KEY `nik_nama` (`nik`,`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pasien` (`nik`, `nama`, `gender`, `tgl_lahir`, `foto`, `alamat`) VALUES
('11111',	'Angela Wati',	'P',	'2000-01-01',	'1753692010_426768b5f5be3924ab13.png',	'Jl. Kalteng No.01'),
('22222',	'Henky Sucipto',	'L',	'2002-02-22',	'1753692023_de4ed7ea762fbb1a0088.png',	'Jl. Jakarta No.02'),
('33333',	'Utuh Sugiono',	'L',	'2004-03-23',	'1753692035_61ac1cf738d73bf9f30f.png',	'Jl. Jawa No.03');

DROP TABLE IF EXISTS `pengguna`;
CREATE TABLE `pengguna` (
  `username` varchar(20) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Username Pengguna',
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'password hash',
  `nama` varchar(40) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'nama pengguna',
  `foto` varchar(100) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'foto pengguna',
  `level` enum('1','2','9') COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1' COMMENT '1=Petugas, 2=Dokter, 9=Admin',
  `status` enum('Y','T') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Y' COMMENT 'Y = Akun Aktif, T = Akun Tidak Aktif',
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pengguna` (`username`, `password`, `nama`, `foto`, `level`, `status`) VALUES
('admin',	'$2y$10$ZPmt5269LVDbilgtPiKtGeQgoED4D8leCYmhLBCClH6igIi8xb7cy',	'Admin',	'admin.jpg',	'9',	'Y'),
('dokter',	'$2y$10$vVVpztB9En1m7ez2eJ/xCe/V22R6jr/p7OIHk2VCgmlW4020b9NDm',	'dr.Budi Sudarsono',	'budi.jpg',	'2',	'Y'),
('petugas',	'$2y$10$b.0AyvOUVFaieztirA1FRugNFB0.MSPAiTC2Vnin/7Vo.n9O4A4s2',	'Amirudin',	'petugas.jpg',	'1',	'Y');

DROP VIEW IF EXISTS `view_rekammedis`;
CREATE TABLE `view_rekammedis` (`id_kunjungan` int, `nik` varchar(16), `nama` varchar(100), `gender` enum('L','P'), `tgl_lahir` date, `foto` varchar(100), `tanggal` date, `tekanan_darah` varchar(10), `berat_badan` decimal(3,0), `keluhan` text, `diagnosis` text, `solusi_tindakan` text, `resep_obat` text);


DROP TABLE IF EXISTS `view_rekammedis`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `view_rekammedis` AS select `k`.`id_kunjungan` AS `id_kunjungan`,`k`.`nik` AS `nik`,`p`.`nama` AS `nama`,`p`.`gender` AS `gender`,`p`.`tgl_lahir` AS `tgl_lahir`,`p`.`foto` AS `foto`,`k`.`tanggal` AS `tanggal`,`k`.`tekanan_darah` AS `tekanan_darah`,`k`.`berat_badan` AS `berat_badan`,`k`.`keluhan` AS `keluhan`,`k`.`diagnosis` AS `diagnosis`,`k`.`solusi_tindakan` AS `solusi_tindakan`,`k`.`resep_obat` AS `resep_obat` from (`kunjungan` `k` join `pasien` `p`) where (`k`.`nik` = `p`.`nik`);

-- 2025-07-28 12:17:52
