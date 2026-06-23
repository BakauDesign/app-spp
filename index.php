<?php

// Memuat autoload dari Composer agar semua class terbaca otomatis
require_once __DIR__ . '/vendor/autoload.php';

define('BASE_URL', '/05TPLP003_AchmadJulian/aplikasi-spp');

use App\Router;
use Controller\AuthController;
use Controller\DashboardController;
use Controller\SiswaController;
use Controller\KelasController;
use Controller\SppController;
use Controller\PetugasController;
use Controller\PembayaranController;
use Controller\CekPembayaranController;

// Memuat Namespace Middleware
use Middleware\AuthMiddleware;
use Middleware\RoleAdminMiddleware;
use Middleware\RolePetugasMiddleware;

// =====================================
// 1. Rute Publik (Tanpa Middleware)
// =====================================
Router::add('GET', '/login', AuthController::class, 'login');
Router::add('POST', '/login', AuthController::class, 'login');
Router::add('GET', '/logout', AuthController::class, 'logout');


// =====================================
// 2. Rute Global (Semua yang Login: Admin, Petugas, Siswa)
// =====================================
Router::add('GET', '/', DashboardController::class, 'index', [AuthMiddleware::class]);
Router::add('GET', '/dashboard', DashboardController::class, 'index', [AuthMiddleware::class]);


// =====================================
// 3. Rute Otorisasi Ganda (Admin & Petugas)
// Siswa tidak bisa mencatat transaksi atau menambah data
// =====================================
// -- Data Master: Read (Bisa diakses Admin & Petugas untuk referensi form)
Router::add('GET', '/siswa', SiswaController::class, 'index', [AuthMiddleware::class, RolePetugasMiddleware::class]);
Router::add('GET', '/kelas', KelasController::class, 'index', [AuthMiddleware::class, RolePetugasMiddleware::class]);
Router::add('GET', '/cek-pembayaran', CekPembayaranController::class, 'index', [AuthMiddleware::class, RolePetugasMiddleware::class]);
Router::add('GET', '/petugas', PetugasController::class, 'index', [AuthMiddleware::class, RolePetugasMiddleware::class]);

// -- Transaksi Pembayaran: CRUD (Admin & Petugas)
Router::add('GET', '/pembayaran', PembayaranController::class, 'index', [AuthMiddleware::class, RolePetugasMiddleware::class]);
Router::add('GET', '/pembayaran/tambah', PembayaranController::class, 'tambah', [AuthMiddleware::class, RolePetugasMiddleware::class]);
Router::add('POST', '/pembayaran/tambah', PembayaranController::class, 'tambah', [AuthMiddleware::class, RolePetugasMiddleware::class]);
Router::add('GET', '/pembayaran/edit/([a-zA-Z0-9_]+)', PembayaranController::class, 'edit', [AuthMiddleware::class, RolePetugasMiddleware::class]);
Router::add('POST', '/pembayaran/edit/([a-zA-Z0-9_]+)', PembayaranController::class, 'edit', [AuthMiddleware::class, RolePetugasMiddleware::class]);
Router::add('GET', '/pembayaran/hapus/([a-zA-Z0-9_]+)', PembayaranController::class, 'hapus', [AuthMiddleware::class, RolePetugasMiddleware::class]);


// =====================================
// 4. Rute Otorisasi Mutlak (HANYA ADMIN)
// CRUD Data Master hanya boleh oleh Admin
// =====================================
// CRUD Master Data
Router::add('GET', '/siswa/tambah', SiswaController::class, 'tambah', [AuthMiddleware::class, RoleAdminMiddleware::class]);
Router::add('POST', '/siswa/tambah', SiswaController::class, 'tambah', [AuthMiddleware::class, RoleAdminMiddleware::class]);
Router::add('GET', '/siswa/edit/([a-zA-Z0-9_]+)', SiswaController::class, 'edit', [AuthMiddleware::class, RoleAdminMiddleware::class]);
Router::add('POST', '/siswa/edit/([a-zA-Z0-9_]+)', SiswaController::class, 'edit', [AuthMiddleware::class, RoleAdminMiddleware::class]);
Router::add('GET', '/siswa/hapus/([a-zA-Z0-9_]+)', SiswaController::class, 'hapus', [AuthMiddleware::class, RoleAdminMiddleware::class]);

// Lakukan pola yang sama (Tambahkan RoleAdminMiddleware) untuk Rute Tambah, Edit, Hapus pada KELAS, SPP, dan PETUGAS
// (Format penulisan sama seperti rute siswa di atas)
Router::add('GET', '/kelas/tambah', KelasController::class, 'tambah', [AuthMiddleware::class, RoleAdminMiddleware::class]);
Router::add('POST', '/kelas/tambah', KelasController::class, 'tambah', [AuthMiddleware::class, RoleAdminMiddleware::class]);
Router::add('GET', '/kelas/edit/([a-zA-Z0-9_]+)', KelasController::class, 'edit', [AuthMiddleware::class, RoleAdminMiddleware::class]);
Router::add('POST', '/kelas/edit/([a-zA-Z0-9_]+)', KelasController::class, 'edit', [AuthMiddleware::class, RoleAdminMiddleware::class]);
Router::add('GET', '/kelas/hapus/([a-zA-Z0-9_]+)', KelasController::class, 'hapus', [AuthMiddleware::class, RoleAdminMiddleware::class]);

// Rute untuk Master Data SPP
Router::add('GET', '/spp', SppController::class, 'index');
Router::add('GET', '/spp/tambah', SppController::class, 'tambah');
Router::add('POST', '/spp/tambah', SppController::class, 'tambah');
Router::add('GET', '/spp/edit/([a-zA-Z0-9_]+)', SppController::class, 'edit');
Router::add('POST', '/spp/edit/([a-zA-Z0-9_]+)', SppController::class, 'edit');
Router::add('GET', '/spp/hapus/([a-zA-Z0-9_]+)', SppController::class, 'hapus');

// Rute untuk Master Data Petugas
Router::add('GET', '/petugas', PetugasController::class, 'index');
Router::add('GET', '/petugas/tambah', PetugasController::class, 'tambah');
Router::add('POST', '/petugas/tambah', PetugasController::class, 'tambah');
Router::add('GET', '/petugas/edit/([a-zA-Z0-9_]+)', PetugasController::class, 'edit');
Router::add('POST', '/petugas/edit/([a-zA-Z0-9_]+)', PetugasController::class, 'edit');
Router::add('GET', '/petugas/hapus/([a-zA-Z0-9_]+)', PetugasController::class, 'hapus');

// Rute untuk Halaman Utama / Dashboard
Router::add('GET', '/', DashboardController::class, 'index');
Router::add('GET', '/dashboard', DashboardController::class, 'index');

// Rute untuk Log Cek Pembayaran
Router::add('GET', '/cek-pembayaran', CekPembayaranController::class, 'index');

// FITUR BARU: Export Laporan Excel
Router::add('GET', '/pembayaran/export', PembayaranController::class, 'exportExcel', [AuthMiddleware::class, RolePetugasMiddleware::class]);

// ==========================================
// Eksekusi Router
// ==========================================
// Menjalankan pencocokan URL dan memanggil controller yang sesuai
Router::run();