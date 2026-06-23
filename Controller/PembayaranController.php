<?php

namespace Controller;

use Config\Database;
use Repository\PembayaranRepositoryImpl;
use Service\PembayaranServiceImpl;
use Service\PembayaranService;
use Exception;

class PembayaranController
{
    private PembayaranService $pembayaranService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $repository = new PembayaranRepositoryImpl($connection);
        $this->pembayaranService = new PembayaranServiceImpl($repository);
    }

    public function index(): void
    {
        try {
            $pembayaranList = $this->pembayaranService->getAllPembayaran();
            require_once __DIR__ . '/../View/Pembayaran/index.php';
        } catch (Exception $e) {
            error_log("Error at PembayaranController@index: " . $e->getMessage());
            $errorMessage = "Gagal memuat data pembayaran.";
            require_once __DIR__ . '/../View/error.php';
        }
    }

    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                // Menangkap semua data dari Form HTML
                $request = [
                    'id_pembayaran' => $_POST['id_pembayaran'] ?? '',
                    'nisn' => $_POST['nisn'] ?? '',
                    'tgl_bayar' => $_POST['tgl_bayar'] ?? '',
                    'tgl_terakhir_bayar' => $_POST['tgl_terakhir_bayar'] ?? '',
                    'batas_pembayaran' => $_POST['batas_pembayaran'] ?? '',
                    'jumlah_bulan' => $_POST['jumlah_bulan'] ?? '0',
                    'id_spp' => $_POST['id_spp'] ?? '',
                    'nominal_bayar' => $_POST['nominal_bayar'] ?? '0',
                    'jumlah_bayar' => $_POST['jumlah_bayar'] ?? '0'
                ]; // Status dan kembalian dihitung otomatis di Service

                $this->pembayaranService->tambahPembayaran($request);

                // Redirect setelah sukses
                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/pembayaran");
                exit();

            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                error_log("Error at PembayaranController@tambah: " . $errorMessage);
                require_once __DIR__ . '/../View/Pembayaran/tambah.php';
            }
        } else {
            require_once __DIR__ . '/../View/Pembayaran/tambah.php';
        }
    }

    public function edit(string $id_pembayaran): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $request = [
                    'id_pembayaran' => $id_pembayaran,
                    'nisn' => $_POST['nisn'] ?? '',
                    'tgl_bayar' => $_POST['tgl_bayar'] ?? '',
                    'tgl_terakhir_bayar' => $_POST['tgl_terakhir_bayar'] ?? '',
                    'batas_pembayaran' => $_POST['batas_pembayaran'] ?? '',
                    'jumlah_bulan' => $_POST['jumlah_bulan'] ?? '0',
                    'id_spp' => $_POST['id_spp'] ?? '',
                    'nominal_bayar' => $_POST['nominal_bayar'] ?? '0',
                    'jumlah_bayar' => $_POST['jumlah_bayar'] ?? '0'
                ];

                $this->pembayaranService->updatePembayaran($request);

                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/pembayaran");
                exit();

            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                error_log("Error at PembayaranController@edit: " . $errorMessage);
                $pembayaran = $this->pembayaranService->getPembayaran($id_pembayaran);
                require_once __DIR__ . '/../View/Pembayaran/edit.php';
            }
        } else {
            try {
                $pembayaran = $this->pembayaranService->getPembayaran($id_pembayaran);
                if ($pembayaran == null) throw new Exception("Data Pembayaran tidak ditemukan.");
                require_once __DIR__ . '/../View/Pembayaran/edit.php';
            } catch (Exception $e) {
                error_log("Error at PembayaranController@edit (GET): " . $e->getMessage());
                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/pembayaran");
                exit();
            }
        }
    }

    public function hapus(string $id_pembayaran): void
    {
        try {
            $this->pembayaranService->hapusPembayaran($id_pembayaran);
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/pembayaran");
            exit();
        } catch (Exception $e) {
            error_log("Error at PembayaranController@hapus: " . $e->getMessage());
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/pembayaran");
            exit();
        }
    }

    /**
     * Memproses ekspor seluruh data transaksi pembayaran ke format file Excel (.xls)
     */
    public function exportExcel(): void
    {
        try {
            // 1. Mengambil semua data pembayaran
            $pembayaranList = $this->pembayaranService->getAllPembayaran();
            
            // 2. Memanggil file View khusus Excel
            // View ini sudah berisi header HTTP, sehingga file akan otomatis terunduh
            require_once __DIR__ . '/../View/Pembayaran/export_excel.php';
            exit(); // Hentikan eksekusi script agar tidak ada tag HTML lain yang ikut masuk ke Excel

        } catch (Exception $e) {
            // Troubleshooting: Jika gagal mengambil data, catat di log dan kembalikan ke halaman index
            error_log("Error at PembayaranController@exportExcel: " . $e->getMessage());
            
            // (Opsional) Menggunakan Session untuk flash message error
            // $_SESSION['error'] = "Gagal membuat laporan Excel.";
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/pembayaran");
            exit();
        }
    }
}