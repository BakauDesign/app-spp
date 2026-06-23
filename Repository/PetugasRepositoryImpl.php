<?php
namespace Repository;
use Model\Petugas;
use PDO;
use PDOException;
use Exception;

class PetugasRepositoryImpl implements PetugasRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function save(Petugas $petugas): Petugas
    {
        try {
            $statement = $this->connection->prepare("INSERT INTO tabel_petugas (id_petugas, username, password, nama_petugas, level) VALUES (?, ?, ?, ?, ?)");
            $statement->execute([
                $petugas->getIdPetugas(), $petugas->getUsername(), $petugas->getPassword(),
                $petugas->getNamaPetugas(), $petugas->getLevel()
            ]);
            return $petugas;
        } catch (PDOException $e) {
            throw new Exception("Database Error: " . $e->getMessage());
        }
    }

    public function findById(string $id_petugas): ?Petugas
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_petugas WHERE id_petugas = ?");
        $statement->execute([$id_petugas]);
        try {
            if ($row = $statement->fetch()) {
                $petugas = new Petugas();
                $petugas->setIdPetugas($row['id_petugas']);
                $petugas->setUsername($row['username']);
                $petugas->setPassword($row['password']);
                $petugas->setNamaPetugas($row['nama_petugas']);
                $petugas->setLevel($row['level']);
                return $petugas;
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Database Error: " . $e->getMessage());
        }
    }

    public function findAll(): array
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_petugas");
        $statement->execute();
        try {
            $result = [];
            foreach ($statement->fetchAll() as $row) {
                $petugas = new Petugas();
                $petugas->setIdPetugas($row['id_petugas']);
                $petugas->setUsername($row['username']);
                $petugas->setPassword($row['password']);
                $petugas->setNamaPetugas($row['nama_petugas']);
                $petugas->setLevel($row['level']);
                $result[] = $petugas;
            }
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Database Error: " . $e->getMessage());
        }
    }

    public function update(Petugas $petugas): Petugas
    {
        try {
            $statement = $this->connection->prepare("UPDATE tabel_petugas SET username = ?, password = ?, nama_petugas = ?, level = ? WHERE id_petugas = ?");
            $statement->execute([
                $petugas->getUsername(), $petugas->getPassword(), $petugas->getNamaPetugas(),
                $petugas->getLevel(), $petugas->getIdPetugas()
            ]);
            return $petugas;
        } catch (PDOException $e) {
            throw new Exception("Database Error: " . $e->getMessage());
        }
    }

    public function delete(string $id_petugas): void
    {
        try {
            $statement = $this->connection->prepare("DELETE FROM tabel_petugas WHERE id_petugas = ?");
            $statement->execute([$id_petugas]);
        } catch (PDOException $e) {
            throw new Exception("Database Error: " . $e->getMessage());
        }
    }
}