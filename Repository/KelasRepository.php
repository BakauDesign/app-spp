<?php

namespace Repository;

use Model\Kelas;

/**
 * Interface KelasRepository
 * Kontrak standar untuk akses data kelas.
 */
interface KelasRepository
{
    public function save(Kelas $kelas): Kelas;
    public function findById(string $id_kelas): ?Kelas;
    public function findAll(): array;
    public function update(Kelas $kelas): Kelas;
    public function delete(string $id_kelas): void;
}