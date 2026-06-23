<?php

namespace Service;

use Model\Kelas;
use Repository\KelasRepository;
use Exception;

/**
 * Class KelasServiceImpl
 * Tempat menampung logika validasi sebelum mengeksekusi perintah ke Repository.
 */
class KelasServiceImpl implements KelasService
{
    private KelasRepository $kelasRepository;

    public function __construct(KelasRepository $kelasRepository)
    {
        $this->kelasRepository = $kelasRepository;
    }

    public function tambahKelas(array $request): Kelas
    {
        // Debugging & Validasi: Cek input kosong
        if (empty($request['id_kelas']) || empty($request['nama_kelas']) || empty($request['komp_keahlian'])) {
            throw new Exception("Validasi Gagal: Semua form kelas wajib diisi!");
        }

        // Troubleshooting: Mencegah Duplicate Entry di database
        $cekKelas = $this->kelasRepository->findById($request['id_kelas']);
        if ($cekKelas != null) {
            throw new Exception("Validasi Gagal: ID Kelas {$request['id_kelas']} sudah digunakan!");
        }

        $kelas = new Kelas();
        $kelas->setIdKelas($request['id_kelas']);
        $kelas->setNamaKelas($request['nama_kelas']);
        $kelas->setKompKeahlian($request['komp_keahlian']);

        return $this->kelasRepository->save($kelas);
    }

    public function getKelas(string $id_kelas): ?Kelas
    {
        return $this->kelasRepository->findById($id_kelas);
    }

    public function getAllKelas(): array
    {
        return $this->kelasRepository->findAll();
    }

    public function updateKelas(array $request): Kelas
    {
        if (empty($request['nama_kelas']) || empty($request['komp_keahlian'])) {
            throw new Exception("Validasi Gagal: Nama Kelas dan Kompetensi Keahlian tidak boleh kosong!");
        }

        $cekKelas = $this->kelasRepository->findById($request['id_kelas']);
        if ($cekKelas == null) {
            throw new Exception("Validasi Gagal: Data kelas tidak ditemukan!");
        }

        $kelas = new Kelas();
        $kelas->setIdKelas($request['id_kelas']);
        $kelas->setNamaKelas($request['nama_kelas']);
        $kelas->setKompKeahlian($request['komp_keahlian']);

        return $this->kelasRepository->update($kelas);
    }

    public function hapusKelas(string $id_kelas): void
    {
        $cekKelas = $this->kelasRepository->findById($id_kelas);
        if ($cekKelas == null) {
            throw new Exception("Validasi Gagal: Kelas tidak ditemukan, gagal menghapus!");
        }
        $this->kelasRepository->delete($id_kelas);
    }
}