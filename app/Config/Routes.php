<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ─── Auth Web ─────────────────────────────────────────────────────────────────
$routes->get('/', 'AuthController::login');
$routes->get('auth/login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::doLogin');
$routes->get('auth/logout', 'AuthController::logout');

// ─── Admin Web (dilindungi session AuthFilter) ────────────────────────────────
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    // Dashboard
    $routes->get('/', 'Admin::index');
    $routes->get('dashboard', 'Admin::index');
    $routes->get('live-stats', 'Admin::getLiveStats');

    // Data Guru
    $routes->get('data-guru', 'Admin::dataGuru');
    $routes->post('data-guru/simpan', 'Admin::simpanGuru');
    $routes->post('data-guru/update/(:num)', 'Admin::updateGuru/$1');
    $routes->get('data-guru/hapus/(:num)', 'Admin::hapusGuru/$1');

    // Rekap Absensi
    $routes->get('data-absen', 'Admin::dataAbsen');
    $routes->get('detail-absen/(:num)', 'Admin::detailAbsen/$1');
    $routes->post('data-absen/update-status', 'Admin::updateStatusAbsen');
    $routes->post('data-absen/simpan', 'Admin::simpanAbsen');
    $routes->get('data-absen/hapus/(:num)', 'Admin::hapusAbsen/$1');

    // Rekap dan Laporan
    $routes->get('rekap-laporan', 'Admin::rekapLaporan');

    // Pengaturan Lokasi
    $routes->get('pengaturan-lokasi', 'Admin::pengaturanLokasi');
    $routes->post('pengaturan-lokasi/simpan', 'Admin::simpanLokasi');

    // Pengguna (Form Registrasi)
    $routes->get('pengguna', 'Admin::pengguna');
    $routes->post('pengguna/simpan', 'Admin::simpanPengguna');
});

// ─── Guru Web (dilindungi session AuthFilter) ─────────────────────────────────
$routes->group('guru', ['filter' => 'auth:guru'], function ($routes) {
    $routes->get('/', 'Guru::index');
    $routes->post('absen-masuk', 'Guru::absenMasuk');
    $routes->post('absen-keluar', 'Guru::absenKeluar');
    $routes->post('ubah-password', 'Guru::ubahPassword');
    $routes->post('edit-profil', 'Guru::editProfil');
});