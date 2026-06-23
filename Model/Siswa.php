<?php

namespace Model;

/**
 * Class Siswa (Entity / Model)
 * Bertugas merepresentasikan struktur data dari tabel_siswa.
 */
class Siswa
{
    private string $nisn;
    private string $nis;
    private string $nama;
    private string $id_kelas;
    private string $nama_kelas;
    private string $alamat;
    private string $no_telp;
    private string $id_spp;

    // --- Getters dan Setters ---
    // Digunakan untuk mengambil dan mengisi data ke dalam object secara aman (Encapsulation)

    public function getNisn(): string { return $this->nisn; }
    public function setNisn(string $nisn): void { $this->nisn = $nisn; }

    public function getNis(): string { return $this->nis; }
    public function setNis(string $nis): void { $this->nis = $nis; }

    public function getNama(): string { return $this->nama; }
    public function setNama(string $nama): void { $this->nama = $nama; }

    public function getIdKelas(): string { return $this->id_kelas; }
    public function setIdKelas(string $id_kelas): void { $this->id_kelas = $id_kelas; }

    public function getNamaKelas(): string { return $this->nama_kelas; }
    public function setNamaKelas(string $nama_kelas): void { $this->nama_kelas = $nama_kelas; }

    public function getAlamat(): string { return $this->alamat; }
    public function setAlamat(string $alamat): void { $this->alamat = $alamat; }

    public function getNoTelp(): string { return $this->no_telp; }
    public function setNoTelp(string $no_telp): void { $this->no_telp = $no_telp; }

    public function getIdSpp(): string { return $this->id_spp; }
    public function setIdSpp(string $id_spp): void { $this->id_spp = $id_spp; }
}