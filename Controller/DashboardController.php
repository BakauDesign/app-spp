<?php

namespace Controller;

use Config\Database;
use Exception;
use PDO;
use PDOException;

/**
 * Class DashboardController
 * Mengatur tampilan dashboard spesifik berdasarkan role (Admin, Petugas, Siswa).
 */
class DashboardController
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = Database::getConnection();
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
    }

    public function index(): void
    {
        try {
            $level = $_SESSION['user']['level'] ?? '';

            if ($level === 'admin') {
                $this->renderAdminDashboard();
            } elseif ($level === 'petugas') {
                $this->renderPetugasDashboard();
            } elseif ($level === 'siswa') {
                $this->renderSiswaDashboard();
            } else {
                throw new Exception("Role tidak dikenali.");
            }

        } catch (Exception $e) {
            error_log("Error di DashboardController: " . $e->getMessage());
            echo "Gagal memuat halaman dashboard.";
        }
    }

    private function renderAdminDashboard(): void
    {
        $totalSiswa = $this->countTable('tabel_siswa');
        $totalKelas = $this->countTable('tabel_kelas');
        $totalPetugas = $this->countTable('tabel_petugas');
        $totalTransaksi = $this->countTable('tabel_pembayaran');
        
        require_once __DIR__ . '/../View/Dashboard/admin.php';
    }

    private function renderPetugasDashboard(): void
    {
        // Debugging: Petugas difokuskan pada metrik transaksi harian/bulanan
        $totalTransaksi = $this->countTable('tabel_pembayaran');
        $totalSiswa = $this->countTable('tabel_siswa');
        
        require_once __DIR__ . '/../View/Dashboard/petugas.php';
    }

    private function renderSiswaDashboard(): void
    {
        $nisn = $_SESSION['user']['username'] ?? '';
        
        // Mengambil riwayat pembayaran spesifik untuk siswa yang login
        $stmt = $this->connection->prepare("SELECT * FROM tabel_cek_pembayaran WHERE nisn = ? ORDER BY tgl_sekarang DESC LIMIT 5");
        $stmt->execute([$nisn]);
        $riwayat = $stmt->fetchAll();

        require_once __DIR__ . '/../View/Dashboard/siswa.php';
    }

    private function countTable(string $tableName): int
    {
        try {
            $statement = $this->connection->prepare("SELECT COUNT(*) as total FROM $tableName");
            $statement->execute();
            $result = $statement->fetch();
            return (int) $result['total'];
        } catch (PDOException $e) {
            return 0; 
        }
    }
}