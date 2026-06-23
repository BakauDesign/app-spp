<?php
namespace Service;

use Model\Pembayaran;

interface PembayaranService
{
    public function tambahPembayaran(array $request): Pembayaran;
    public function getPembayaran(string $id_pembayaran): ?Pembayaran;
    public function getAllPembayaran(): array;
    public function updatePembayaran(array $request): Pembayaran;
    public function hapusPembayaran(string $id_pembayaran): void;
}