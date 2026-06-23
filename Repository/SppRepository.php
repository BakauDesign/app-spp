<?php
namespace Repository;
use Model\Spp;

interface SppRepository
{
    public function save(Spp $spp): Spp;
    public function findById(string $id_spp): ?Spp;
    public function findAll(): array;
    public function update(Spp $spp): Spp;
    public function delete(string $id_spp): void;
}