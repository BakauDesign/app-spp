<?php
namespace Service;
use Repository\CekPembayaranRepository;
use Exception;

class CekPembayaranServiceImpl implements CekPembayaranService
{
    private CekPembayaranRepository $cekRepository;

    public function __construct(CekPembayaranRepository $cekRepository)
    {
        $this->cekRepository = $cekRepository;
    }

    public function getAllCek(): array
    {
        return $this->cekRepository->findAll();
    }

    public function cariBerdasarkanNisn(string $nisn): array
    {
        // Troubleshooting & Validasi: Pastikan NISN tidak mengandung spasi atau karakter aneh sebelum dikirim ke DB
        $cleanNisn = trim(htmlspecialchars($nisn));
        
        if (empty($cleanNisn)) {
            throw new Exception("NISN tidak boleh kosong untuk melakukan pencarian.");
        }

        return $this->cekRepository->findByNisn($cleanNisn);
    }
}