<?php
namespace Service;

interface CekPembayaranService
{
    public function getAllCek(): array;
    public function cariBerdasarkanNisn(string $nisn): array;
}