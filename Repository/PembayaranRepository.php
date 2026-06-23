<?php
namespace Repository;

use Model\Pembayaran;

interface PembayaranRepository
{
    public function save(Pembayaran $pembayaran): Pembayaran;
    public function findById(string $id_pembayaran): ?Pembayaran;
    public function findAll(): array;
    public function update(Pembayaran $pembayaran): Pembayaran;
    public function delete(string $id_pembayaran): void;
}