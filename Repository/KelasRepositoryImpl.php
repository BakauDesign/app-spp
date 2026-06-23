<?php

namespace Repository;

use Model\Kelas;
use PDO;
use PDOException;
use Exception;

/**
 * Class KelasRepositoryImpl
 * Implementasi eksekusi query SQL menggunakan PDO.
 */
class KelasRepositoryImpl implements KelasRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function save(Kelas $kelas): Kelas
    {
        try {
            $statement = $this->connection->prepare("INSERT INTO tabel_kelas (id_kelas, nama_kelas, komp_keahlian) VALUES (?, ?, ?)");
            $statement->execute([
                $kelas->getIdKelas(),
                $kelas->getNamaKelas(),
                $kelas->getKompKeahlian()
            ]);
            return $kelas;
        } catch (PDOException $e) {
            // Troubleshooting: Error biasanya terjadi jika id_kelas (Primary Key) yang dimasukkan sudah ada.
            throw new Exception("Database Error (Save Kelas): " . $e->getMessage());
        }
    }

    public function findById(string $id_kelas): ?Kelas
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_kelas WHERE id_kelas = ?");
        $statement->execute([$id_kelas]);
        
        try {
            if ($row = $statement->fetch()) {
                $kelas = new Kelas();
                $kelas->setIdKelas($row['id_kelas']);
                $kelas->setNamaKelas($row['nama_kelas']);
                $kelas->setKompKeahlian($row['komp_keahlian']);
                return $kelas;
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Find Kelas): " . $e->getMessage());
        }
    }

    public function findAll(): array
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_kelas");
        $statement->execute();
        
        try {
            $result = [];
            foreach ($statement->fetchAll() as $row) {
                $kelas = new Kelas();
                $kelas->setIdKelas($row['id_kelas']);
                $kelas->setNamaKelas($row['nama_kelas']);
                $kelas->setKompKeahlian($row['komp_keahlian']);
                $result[] = $kelas;
            }
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Find All Kelas): " . $e->getMessage());
        }
    }

    public function update(Kelas $kelas): Kelas
    {
        try {
            $statement = $this->connection->prepare("UPDATE tabel_kelas SET nama_kelas = ?, komp_keahlian = ? WHERE id_kelas = ?");
            $statement->execute([
                $kelas->getNamaKelas(),
                $kelas->getKompKeahlian(),
                $kelas->getIdKelas()
            ]);
            return $kelas;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Update Kelas): " . $e->getMessage());
        }
    }

    public function delete(string $id_kelas): void
    {
        try {
            $statement = $this->connection->prepare("DELETE FROM tabel_kelas WHERE id_kelas = ?");
            $statement->execute([$id_kelas]);
        } catch (PDOException $e) {
            // Troubleshooting DB Constraint: Jika kelas dihapus, maka siswa yang memiliki id_kelas ini juga akan terhapus karena relasi ON DELETE CASCADE yang kita set sebelumnya.
            throw new Exception("Database Error (Delete Kelas): " . $e->getMessage());
        }
    }
}