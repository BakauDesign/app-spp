<?php

namespace Repository;

use Model\Siswa;

/**
 * Interface SiswaRepository
 * Kontrak standar untuk fungsi-fungsi database siswa.
 */
interface SiswaRepository
{
    public function save(Siswa $siswa): Siswa;
    public function findById(string $nisn): ?Siswa;
    public function findAll(): array;
    public function update(Siswa $siswa): Siswa;
    public function delete(string $nisn): void;
}