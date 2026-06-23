<?php
namespace Service;

use Model\Pembayaran;
use Repository\PembayaranRepository;
use Exception;

class PembayaranServiceImpl implements PembayaranService
{
    private PembayaranRepository $pembayaranRepository;

    public function __construct(PembayaranRepository $pembayaranRepository)
    {
        $this->pembayaranRepository = $pembayaranRepository;
    }

    public function tambahPembayaran(array $request): Pembayaran
    {
        if (empty($request['id_pembayaran']) || empty($request['nisn']) || empty($request['id_spp'])) {
            throw new Exception("Validasi Gagal: ID Pembayaran, NISN, dan SPP wajib diisi!");
        }

        // Troubleshooting & Logika Bisnis: Hitung Kembalian Otomatis
        $nominal = intval($request['nominal_bayar']);
        $bayar = intval($request['jumlah_bayar']);
        $kembalian = $bayar - $nominal;
        
        // Cek status lunas
        $status = ($bayar >= $nominal) ? 'Sudah Lunas' : 'Belum Lunas';

        $pembayaran = new Pembayaran();
        $pembayaran->setIdPembayaran($request['id_pembayaran']);
        $pembayaran->setStatus($status);
        $pembayaran->setNisn($request['nisn']);
        $pembayaran->setTglBayar($request['tgl_bayar'] !== '' ? $request['tgl_bayar'] : null);
        $pembayaran->setTglTerakhirBayar($request['tgl_terakhir_bayar'] !== '' ? $request['tgl_terakhir_bayar'] : null);
        $pembayaran->setBatasPembayaran($request['batas_pembayaran'] !== '' ? $request['batas_pembayaran'] : null);
        $pembayaran->setJumlahBulan($request['jumlah_bulan']);
        $pembayaran->setIdSpp($request['id_spp']);
        $pembayaran->setNominalBayar(strval($nominal));
        $pembayaran->setJumlahBayar(strval($bayar));
        $pembayaran->setKembalian(strval($kembalian >= 0 ? $kembalian : 0));

        return $this->pembayaranRepository->save($pembayaran);
    }

    public function getPembayaran(string $id_pembayaran): ?Pembayaran
    {
        return $this->pembayaranRepository->findById($id_pembayaran);
    }

    public function getAllPembayaran(): array
    {
        return $this->pembayaranRepository->findAll();
    }

    public function updatePembayaran(array $request): Pembayaran
    {
        $cekPembayaran = $this->pembayaranRepository->findById($request['id_pembayaran']);
        if ($cekPembayaran == null) {
            throw new Exception("Validasi Gagal: Data transaksi tidak ditemukan!");
        }

        // Kalkulasi ulang saat update
        $nominal = intval($request['nominal_bayar']);
        $bayar = intval($request['jumlah_bayar']);
        $kembalian = $bayar - $nominal;
        $status = ($bayar >= $nominal) ? 'Sudah Lunas' : 'Belum Lunas';

        $pembayaran = new Pembayaran();
        $pembayaran->setIdPembayaran($request['id_pembayaran']);
        $pembayaran->setStatus($status);
        $pembayaran->setNisn($request['nisn']);
        $pembayaran->setTglBayar($request['tgl_bayar'] !== '' ? $request['tgl_bayar'] : null);
        $pembayaran->setTglTerakhirBayar($request['tgl_terakhir_bayar'] !== '' ? $request['tgl_terakhir_bayar'] : null);
        $pembayaran->setBatasPembayaran($request['batas_pembayaran'] !== '' ? $request['batas_pembayaran'] : null);
        $pembayaran->setJumlahBulan($request['jumlah_bulan']);
        $pembayaran->setIdSpp($request['id_spp']);
        $pembayaran->setNominalBayar(strval($nominal));
        $pembayaran->setJumlahBayar(strval($bayar));
        $pembayaran->setKembalian(strval($kembalian >= 0 ? $kembalian : 0));

        return $this->pembayaranRepository->update($pembayaran);
    }

    public function hapusPembayaran(string $id_pembayaran): void
    {
        $this->pembayaranRepository->delete($id_pembayaran);
    }
}