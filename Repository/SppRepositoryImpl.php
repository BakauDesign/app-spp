<?php
namespace Repository;
use Model\Spp;
use PDO;
use PDOException;
use Exception;

class SppRepositoryImpl implements SppRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function save(Spp $spp): Spp
    {
        try {
            $statement = $this->connection->prepare("INSERT INTO tabel_spp (id_spp, tahun, nominal) VALUES (?, ?, ?)");
            $statement->execute([$spp->getIdSpp(), $spp->getTahun(), $spp->getNominal()]);
            return $spp;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Save SPP): " . $e->getMessage());
        }
    }

    public function findById(string $id_spp): ?Spp
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_spp WHERE id_spp = ?");
        $statement->execute([$id_spp]);
        try {
            if ($row = $statement->fetch()) {
                $spp = new Spp();
                $spp->setIdSpp($row['id_spp']);
                $spp->setTahun((int)$row['tahun']);
                $spp->setNominal($row['nominal']);
                return $spp;
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Find SPP): " . $e->getMessage());
        }
    }

    public function findAll(): array
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_spp ORDER BY tahun DESC");
        $statement->execute();
        try {
            $result = [];
            foreach ($statement->fetchAll() as $row) {
                $spp = new Spp();
                $spp->setIdSpp($row['id_spp']);
                $spp->setTahun((int)$row['tahun']);
                $spp->setNominal($row['nominal']);
                $result[] = $spp;
            }
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Find All SPP): " . $e->getMessage());
        }
    }

    public function update(Spp $spp): Spp
    {
        try {
            $statement = $this->connection->prepare("UPDATE tabel_spp SET tahun = ?, nominal = ? WHERE id_spp = ?");
            $statement->execute([$spp->getTahun(), $spp->getNominal(), $spp->getIdSpp()]);
            return $spp;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Update SPP): " . $e->getMessage());
        }
    }

    public function delete(string $id_spp): void
    {
        try {
            $statement = $this->connection->prepare("DELETE FROM tabel_spp WHERE id_spp = ?");
            $statement->execute([$id_spp]);
        } catch (PDOException $e) {
            // Troubleshooting: Akan gagal dihapus jika id_spp ini sedang digunakan di tabel_siswa atau tabel_pembayaran
            throw new Exception("Gagal menghapus: SPP ini sedang digunakan pada data Siswa atau Pembayaran.");
        }
    }
}