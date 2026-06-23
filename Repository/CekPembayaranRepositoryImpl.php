<?php
namespace Repository;
use Model\CekPembayaran;
use PDO;
use PDOException;
use Exception;

class CekPembayaranRepositoryImpl implements CekPembayaranRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function findAll(): array
    {
        // Debugging & UX: Diurutkan berdasarkan tanggal sekarang (terbaru di atas)
        $statement = $this->connection->prepare("SELECT * FROM tabel_cek_pembayaran ORDER BY tgl_sekarang DESC");
        $statement->execute();
        
        try {
            $result = [];
            foreach ($statement->fetchAll() as $row) {
                $cek = new CekPembayaran();
                $cek->setNisn($row['nisn']);
                $cek->setTglTerakhirBayar($row['tgl_terakhir_bayar']);
                $cek->setTglSekarang($row['tgl_sekarang']);
                $cek->setStatusPembayaran($row['status_pembayaran']);
                $cek->setJumlahBulan($row['jumlah_bulan']);
                $cek->setNama($row['nama']);
                $cek->setNoTelp($row['no_telp']);
                $result[] = $cek;
            }
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Find All Cek): " . $e->getMessage());
        }
    }

    public function findByNisn(string $nisn): array
    {
        $statement = $this->connection->prepare("SELECT * FROM tabel_cek_pembayaran WHERE nisn = ? ORDER BY tgl_sekarang DESC");
        $statement->execute([$nisn]);
        
        try {
            $result = [];
            foreach ($statement->fetchAll() as $row) {
                $cek = new CekPembayaran();
                $cek->setNisn($row['nisn']);
                $cek->setTglTerakhirBayar($row['tgl_terakhir_bayar']);
                $cek->setTglSekarang($row['tgl_sekarang']);
                $cek->setStatusPembayaran($row['status_pembayaran']);
                $cek->setJumlahBulan($row['jumlah_bulan']);
                $cek->setNama($row['nama']);
                $cek->setNoTelp($row['no_telp']);
                $result[] = $cek;
            }
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Database Error (Find By NISN): " . $e->getMessage());
        }
    }
}