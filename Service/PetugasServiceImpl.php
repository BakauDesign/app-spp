<?php
namespace Service;
use Model\Petugas;
use Repository\PetugasRepository;
use Exception;

class PetugasServiceImpl implements PetugasService
{
    private PetugasRepository $petugasRepository;

    public function __construct(PetugasRepository $petugasRepository)
    {
        $this->petugasRepository = $petugasRepository;
    }

    public function tambahPetugas(array $request): Petugas
    {
        if (empty($request['id_petugas']) || empty($request['username']) || empty($request['password'])) {
            throw new Exception("Validasi Gagal: ID, Username, dan Password wajib diisi!");
        }

        $cek = $this->petugasRepository->findById($request['id_petugas']);
        if ($cek != null) throw new Exception("Validasi Gagal: ID Petugas sudah digunakan.");

        $petugas = new Petugas();
        $petugas->setIdPetugas($request['id_petugas']);
        $petugas->setUsername($request['username']);
        // Troubleshooting Security: Hash password menggunakan BCRYPT standar PHP
        $petugas->setPassword(password_hash($request['password'], PASSWORD_BCRYPT));
        $petugas->setNamaPetugas($request['nama_petugas']);
        $petugas->setLevel($request['level']);

        return $this->petugasRepository->save($petugas);
    }

    public function getPetugas(string $id_petugas): ?Petugas
    {
        return $this->petugasRepository->findById($id_petugas);
    }

    public function getAllPetugas(): array
    {
        return $this->petugasRepository->findAll();
    }

    public function updatePetugas(array $request): Petugas
    {
        $petugasLama = $this->petugasRepository->findById($request['id_petugas']);
        if ($petugasLama == null) throw new Exception("Data tidak ditemukan.");

        $petugas = new Petugas();
        $petugas->setIdPetugas($request['id_petugas']);
        $petugas->setUsername($request['username']);
        $petugas->setNamaPetugas($request['nama_petugas']);
        $petugas->setLevel($request['level']);

        // Jika password diisi, hash password baru. Jika kosong, gunakan password lama.
        if (!empty($request['password'])) {
            $petugas->setPassword(password_hash($request['password'], PASSWORD_BCRYPT));
        } else {
            $petugas->setPassword($petugasLama->getPassword());
        }

        return $this->petugasRepository->update($petugas);
    }

    public function hapusPetugas(string $id_petugas): void
    {
        $this->petugasRepository->delete($id_petugas);
    }
}