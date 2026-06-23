<?php
namespace Service;
use Model\Spp;

interface SppService
{
    public function tambahSpp(array $request): Spp;
    public function getSpp(string $id_spp): ?Spp;
    public function getAllSpp(): array;
    public function updateSpp(array $request): Spp;
    public function hapusSpp(string $id_spp): void;
}