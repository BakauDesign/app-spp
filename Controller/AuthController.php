<?php
namespace Controller;

use Config\Database;
use Firebase\JWT\JWT;
use PDO;
use Exception;

class AuthController
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = Database::getConnection();
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
    }

    public function login(): void
    {
        // Troubleshooting: Jika sudah punya token (sudah login), jangan tampilkan form login lagi
        if (isset($_COOKIE['jwt_token'])) {
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/dashboard");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            try {
                // 1. Cek username di tabel_petugas
                $stmt = $this->connection->prepare("SELECT * FROM tabel_petugas WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch();

                // 2. Verifikasi Hash Password menggunakan Bcrypt
                if ($user && password_verify($password, $user['password'])) {
                    
                    // 3. Merakit Payload (Isi Data) JWT
                    $payload = [
                        'iss' => 'Aplikasi_SPP_Ujikom',
                        'aud' => 'User_SPP',
                        'iat' => time(), // Waktu token dibuat
                        'exp' => time() + (60 * 60 * 8), // Token hangus dalam 8 jam
                        'id_petugas' => $user['id_petugas'],
                        'username' => $user['username'],
                        'nama_petugas' => $user['nama_petugas'],
                        'level' => $user['level']
                    ];

                    // 4. Generate Token & Simpan ke Cookie
                    $jwt = JWT::encode($payload, \Middleware\AuthMiddleware::JWT_SECRET, 'HS256');
                    
                    // Set cookie dengan durasi 8 jam, berlaku untuk seluruh path aplikasi ("/")
                    setcookie("jwt_token", $jwt, time() + (60 * 60 * 8), "/");

                    header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/dashboard");
                    exit();
                } else {
                    throw new Exception("Username atau Password salah!");
                }

            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                require_once __DIR__ . '/../View/Login/index.php';
            }
        } else {
            // Tampilkan form login jika akses GET
            require_once __DIR__ . '/../View/Login/index.php';
        }
    }

    public function logout(): void
    {
        // Menghancurkan Cookie JWT dan Sesi Global
        setcookie("jwt_token", "", time() - 3600, "/");
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        session_destroy();
        
        header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/login");
        exit();
    }
}