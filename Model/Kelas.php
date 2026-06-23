<?php

namespace Model;

/**
 * Class Kelas (Entity)
 * Merepresentasikan struktur data dari tabel_kelas di database.
 */
class Kelas
{
    private string $id_kelas;
    private string $nama_kelas;
    private string $komp_keahlian;

    // --- Getters dan Setters ---
    
    public function getIdKelas(): string { return $this->id_kelas; }
    public function setIdKelas(string $id_kelas): void { $this->id_kelas = $id_kelas; }

    public function getNamaKelas(): string { return $this->nama_kelas; }
    public function setNamaKelas(string $nama_kelas): void { $this->nama_kelas = $nama_kelas; }

    public function getKompKeahlian(): string { return $this->komp_keahlian; }
    public function setKompKeahlian(string $komp_keahlian): void { $this->komp_keahlian = $komp_keahlian; }
}