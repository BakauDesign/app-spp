<?php
namespace Service;
use Model\Petugas;

interface PetugasService
{
    public function tambahPetugas(array $request): Petugas;
    public function getPetugas(string $id_petugas): ?Petugas;
    public function getAllPetugas(): array;
    public function updatePetugas(array $request): Petugas;
    public function hapusPetugas(string $id_petugas): void;
}