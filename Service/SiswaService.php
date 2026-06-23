<?php

namespace Service;

use Model\Siswa;

/**
 * Interface SiswaService
 */
interface SiswaService
{
    public function tambahSiswa(array $request): Siswa;
    public function getSiswa(string $nisn): ?Siswa;
    public function getAllSiswa(): array;
    public function updateSiswa(array $request): Siswa;
    public function hapusSiswa(string $nisn): void;
}