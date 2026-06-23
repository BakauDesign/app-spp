<?php
namespace Controller;

use Config\Database;
use Repository\SppRepositoryImpl;
use Service\SppServiceImpl;
use Service\SppService;
use Exception;

class SppController
{
    private SppService $sppService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $repository = new SppRepositoryImpl($connection);
        $this->sppService = new SppServiceImpl($repository);
    }

    public function index(): void
    {
        try {
            $sppList = $this->sppService->getAllSpp();
            require_once __DIR__ . '/../View/Spp/index.php';
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }

    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $this->sppService->tambahSpp([
                    'id_spp' => $_POST['id_spp'] ?? '',
                    'tahun' => $_POST['tahun'] ?? '',
                    'nominal' => $_POST['nominal'] ?? ''
                ]);
                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/spp");
                exit();
            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                require_once __DIR__ . '/../View/Spp/tambah.php';
            }
        } else {
            require_once __DIR__ . '/../View/Spp/tambah.php';
        }
    }

    public function edit(string $id_spp): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $this->sppService->updateSpp([
                    'id_spp' => $id_spp,
                    'tahun' => $_POST['tahun'] ?? '',
                    'nominal' => $_POST['nominal'] ?? ''
                ]);
                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/spp");
                exit();
            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                $spp = $this->sppService->getSpp($id_spp);
                require_once __DIR__ . '/../View/Spp/edit.php';
            }
        } else {
            $spp = $this->sppService->getSpp($id_spp);
            require_once __DIR__ . '/../View/Spp/edit.php';
        }
    }

    public function hapus(string $id_spp): void
    {
        try {
            $this->sppService->hapusSpp($id_spp);
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/spp");
            exit();
        } catch (Exception $e) {
            error_log($e->getMessage());
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/spp");
            exit();
        }
    }
}