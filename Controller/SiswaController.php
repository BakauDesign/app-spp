<?php

namespace Controller;

use Config\Database;
use Repository\SiswaRepositoryImpl;
use Service\SiswaServiceImpl;
use Service\SiswaService;
use Exception;

/**
 * Class SiswaController
 * Mengatur alur lalu lintas data antara View (Antarmuka) dan Service (Logika Bisnis) untuk entitas Siswa.
 */
class SiswaController
{
    private SiswaService $siswaService;

    /**
     * Constructor
     * Melakukan inisialisasi Dependency Injection.
     * Controller membutuhkan Service, Service membutuhkan Repository, dan Repository membutuhkan Database.
     */
    public function __construct()
    {
        $connection = Database::getConnection();
        $repository = new SiswaRepositoryImpl($connection);
        $this->siswaService = new SiswaServiceImpl($repository);
    }

    /**
     * Menampilkan halaman utama data siswa (Read All).
     */
    public function index(): void
    {
        try {
            // Mengambil semua data siswa dari Service
            $siswaList = $this->siswaService->getAllSiswa();
            
            // Variabel $siswaList ini nantinya akan digunakan di dalam file View
            require_once __DIR__ . '/../View/Siswa/index.php';
            
            // Debugging sementara karena view belum ada:
            // echo json_encode($siswaList);

        } catch (Exception $e) {
            // Troubleshooting: Catat error ke log server agar tidak bocor ke user
            error_log("Error at SiswaController@index: " . $e->getMessage());
            
            // Tampilkan pesan error yang aman untuk user
            $errorMessage = "Terjadi kesalahan sistem saat memuat data siswa.";
            require_once __DIR__ . '/../View/error.php';
        }
    }

    /**
     * Menangani proses penambahan data siswa baru (Create).
     * Method ini menangani dua aksi: Menampilkan form (GET) dan memproses form (POST).
     */
    public function tambah(): void
    {
        // Jika request adalah POST (User menekan tombol submit pada form)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                // Menyiapkan array data dari inputan form
                $request = [
                    'nisn' => $_POST['nisn'] ?? '',
                    'nis' => $_POST['nis'] ?? '',
                    'nama' => $_POST['nama'] ?? '',
                    'id_kelas' => $_POST['id_kelas'] ?? '',
                    'nama_kelas' => $_POST['nama_kelas'] ?? '',
                    'alamat' => $_POST['alamat'] ?? '',
                    'no_telp' => $_POST['no_telp'] ?? '',
                    'id_spp' => $_POST['id_spp'] ?? ''
                ];

                // Memanggil service untuk menyimpan data
                $this->siswaService->tambahSiswa($request);

                // Debugging/Troubleshooting: Set pesan sukses (Bisa menggunakan Session Flash Data nantinya)
                // $_SESSION['success'] = "Data Siswa berhasil ditambahkan!";
                
                // Redirect kembali ke halaman index siswa
                header("Location: " . BASE_URL . "/siswa");
                exit();

            } catch (Exception $e) {
                // Troubleshooting: Tangkap error validasi dari Service (misal NISN duplikat atau kosong)
                $errorMessage = $e->getMessage();
                error_log("Error at SiswaController@tambah (POST): " . $errorMessage);
                
                require_once __DIR__ . '/../View/Siswa/tambah.php';
            }
        } else {
            // Jika request adalah GET, tampilkan form tambah siswa
            require_once __DIR__ . '/../View/Siswa/tambah.php';
        }
    }

    /**
     * Menangani proses pembaruan data siswa (Update).
     * @param string $nisn Parameter didapat dari URL (contoh: /siswa/edit/0061234501)
     */
    public function edit(string $nisn): void
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                // Ambil data dari form update
                $request = [
                    'nisn' => $nisn, // NISN dari URL agar tidak dimanipulasi dari form
                    'nis' => $_POST['nis'] ?? '',
                    'nama' => $_POST['nama'] ?? '',
                    'id_kelas' => $_POST['id_kelas'] ?? '',
                    'nama_kelas' => $_POST['nama_kelas'] ?? '',
                    'alamat' => $_POST['alamat'] ?? '',
                    'no_telp' => $_POST['no_telp'] ?? '',
                    'id_spp' => $_POST['id_spp'] ?? ''
                ];

                // Proses update melalui service
                $this->siswaService->updateSiswa($request);

                // Redirect kembali setelah sukses
                header("Location: " . BASE_URL . "/siswa");
                exit();

            } catch (Exception $e) {
                $errorMessage = $e->getMessage();
                error_log("Error at SiswaController@edit (POST): " . $errorMessage);
                
                // Ambil data siswa yang gagal diupdate untuk diisi kembali ke form
                $siswa = $this->siswaService->getSiswa($nisn);
                require_once __DIR__ . '/../View/Siswa/edit.php';
            }
        } else {
            // Menampilkan form edit saat request GET
            try {
                $siswa = $this->siswaService->getSiswa($nisn);
                if ($siswa == null) {
                    // Troubleshooting: Jika siswa yang ingin diedit tidak ada di DB
                    throw new Exception("Siswa tidak ditemukan.");
                }
                require_once __DIR__ . '/../View/Siswa/edit.php';
            } catch (Exception $e) {
                error_log("Error at SiswaController@edit (GET): " . $e->getMessage());
                header("Location: " . BASE_URL . "/siswa");
                exit();
            }
        }
    }

    /**
     * Menangani proses penghapusan data siswa (Delete).
     * @param string $nisn Parameter didapat dari URL (contoh: /siswa/hapus/0061234501)
     */
    public function hapus(string $nisn): void
    {
        try {
            // Memanggil logika hapus dari Service
            $this->siswaService->hapusSiswa($nisn);
            
            // $_SESSION['success'] = "Data Siswa berhasil dihapus!";
            header("Location: " . BASE_URL . "/Siswa");
            exit();
        } catch (Exception $e) {
            // Troubleshooting: Gagal menghapus (misal karena constraint DB atau data tidak ada)
            error_log("Error at SiswaController@hapus: " . $e->getMessage());
            
            // $_SESSION['error'] = "Gagal menghapus data siswa: " . $e->getMessage();
            header("Location: " . BASE_URL . "/siswa");
            exit();
        }
    }
}