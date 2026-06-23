<?php

namespace Model;

/**
 * Class Pembayaran (Entity)
 * Merepresentasikan struktur data dari tabel_pembayaran.
 */
class Pembayaran
{
    private string $id_pembayaran;
    private string $status;
    private string $nisn;
    private ?string $tgl_bayar = null; // Bisa null jika belum dibayar
    private ?string $tgl_terakhir_bayar = null;
    private ?string $batas_pembayaran = null;
    private string $jumlah_bulan;
    private string $id_spp;
    private string $nominal_bayar;
    private string $jumlah_bayar;
    private string $kembalian;

    // --- Getters dan Setters ---
    
    public function getIdPembayaran(): string { return $this->id_pembayaran; }
    public function setIdPembayaran(string $id_pembayaran): void { $this->id_pembayaran = $id_pembayaran; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }

    public function getNisn(): string { return $this->nisn; }
    public function setNisn(string $nisn): void { $this->nisn = $nisn; }

    public function getTglBayar(): ?string { return $this->tgl_bayar; }
    public function setTglBayar(?string $tgl_bayar): void { $this->tgl_bayar = $tgl_bayar; }

    public function getTglTerakhirBayar(): ?string { return $this->tgl_terakhir_bayar; }
    public function setTglTerakhirBayar(?string $tgl_terakhir_bayar): void { $this->tgl_terakhir_bayar = $tgl_terakhir_bayar; }

    public function getBatasPembayaran(): ?string { return $this->batas_pembayaran; }
    public function setBatasPembayaran(?string $batas_pembayaran): void { $this->batas_pembayaran = $batas_pembayaran; }

    public function getJumlahBulan(): string { return $this->jumlah_bulan; }
    public function setJumlahBulan(string $jumlah_bulan): void { $this->jumlah_bulan = $jumlah_bulan; }

    public function getIdSpp(): string { return $this->id_spp; }
    public function setIdSpp(string $id_spp): void { $this->id_spp = $id_spp; }

    public function getNominalBayar(): string { return $this->nominal_bayar; }
    public function setNominalBayar(string $nominal_bayar): void { $this->nominal_bayar = $nominal_bayar; }

    public function getJumlahBayar(): string { return $this->jumlah_bayar; }
    public function setJumlahBayar(string $jumlah_bayar): void { $this->jumlah_bayar = $jumlah_bayar; }

    public function getKembalian(): string { return $this->kembalian; }
    public function setKembalian(string $kembalian): void { $this->kembalian = $kembalian; }
}