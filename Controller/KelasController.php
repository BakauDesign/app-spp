<?php

namespace Controller;

use Config\Database;
use Repository\KelasRepositoryImpl;
use Service\KelasServiceImpl;
use Service\KelasService;
use Exception;

/**
 * Class KelasController
 * Menangani request HTTP yang masuk untuk modul Kelas.
 */
class KelasController
{
    private KelasService $kelasService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $repository = new KelasRepositoryImpl($connection);
        $this->kelasService = new KelasServiceImpl($repository);
    }

    /**
     * Menampilkan daftar semua kelas.
     */
    public function index(): void
    {
        try {
            $kelasList = $this->kelasService->getAllKelas();
            require_once __DIR__ . '/../View/kelas/index.php';
            // Debugging sementara:
            // echo json_encode($kelasList);
        } catch (Exception $e) {
            error_log("Error at KelasController@index: " . $e->getMessage());
            $errorMessage = "Gagal memuat data kelas.";
            require_once __DIR__ . '/../View/error.php';
        }
    }

    /**
     * Form tambah kelas dan proses simpan.
     */
    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $request = [
                    'id_kelas' => $_POST['id_kelas'] ?? '',
                    'nama_kelas' => $_POST['nama_kelas'] ?? '',
                    'komp_keahlian' => $_POST['komp_keahlian'] ?? ''
                ];

                $this->kelasService->tambahKelas($request);

                // Troubleshooting: Sesuaikan path redirect dengan base URL aplikasi kamu
                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/kelas");
                exit();

            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                error_log("Error at KelasController@tambah (POST): " . $errorMessage);
                require_once __DIR__ . '/../View/kelas/tambah.php';
            }
        } else {
            require_once __DIR__ . '/../View/kelas/tambah.php';
        }
    }

    /**
     * Form edit kelas dan proses update.
     */
    public function edit(string $id_kelas): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $request = [
                    'id_kelas' => $id_kelas, // Diambil dari URL
                    'nama_kelas' => $_POST['nama_kelas'] ?? '',
                    'komp_keahlian' => $_POST['komp_keahlian'] ?? ''
                ];

                $this->kelasService->updateKelas($request);

                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/kelas");
                exit();

            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                error_log("Error at KelasController@edit (POST): " . $errorMessage);
                $kelas = $this->kelasService->getKelas($id_kelas);
                require_once __DIR__ . '/../View/kelas/edit.php';
            }
        } else {
            try {
                $kelas = $this->kelasService->getKelas($id_kelas);
                if ($kelas == null) throw new Exception("Data Kelas tidak ditemukan.");
                require_once __DIR__ . '/../View/kelas/edit.php';
            } catch (Exception $e) {
                error_log("Error at KelasController@edit (GET): " . $e->getMessage());
                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/kelas");
                exit();
            }
        }
    }

    /**
     * Proses hapus kelas.
     */
    public function hapus(string $id_kelas): void
    {
        try {
            $this->kelasService->hapusKelas($id_kelas);
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/kelas");
            exit();
        } catch (Exception $e) {
            error_log("Error at KelasController@hapus: " . $e->getMessage());
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/kelas");
            exit();
        }
    }
}