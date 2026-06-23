<?php
namespace Controller;

use Config\Database;
use Repository\PetugasRepositoryImpl;
use Service\PetugasServiceImpl;
use Service\PetugasService;
use Exception;

class PetugasController
{
    private PetugasService $petugasService;

    public function __construct()
    {
        $connection = Database::getConnection();
        $repository = new PetugasRepositoryImpl($connection);
        $this->petugasService = new PetugasServiceImpl($repository);
    }

    public function index(): void
    {
        try {
            $petugasList = $this->petugasService->getAllPetugas();
            require_once __DIR__ . '/../View/Petugas/index.php';
        } catch (Exception $e) {
            error_log($e->getMessage());
        }
    }

    public function tambah(): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $this->petugasService->tambahPetugas([
                    'id_petugas' => $_POST['id_petugas'] ?? '',
                    'username' => $_POST['username'] ?? '',
                    'password' => $_POST['password'] ?? '',
                    'nama_petugas' => $_POST['nama_petugas'] ?? '',
                    'level' => $_POST['level'] ?? 'petugas'
                ]);
                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/petugas");
                exit();
            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                require_once __DIR__ . '/../View/Petugas/tambah.php';
            }
        } else {
            require_once __DIR__ . '/../View/Petugas/tambah.php';
        }
    }

    public function edit(string $id_petugas): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $this->petugasService->updatePetugas([
                    'id_petugas' => $id_petugas,
                    'username' => $_POST['username'] ?? '',
                    'password' => $_POST['password'] ?? '', // Boleh kosong jika tidak ingin ganti
                    'nama_petugas' => $_POST['nama_petugas'] ?? '',
                    'level' => $_POST['level'] ?? 'petugas'
                ]);
                header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/petugas");
                exit();
            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                $petugas = $this->petugasService->getPetugas($id_petugas);
                require_once __DIR__ . '/../View/Petugas/edit.php';
            }
        } else {
            $petugas = $this->petugasService->getPetugas($id_petugas);
            require_once __DIR__ . '/../View/Petugas/edit.php';
        }
    }

    public function hapus(string $id_petugas): void
    {
        try {
            $this->petugasService->hapusPetugas($id_petugas);
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/petugas");
            exit();
        } catch (Exception $e) {
            error_log($e->getMessage());
            header("Location: /05TPLP003_AchmadJulian/aplikasi-spp/petugas");
            exit();
        }
    }
}