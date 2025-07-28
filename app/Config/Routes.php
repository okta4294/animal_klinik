<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::index');
$routes->post('login', 'Login::proses');
$routes->get('logout', 'Login::logout');

$routes->get('home', 'Home::index');

$routes->get('pasien', 'Pasien::index');                 // Tampil semua pasien
$routes->get('pasien/tambah', 'Pasien::tambah');         // Form tambah
$routes->post('pasien/simpan', 'Pasien::simpan');          // Simpan data baru
$routes->get('pasien/edit/(:num)', 'Pasien::edit/$1');   // Form edit
$routes->post('pasien/update/(:num)', 'Pasien::update/$1'); // Update data
$routes->get('pasien/hapus/(:num)', 'Pasien::hapus/$1');  // Hapus data

$routes->get('kunjungan', 'Kunjungan::index');
$routes->get('kunjungan/detail/(:num)', 'Kunjungan::detail/$1');
$routes->get('kunjungan/tambah', 'Kunjungan::tambah');         // Form tambah
$routes->post('kunjungan/simpan', 'Kunjungan::simpan');          // Simpan data baru
$routes->get('kunjungan/edit/(:num)', 'Kunjungan::edit/$1');   // Form edit
$routes->post('kunjungan/update/(:num)', 'Kunjungan::update/$1'); // Update data
$routes->get('kunjungan/hapus/(:num)', 'Kunjungan::hapus/$1');  // Hapus data

$routes->get('rekam_medis', 'RekamMedis::index');
$routes->get('rekam_medis/detail/(:num)', 'RekamMedis::detail/$1');
$routes->get('pasien/hapus/(:num)', 'RekamMedis::hapus/$1');  // Hapus data

$routes->get('pengguna', 'Pengguna::index');                 // Tampil semua pengguna
$routes->get('pengguna/tambah', 'Pengguna::tambah');         // Form tambah
$routes->post('pengguna/simpan', 'Pengguna::simpan');          // Simpan data baru
$routes->get('pengguna/edit/(:any)', 'Pengguna::edit/$1');   // Form edit
$routes->post('pengguna/update/(:any)', 'Pengguna::update/$1'); // Update data
$routes->get('pengguna/hapus/(:any)', 'Pengguna::hapus/$1');  // Hapus data
