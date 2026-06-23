<?php
namespace Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

/**
 * Class AuthMiddleware
 * Mencegah pengguna yang belum login mengakses sistem.
 */
class AuthMiddleware implements Middleware
{
    // Kunci Rahasia JWT (Jangan sampai bocor ke publik)
    const JWT_SECRET = 'KunciRahasiaUjikomSpp2026!@#SangatAman12345';

    public function before(): void
    {
        // Mengecek apakah cookie jwt_token tersedia
        if (!isset($_COOKIE['jwt_token'])) {
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/login");
            exit();
        }

        $jwt = $_COOKIE['jwt_token'];

        try {
            // Membongkar dan memvalidasi keaslian token
            $decoded = JWT::decode($jwt, new Key(self::JWT_SECRET, 'HS256'));
            
            // Menyimpan payload data user ke variabel global $_SESSION agar mudah diakses oleh Controller dan View
            if (session_status() == PHP_SESSION_NONE) { session_start(); }
            $_SESSION['user'] = (array) $decoded;
            
        } catch (Exception $e) {
            // Troubleshooting: Jika token kadaluarsa atau dimanipulasi, hapus cookie dan paksa login ulang
            setcookie("jwt_token", "", time() - 3600, "/");
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/login");
            exit();
        }
    }
}