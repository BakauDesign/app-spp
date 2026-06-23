<?php
namespace Controller;

use Config\Database;
use Repository\CekPembayaranRepositoryImpl;
use Service\CekPembayaranServiceImpl;
use Service\CekPembayaranService;
use Exception;

class CekPembayaranController
{
    private CekPembayaranService $cekService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $repository = new CekPembayaranRepositoryImpl($connection);
        $this->cekService = new CekPembayaranServiceImpl($repository);
    }

    /**
     * Menampilkan halaman log verifikasi pembayaran.
     * Jika ada parameter GET 'cari_nisn', maka tampilkan data spesifik.
     */
    public function index(): void
    {
        try {
            $keywordNisn = $_GET['cari_nisn'] ?? '';

            if ($keywordNisn !== '') {
                // Jika sedang melakukan pencarian
                $cekList = $this->cekService->cariBerdasarkanNisn($keywordNisn);
            } else {
                // Jika membuka halaman secara default
                $cekList = $this->cekService->getAllCek();
            }

            // Meneruskan variabel ke View
            require_once __DIR__ . '/../View/CekPembayaran/index.php';

        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
            error_log("Error at CekPembayaranController: " . $errorMessage);
            
            // Jika terjadi error (misal NISN kosong), tetap tampilkan halaman dengan array kosong dan pesan error
            $cekList = []; 
            require_once __DIR__ . '/../View/CekPembayaran/index.php';
        }
    }
}