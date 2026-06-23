<?php
namespace Repository;
use Model\Petugas;

interface PetugasRepository
{
    public function save(Petugas $petugas): Petugas;
    public function findById(string $id_petugas): ?Petugas;
    public function findAll(): array;
    public function update(Petugas $petugas): Petugas;
    public function delete(string $id_petugas): void;
}