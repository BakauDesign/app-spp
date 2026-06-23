<?php
namespace Middleware;

/**
 * Mengizinkan Admin dan Petugas, tapi menolak Siswa. (Misal untuk input transaksi)
 */
class RolePetugasMiddleware implements Middleware
{
    public function before(): void
    {
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        
        $level = $_SESSION['user']['level'] ?? '';
        if ($level !== 'admin' && $level !== 'petugas') {
            $_SESSION['error_akses'] = "Akses Ditolak: Siswa tidak diizinkan mengakses fitur ini.";
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/dashboard");
            exit();
        }
    }
}