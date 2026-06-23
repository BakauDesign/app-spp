<?php

namespace Repository;

use Model\Siswa;
use PDO;
use PDOException;

/**
 * Class SiswaRepositoryImpl
 * Implementasi nyata dari proses CRUD ke database MySQL menggunakan PDO.
 */
class SiswaRepositoryImpl implements SiswaRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Menyimpan data siswa baru ke database.
     */
    public function save(Siswa $siswa): Siswa
    {
        try {
            $statement = $this->connection->prepare("INSERT INTO tabel_siswa (nisn, nis, nama, id_kelas, nama_kelas, alamat, no_telp, id_spp) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $statement->execute([
                $siswa->getNisn(),
                $siswa->getNis(),
                $siswa->getNama(),
                $siswa->getIdKelas(),
                $siswa->getNamaKelas(),
                $siswa->getAlamat(),
                $siswa->getNoTelp(),
                $siswa->getIdSpp()
            ]);
            return $siswa;
        } catch (PDOException $e) {
            // Debugging: Melempar error ke Service layer jika query gagal (misal duplikat Primary Key)
            throw new \Exception("Database Error (Save Siswa): " . $e->getMessage());
        }
    }

    /**
     * Mencari data siswa berdasarkan NISN.
     */
    public function findById(string $nisn): ?Siswa
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_siswa WHERE nisn = ?");
        $statement->execute([$nisn]);

        try {
            if ($row = $statement->fetch()) {
                $siswa = new Siswa();
                $siswa->setNisn($row['nisn']);
                $siswa->setNis($row['nis']);
                $siswa->setNama($row['nama']);
                $siswa->setIdKelas($row['id_kelas']);
                $siswa->setNamaKelas($row['nama_kelas']);
                $siswa->setAlamat($row['alamat']);
                $siswa->setNoTelp($row['no_telp']);
                $siswa->setIdSpp($row['id_spp']);
                return $siswa;
            } else {
                return null; // Mengembalikan null jika siswa tidak ditemukan
            }
        } catch (PDOException $e) {
            throw new \Exception("Database Error (Find Siswa): " . $e->getMessage());
        }
    }

    /**
     * Mengambil seluruh data siswa.
     */
    public function findAll(): array
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_siswa");
        $statement->execute();

        try {
            $result = [];
            foreach ($statement->fetchAll() as $row) {
                $siswa = new Siswa();
                $siswa->setNisn($row['nisn']);
                $siswa->setNis($row['nis']);
                $siswa->setNama($row['nama']);
                $siswa->setIdKelas($row['id_kelas']);
                $siswa->setNamaKelas($row['nama_kelas']);
                $siswa->setAlamat($row['alamat']);
                $siswa->setNoTelp($row['no_telp']);
                $siswa->setIdSpp($row['id_spp']);
                $result[] = $siswa;
            }
            return $result;
        } catch (PDOException $e) {
            throw new \Exception("Database Error (Find All Siswa): " . $e->getMessage());
        }
    }

    /**
     * Memperbarui data siswa yang sudah ada.
     */
    public function update(Siswa $siswa): Siswa
    {
        try {
            $statement = $this->connection->prepare("UPDATE tabel_siswa SET nis = ?, nama = ?, id_kelas = ?, nama_kelas = ?, alamat = ?, no_telp = ?, id_spp = ? WHERE nisn = ?");
            $statement->execute([
                $siswa->getNis(),
                $siswa->getNama(),
                $siswa->getIdKelas(),
                $siswa->getNamaKelas(),
                $siswa->getAlamat(),
                $siswa->getNoTelp(),
                $siswa->getIdSpp(),
                $siswa->getNisn()
            ]);
            return $siswa;
        } catch (PDOException $e) {
            throw new \Exception("Database Error (Update Siswa): " . $e->getMessage());
        }
    }

    /**
     * Menghapus data siswa berdasarkan NISN.
     */
    public function delete(string $nisn): void
    {
        try {
            $statement = $this->connection->prepare("DELETE FROM tabel_siswa WHERE nisn = ?");
            $statement->execute([$nisn]);
        } catch (PDOException $e) {
            throw new \Exception("Database Error (Delete Siswa): " . $e->getMessage());
        }
    }
}