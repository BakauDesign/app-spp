<?php
namespace Model;

/**
 * Class Spp (Entity)
 */
class Spp
{
    private string $id_spp;
    private int $tahun;
    private string $nominal;

    public function getIdSpp(): string { return $this->id_spp; }
    public function setIdSpp(string $id_spp): void { $this->id_spp = $id_spp; }

    public function getTahun(): int { return $this->tahun; }
    public function setTahun(int $tahun): void { $this->tahun = $tahun; }

    public function getNominal(): string { return $this->nominal; }
    public function setNominal(string $nominal): void { $this->nominal = $nominal; }
}