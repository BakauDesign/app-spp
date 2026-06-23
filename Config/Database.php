<?php

namespace Config;

use PDO;
use PDOException;

/**
 * Class Database
 * Bertugas untuk mengelola koneksi aplikasi ke database MySQL menggunakan PDO.
 */
class Database
{
    private static ?PDO $connection = null;

    /**
     * Mendapatkan koneksi database (Pola Singleton)
     * Memastikan hanya ada satu koneksi database yang terbuka selama aplikasi berjalan.
     * * @return PDO
     */
    public static function getConnection(): PDO
    {
        // Jika koneksi belum ada, buat koneksi baru
        if (self::$connection == null) {
            $host = "localhost";
            $port = 3306;
            $database = "db_spp_sekolah";
            $username = "root"; // Sesuaikan dengan username DB
            $password = "root";     // Sesuaikan dengan password DB

            try {
                // Membuat instance PDO baru
                self::$connection = new PDO("mysql:host=$host;port=$port;dbname=$database", $username, $password);
                
                // Debugging & Troubleshooting: Set error mode ke Exception agar error SQL mudah dilacak
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $exception) {
                // Jika koneksi gagal, hentikan aplikasi dan tampilkan pesan error
                die("Gagal terkoneksi ke database: " . $exception->getMessage());
            }
        }

        return self::$connection;
    }

    /**
     * Memulai transaksi database (untuk keamanan proses beruntun seperti pembayaran)
     */
    public static function beginTransaction(): void
    {
        self::getConnection()->beginTransaction();
    }

    /**
     * Menyimpan transaksi database
     */
    public static function commitTransaction(): void
    {
        self::getConnection()->commit();
    }

    /**
     * Membatalkan transaksi database jika terjadi error
     */
    public static function rollbackTransaction(): void
    {
        self::getConnection()->rollBack();
    }
}