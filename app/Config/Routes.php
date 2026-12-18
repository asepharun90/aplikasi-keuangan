<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =====================================================
// KONFIGURASI ROUTES
// =====================================================

$routes->setDefaultNamespace('App\Controllers');

$routes->setDefaultController('Dashboard');

$routes->setDefaultMethod('index');

$routes->setTranslateURIDashes(false);

$routes->set404Override();

$routes->setAutoRoute(false);


// =====================================================
// 1. DASHBOARD
// =====================================================

$routes->get('/', 'Dashboard::index');

$routes->get('dashboard', 'Dashboard::index');


// =====================================================
// 2. DATA JENIS
// =====================================================

$routes->group('jenis', static function ($routes) {

    // Menampilkan data jenis
    $routes->get('/', 'Jenis::index');

    // Menambah jenis
    $routes->post('simpan', 'Jenis::simpan');

    // Mengubah jenis
    $routes->post('ubah/(:num)', 'Jenis::ubah/$1');

    // Menghapus jenis
    $routes->post('hapus/(:num)', 'Jenis::hapus/$1');

});


// =====================================================
// 3. DATA PEMASUKAN
// =====================================================

$routes->group('pemasukan', static function ($routes) {

    // Menampilkan data pemasukan
    $routes->get('/', 'Pemasukan::index');

    // Menambah pemasukan
    $routes->post('simpan', 'Pemasukan::simpan');

    // Mengubah pemasukan
    $routes->post('ubah/(:num)', 'Pemasukan::ubah/$1');

    // Menghapus pemasukan
    $routes->post('hapus/(:num)', 'Pemasukan::hapus/$1');

});


// =====================================================
// 4. DATA PENGELUARAN
// =====================================================

$routes->group('pengeluaran', static function ($routes) {

    // Menampilkan data pengeluaran
    $routes->get('/', 'Pengeluaran::index');

    // Menambah pengeluaran
    $routes->post('simpan', 'Pengeluaran::simpan');

    // Mengubah pengeluaran
    $routes->post('ubah/(:num)', 'Pengeluaran::ubah/$1');

    // Menghapus pengeluaran
    $routes->post('hapus/(:num)', 'Pengeluaran::hapus/$1');

});


// =====================================================
// 5. LAPORAN KEUANGAN
// =====================================================

$routes->get(
    'laporan/keuangan',
    'Laporan::keuangan'
);


$routes->get('laporan/cetak/keuangan', 'Laporan::cetakKeuangan');
$routes->get('laporan/cetak/pemasukan', 'Laporan::cetakPemasukan');
$routes->get('laporan/cetak/pengeluaran', 'Laporan::cetakPengeluaran');



// =====================================================
// 6. LAPORAN PEMASUKAN
// =====================================================

$routes->get(
    'laporan/pemasukan',
    'Laporan::pemasukan'
);


// =====================================================
// 7. LAPORAN PENGELUARAN
// =====================================================

$routes->get(
    'laporan/pengeluaran',
    'Laporan::pengeluaran'
);


// =====================================================
// 8. HALAMAN CETAK LAPORAN
// =====================================================

// Cetak laporan keuangan
$routes->get(
    'laporan/cetak/keuangan',
    'Laporan::cetakKeuangan'
);

// Cetak laporan pemasukan
$routes->get(
    'laporan/cetak/pemasukan',
    'Laporan::cetakPemasukan'
);

// Cetak laporan pengeluaran
$routes->get(
    'laporan/cetak/pengeluaran',
    'Laporan::cetakPengeluaran'
);
