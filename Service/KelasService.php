<?php

namespace Service;

use Model\Kelas;

interface KelasService
{
    public function tambahKelas(array $request): Kelas;
    public function getKelas(string $id_kelas): ?Kelas;
    public function getAllKelas(): array;
    public function updateKelas(array $request): Kelas;
    public function hapusKelas(string $id_kelas): void;
}