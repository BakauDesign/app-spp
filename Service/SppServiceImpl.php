<?php
namespace Service;
use Model\Spp;
use Repository\SppRepository;
use Exception;

class SppServiceImpl implements SppService
{
    private SppRepository $sppRepository;

    public function __construct(SppRepository $sppRepository)
    {
        $this->sppRepository = $sppRepository;
    }

    public function tambahSpp(array $request): Spp
    {
        if (empty($request['id_spp']) || empty($request['tahun']) || empty($request['nominal'])) {
            throw new Exception("Validasi Gagal: Semua form wajib diisi!");
        }

        $cekSpp = $this->sppRepository->findById($request['id_spp']);
        if ($cekSpp != null) {
            throw new Exception("Validasi Gagal: ID SPP sudah terdaftar!");
        }

        $spp = new Spp();
        $spp->setIdSpp($request['id_spp']);
        $spp->setTahun((int)$request['tahun']);
        $spp->setNominal($request['nominal']);

        return $this->sppRepository->save($spp);
    }

    public function getSpp(string $id_spp): ?Spp
    {
        return $this->sppRepository->findById($id_spp);
    }

    public function getAllSpp(): array
    {
        return $this->sppRepository->findAll();
    }

    public function updateSpp(array $request): Spp
    {
        $cekSpp = $this->sppRepository->findById($request['id_spp']);
        if ($cekSpp == null) throw new Exception("Validasi Gagal: Data SPP tidak ditemukan!");

        $spp = new Spp();
        $spp->setIdSpp($request['id_spp']);
        $spp->setTahun((int)$request['tahun']);
        $spp->setNominal($request['nominal']);

        return $this->sppRepository->update($spp);
    }

    public function hapusSpp(string $id_spp): void
    {
        $this->sppRepository->delete($id_spp);
    }
}