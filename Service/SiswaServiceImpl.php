<?php

namespace Service;

use Model\Siswa;
use Repository\SiswaRepository;

/**
 * Class SiswaServiceImpl
 * Mengimplementasikan logika validasi sebelum mengeksekusi perintah dari Repository.
 */
class SiswaServiceImpl implements SiswaService
{
    private SiswaRepository $siswaRepository;

    public function __construct(SiswaRepository $siswaRepository)
    {
        $this->siswaRepository = $siswaRepository;
    }

    /**
     * Logika menambah siswa baru beserta validasinya.
     */
    public function tambahSiswa(array $request): Siswa
    {
        // Debugging/Validasi: Pastikan data penting tidak kosong
        if (empty($request['nisn']) || empty($request['nama']) || empty($request['id_kelas'])) {
            throw new \Exception("Validasi Gagal: NISN, Nama, dan Kelas tidak boleh kosong!");
        }

        // Cek apakah NISN sudah terdaftar untuk menghindari error duplikasi (Duplicate Entry)
        $cekSiswa = $this->siswaRepository->findById($request['nisn']);
        if ($cekSiswa != null) {
            throw new \Exception("Validasi Gagal: Siswa dengan NISN {$request['nisn']} sudah terdaftar!");
        }

        $siswa = new Siswa();
        $siswa->setNisn($request['nisn']);
        $siswa->setNis($request['nis']);
        $siswa->setNama($request['nama']);
        $siswa->setIdKelas($request['id_kelas']);
        $siswa->setNamaKelas($request['nama_kelas']);
        $siswa->setAlamat($request['alamat']);
        $siswa->setNoTelp($request['no_telp']);
        $siswa->setIdSpp($request['id_spp']);

        return $this->siswaRepository->save($siswa);
    }

    public function getSiswa(string $nisn): ?Siswa
    {
        return $this->siswaRepository->findById($nisn);
    }

    public function getAllSiswa(): array
    {
        return $this->siswaRepository->findAll();
    }

    /**
     * Logika update data siswa beserta validasinya.
     */
    public function updateSiswa(array $request): Siswa
    {
        // Validasi: Pastikan siswa yang mau diupdate ada di database
        $cekSiswa = $this->siswaRepository->findById($request['nisn']);
        if ($cekSiswa == null) {
            throw new \Exception("Validasi Gagal: Data siswa dengan NISN {$request['nisn']} tidak ditemukan!");
        }

        $siswa = new Siswa();
        $siswa->setNisn($request['nisn']); // NISN tidak diubah, jadi parameter patokan
        $siswa->setNis($request['nis']);
        $siswa->setNama($request['nama']);
        $siswa->setIdKelas($request['id_kelas']);
        $siswa->setNamaKelas($request['nama_kelas']);
        $siswa->setAlamat($request['alamat']);
        $siswa->setNoTelp($request['no_telp']);
        $siswa->setIdSpp($request['id_spp']);

        return $this->siswaRepository->update($siswa);
    }

    /**
     * Logika hapus siswa beserta validasinya.
     */
    public function hapusSiswa(string $nisn): void
    {
        $cekSiswa = $this->siswaRepository->findById($nisn);
        if ($cekSiswa == null) {
            throw new \Exception("Validasi Gagal: Tidak bisa menghapus, siswa dengan NISN {$nisn} tidak ditemukan!");
        }

        $this->siswaRepository->delete($nisn);
    }
}