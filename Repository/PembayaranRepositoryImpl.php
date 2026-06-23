<?php
namespace Repository;

use Model\Pembayaran;
use PDO;
use PDOException;
use Exception;

class PembayaranRepositoryImpl implements PembayaranRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function save(Pembayaran $pembayaran): Pembayaran
    {
        try {
            $statement = $this->connection->prepare("INSERT INTO tabel_pembayaran (id_pembayaran, status, nisn, tgl_bayar, tgl_terakhir_bayar, batas_pembayaran, jumlah_bulan, id_spp, nominal_bayar, jumlah_bayar, kembalian) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $statement->execute([
                $pembayaran->getIdPembayaran(), $pembayaran->getStatus(), $pembayaran->getNisn(),
                $pembayaran->getTglBayar(), $pembayaran->getTglTerakhirBayar(), $pembayaran->getBatasPembayaran(),
                $pembayaran->getJumlahBulan(), $pembayaran->getIdSpp(), $pembayaran->getNominalBayar(),
                $pembayaran->getJumlahBayar(), $pembayaran->getKembalian()
            ]);
            return $pembayaran;
        } catch (PDOException $e) {
            // Troubleshooting: Sering error di sini jika NISN atau ID SPP yang diinput tidak terdaftar di master data (Foreign Key failure)
            throw new Exception("Database Error (Save Pembayaran): " . $e->getMessage());
        }
    }

    public function findById(string $id_pembayaran): ?Pembayaran
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_pembayaran WHERE id_pembayaran = ?");
        $statement->execute([$id_pembayaran]);
        try {
            if ($row = $statement->fetch()) {
                $pembayaran = new Pembayaran();
                $pembayaran->setIdPembayaran($row['id_pembayaran']);
                $pembayaran->setStatus($row['status']);
                $pembayaran->setNisn($row['nisn']);
                $pembayaran->setTglBayar($row['tgl_bayar']);
                $pembayaran->setTglTerakhirBayar($row['tgl_terakhir_bayar']);
                $pembayaran->setBatasPembayaran($row['batas_pembayaran']);
                $pembayaran->setJumlahBulan($row['jumlah_bulan']);
                $pembayaran->setIdSpp($row['id_spp']);
                $pembayaran->setNominalBayar($row['nominal_bayar']);
                $pembayaran->setJumlahBayar($row['jumlah_bayar']);
                $pembayaran->setKembalian($row['kembalian']);
                return $pembayaran;
            }
            return null;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Find Pembayaran): " . $e->getMessage());
        }
    }

    public function findAll(): array
    {
        // Debugging: Kita urutkan berdasarkan yang terbaru agar lebih mudah dikelola admin
        $statement = $this->connection->prepare("SELECT * FROM tabel_pembayaran ORDER BY id_pembayaran DESC");
        $statement->execute();
        try {
            $result = [];
            foreach ($statement->fetchAll() as $row) {
                $pembayaran = new Pembayaran();
                $pembayaran->setIdPembayaran($row['id_pembayaran']);
                $pembayaran->setStatus($row['status']);
                $pembayaran->setNisn($row['nisn']);
                $pembayaran->setTglBayar($row['tgl_bayar']);
                $pembayaran->setTglTerakhirBayar($row['tgl_terakhir_bayar']);
                $pembayaran->setBatasPembayaran($row['batas_pembayaran']);
                $pembayaran->setJumlahBulan($row['jumlah_bulan']);
                $pembayaran->setIdSpp($row['id_spp']);
                $pembayaran->setNominalBayar($row['nominal_bayar']);
                $pembayaran->setJumlahBayar($row['jumlah_bayar']);
                $pembayaran->setKembalian($row['kembalian']);
                $result[] = $pembayaran;
            }
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Find All Pembayaran): " . $e->getMessage());
        }
    }

    public function update(Pembayaran $pembayaran): Pembayaran
    {
        try {
            $statement = $this->connection->prepare("UPDATE tabel_pembayaran SET status = ?, nisn = ?, tgl_bayar = ?, tgl_terakhir_bayar = ?, batas_pembayaran = ?, jumlah_bulan = ?, id_spp = ?, nominal_bayar = ?, jumlah_bayar = ?, kembalian = ? WHERE id_pembayaran = ?");
            $statement->execute([
                $pembayaran->getStatus(), $pembayaran->getNisn(), $pembayaran->getTglBayar(),
                $pembayaran->getTglTerakhirBayar(), $pembayaran->getBatasPembayaran(),
                $pembayaran->getJumlahBulan(), $pembayaran->getIdSpp(), $pembayaran->getNominalBayar(),
                $pembayaran->getJumlahBayar(), $pembayaran->getKembalian(), $pembayaran->getIdPembayaran()
            ]);
            return $pembayaran;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Update Pembayaran): " . $e->getMessage());
        }
    }

    public function delete(string $id_pembayaran): void
    {
        try {
            $statement = $this->connection->prepare("DELETE FROM tabel_pembayaran WHERE id_pembayaran = ?");
            $statement->execute([$id_pembayaran]);
        } catch (PDOException $e) {
            throw new Exception("Database Error (Delete Pembayaran): " . $e->getMessage());
        }
    }
}