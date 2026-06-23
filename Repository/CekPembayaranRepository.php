<?php
namespace Repository;
use Model\CekPembayaran;

interface CekPembayaranRepository
{
    public function findAll(): array;
    // Mengembalikan array karena satu NISN bisa memiliki banyak riwayat cek/pembayaran
    public function findByNisn(string $nisn): array; 
}