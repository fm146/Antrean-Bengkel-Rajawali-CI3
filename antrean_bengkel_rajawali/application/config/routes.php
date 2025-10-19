<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'home';

// Auth
$route['login'] = 'login/index';
$route['login/auth'] = 'login/auth';
$route['logout'] = 'login/logout';
$route['login/logout'] = 'login/logout';

// Dashboard
$route['dashboard'] = 'dashboard/index';

// Kasir - Antrean
$route['kasir/form-antrean'] = 'antrean/form_antrean';
$route['antrean/simpan'] = 'antrean/simpan';
$route['kasir/antrean/daftar'] = 'antrean/index';
$route['antrean/daftar-antrean'] = 'antrean/index';
$route['kasir/antrean'] = 'antrean/index';
$route['daftar-antrean'] = 'antrean/index';
$route['kasir/daftar-antrean'] = 'antrean/index';
$route['kasir/antrean/detail/(:num)'] = 'antrean/detail/$1';
$route['kasir/antrean/proses/(:num)'] = 'antrean/proses/$1';
$route['kasir/antrean/selesai/(:num)'] = 'antrean/selesai/$1';
$route['kasir/antrean/struk/(:num)'] = 'antrean/struk/$1';

// Riwayat servis
$route['kasir/riwayat-servis'] = 'antrean/riwayat_servis';
$route['kasir/antrean/detail-riwayat-servis/(:num)'] = 'antrean/detail_riwayat_servis/$1';

// Transaksi
$route['transaksi'] = 'transaksi/index';
$route['transaksi/bayar/(:num)'] = 'transaksi/bayar/$1';
$route['transaksi/simpan'] = 'transaksi/simpan';
$route['transaksi/cetak/(:num)'] = 'transaksi/cetak/$1';
$route['transaksi/form/(:num)'] = 'transaksi/formTransaksi/$1';
$route['transaksi/belum-bayar'] = 'transaksi/belum_bayar';
$route['transaksi/sudah-bayar'] = 'transaksi/sudah_bayar';

// Owner - Riwayat Transaksi
$route['owner/transaksi'] = 'owner/transaksi/riwayat';
$route['owner/transaksi/detail/(:num)'] = 'owner/transaksi/detail/$1';
$route['owner/transaksi/cetak-pdf'] = 'owner/transaksi/cetakPdf';
$route['owner/transaksi/export-excel'] = 'owner/transaksi/exportExcel';

// CRUD Layanan
$route['data-master/layanan'] = 'layanan/index';
$route['data-master/layanan/tambah'] = 'layanan/tambah';
$route['data-master/layanan/simpan'] = 'layanan/simpan';
$route['data-master/layanan/edit/(:num)'] = 'layanan/edit/$1';
$route['data-master/layanan/update/(:num)'] = 'layanan/update/$1';
$route['data-master/layanan/hapus/(:num)'] = 'layanan/hapus/$1';

// CRUD Jenis Motor
$route['data-master/jenis-motor'] = 'JenisMotor/index';
$route['data-master/jenis-motor/tambah'] = 'JenisMotor/tambah';
$route['data-master/jenis-motor/simpan'] = 'JenisMotor/simpan';
$route['data-master/jenis-motor/edit/(:num)'] = 'JenisMotor/edit/$1';
$route['data-master/jenis-motor/update/(:num)'] = 'JenisMotor/update/$1';
$route['data-master/jenis-motor/hapus/(:num)'] = 'JenisMotor/hapus/$1';

// CRUD Sparepart
$route['data-master/sparepart'] = 'Sparepart/index';
$route['data-master/sparepart/tambah'] = 'Sparepart/tambah';
$route['data-master/sparepart/simpan'] = 'Sparepart/simpan';
$route['data-master/sparepart/edit/(:num)'] = 'Sparepart/edit/$1';
$route['data-master/sparepart/update/(:num)'] = 'Sparepart/update/$1';
$route['data-master/sparepart/hapus/(:num)'] = 'Sparepart/hapus/$1';

// CRUD Teknisi
$route['data-master/teknisi'] = 'Teknisi/index';
$route['data-master/teknisi/tambah'] = 'Teknisi/tambah';
$route['data-master/teknisi/simpan'] = 'Teknisi/simpan';
$route['data-master/teknisi/edit/(:num)'] = 'Teknisi/edit/$1';
$route['data-master/teknisi/update/(:num)'] = 'Teknisi/update/$1';
$route['data-master/teknisi/hapus/(:num)'] = 'Teknisi/hapus/$1';

// CRUD User
$route['data-master/user'] = 'User/index';
$route['data-master/user/tambah'] = 'User/tambah';
$route['data-master/user/simpan'] = 'User/simpan';
$route['data-master/user/edit/(:num)'] = 'User/edit/$1';
$route['data-master/user/update/(:num)'] = 'User/update/$1';
$route['data-master/user/hapus/(:num)'] = 'User/hapus/$1';

$route['owner/riwayat'] = 'Riwayat/index';
$route['owner/riwayat/detail/(:num)'] = 'Riwayat/detail/$1';
$route['owner/riwayat/cetak/(:num)'] = 'riwayat/cetak/$1';
$route['owner/transaksi'] = 'owner/transaksi';
$route['owner/transaksi/laporan'] = 'owner/transaksi/laporan';
$route['owner/laporan/teknisi'] = 'owner/transaksi/laporan_teknisi';
$route['laporan/servis-teknisi'] = 'owner/transaksi/laporan_teknisi';
$route['laporan/penggunaan-sparepart'] = 'Laporan/penggunaan_sparepart';
$route['laporan/penggunaan-sparepart-pdf'] = 'Laporan/penggunaan_sparepart_pdf';
$route['laporan/penggunaan-sparepart-excel'] = 'Laporan/penggunaan_sparepart_excel';


$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;
