<?php
namespace Middleware;

/**
 * Mencegah petugas dan siswa melakukan aksi CRUD Master Data.
 */
class RoleAdminMiddleware implements Middleware
{
    public function before(): void
    {
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        
        // Memastikan yang login memiliki level 'admin'
        if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
            // Jika bukan admin, lempar kembali ke dashboard dengan pesan penolakan
            $_SESSION['error_akses'] = "Akses Ditolak: Fitur ini hanya untuk Administrator.";
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/dashboard");
            exit();
        }
    }
}