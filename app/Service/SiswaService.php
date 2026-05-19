<?php

namespace Kuncoro\FuzzyLogicNilai\Service;

use Exception;
use Kuncoro\FuzzyLogicNilai\Model\Siswa;
use Kuncoro\FuzzyLogicNilai\Repository\SiswaRepository;
use Kuncoro\FuzzyLogicNilai\Repository\NilaiRepository;
use Kuncoro\FuzzyLogicNilai\Model\Nilai;

class SiswaService
{
    private SiswaRepository $siswaRepository;
    private NilaiRepository $nilaiRepository;

    public function __construct(SiswaRepository $siswaRepository, NilaiRepository $nilaiRepository)
    {
        $this->siswaRepository = $siswaRepository;
        $this->nilaiRepository = $nilaiRepository;
    }
    public function create(string $nama, int $absen, string $mataPelajaran, int $nilaiAngka): void
    {
        // validation

        if (trim($nama) === '') {
            throw new \Exception('Nama tidak boleh kosong');
        }

        if ($absen < 0) {
            throw new \Exception('Absen tidak valid');
        }

        if (trim($mataPelajaran) === '') {
            throw new \Exception('Mata pelajaran wajib diisi');
        }

        if ($nilaiAngka < 0) {
            throw new \Exception('Nilai tidak valid');
        }

        /**
         * insert siswa
         */

        $siswa = new Siswa();

        $siswa->nama = $nama;
        $siswa->absen = $absen;

        $savedSiswa = $this->siswaRepository->create($siswa);

        /**
         * insert nilai
         */

        $nilai = new Nilai();

        $nilai->siswa_id = $savedSiswa->id;

        $nilai->mata_pelajaran = $mataPelajaran;

        $nilai->nilai = $nilaiAngka;

        $this->nilaiRepository->create($nilai);
    }

    public function getAll(): array
    {
        $siswas = $this->siswaRepository->findAll();

        foreach ($siswas as $siswa) {
            $siswa->nilais = $this->nilaiRepository->findBySiswaId($siswa->id);
        }

        return $siswas;
    }

    public function getById(int $id): ?Siswa
    {
        return $this->siswaRepository->findById($id);
    }

    public function update(int $id, string $nama, int $absen): Siswa
    {
        $siswa = $this->siswaRepository->findById($id);

        if (!$siswa) {
            throw new Exception('Siswa tidak ditemukan');
        }

        if (trim($nama) == '') {
            throw new Exception('Nama tidak boleh kosong');
        }

        if ($absen < 0) {
            throw new Exception('Absen tidak valid');
        }

        $siswa->nama = $nama;
        $siswa->absen = $absen;

        return $this->siswaRepository->update($siswa);
    }

    public function delete(int $id): void
    {
        $siswa = $this->siswaRepository->findById($id);

        if (!$siswa) {
            throw new Exception('Siswa tidak ditemukan');
        }

        $this->siswaRepository->delete($id);
    }
}
