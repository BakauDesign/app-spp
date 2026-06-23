<?php

namespace Model;

/**
 * Class CekPembayaran (Entity)
 * Merepresentasikan struktur data dari tabel_cek_pembayaran.
 */
class CekPembayaran
{
    private string $nisn;
    private ?string $tgl_terakhir_bayar;
    private ?string $tgl_sekarang;
    private string $status_pembayaran;
    private string $jumlah_bulan;
    private string $nama;
    private string $no_telp;

    // --- Getters dan Setters ---

    public function getNisn(): string { return $this->nisn; }
    public function setNisn(string $nisn): void { $this->nisn = $nisn; }

    public function getTglTerakhirBayar(): ?string { return $this->tgl_terakhir_bayar; }
    public function setTglTerakhirBayar(?string $tgl_terakhir_bayar): void { $this->tgl_terakhir_bayar = $tgl_terakhir_bayar; }

    public function getTglSekarang(): ?string { return $this->tgl_sekarang; }
    public function setTglSekarang(?string $tgl_sekarang): void { $this->tgl_sekarang = $tgl_sekarang; }

    public function getStatusPembayaran(): string { return $this->status_pembayaran; }
    public function setStatusPembayaran(string $status_pembayaran): void { $this->status_pembayaran = $status_pembayaran; }

    public function getJumlahBulan(): string { return $this->jumlah_bulan; }
    public function setJumlahBulan(string $jumlah_bulan): void { $this->jumlah_bulan = $jumlah_bulan; }

    public function getNama(): string { return $this->nama; }
    public function setNama(string $nama): void { $this->nama = $nama; }

    public function getNoTelp(): string { return $this->no_telp; }
    public function setNoTelp(string $no_telp): void { $this->no_telp = $no_telp; }
}