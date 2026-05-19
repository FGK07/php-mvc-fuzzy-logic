<?php

namespace Kuncoro\FuzzyLogicNilai\Service;

use Kuncoro\FuzzyLogicNilai\Model\Hasil;
use Kuncoro\FuzzyLogicNilai\Repository\HasilRepository;
use Kuncoro\FuzzyLogicNilai\Repository\NilaiRepository;
use Kuncoro\FuzzyLogicNilai\Repository\SiswaRepository;

class FuzzyService
{
    private SiswaRepository $siswaRepository;
    private NilaiRepository $nilaiRepository;
    private HasilRepository $hasilRepository;

    public function __construct(SiswaRepository $siswaRepository, NilaiRepository $nilaiRepository, HasilRepository $hasilRepository)
    {
        $this->siswaRepository = $siswaRepository;
        $this->nilaiRepository = $nilaiRepository;
        $this->hasilRepository = $hasilRepository;
    }

    public function hitungFuzzy(float $rataRata): string
    {
        // Fuzzifikasi - hitung derajat keanggotaan
        $derajatBaik = $this->derajatBaik($rataRata);
        $derajatSedang = $this->derajatSedang($rataRata);
        $derajatBuruk = $this->derajatBuruk($rataRata);

        // Defuzzifikasi - ambil nilai tertinggi
        $max = max($derajatBaik, $derajatSedang, $derajatBuruk);

        if ($max === $derajatBaik) {
            return 'Baik';
        }
        if ($max === $derajatSedang) {
            return 'Sedang';
        }
        return 'Buruk';
    }

    // Derajat keanggotaan BAIK: naik dari 80 ke 90, penuh di atas 90
    private function derajatBaik(float $nilai): float
    {
        if ($nilai >= 90) {
            return 1.0;
        }
        if ($nilai >= 80) {
            return ($nilai - 80) / 10;
        }
        return 0.0;
    }

    // Derajat keanggotaan SEDANG: puncak di 85, turun ke 80 dan 90
    private function derajatSedang(float $nilai): float
    {
        if ($nilai >= 80 && $nilai <= 85) {
            return ($nilai - 80) / 5;
        }
        if ($nilai > 85 && $nilai <= 90) {
            return (90 - $nilai) / 5;
        }
        return 0.0;
    }

    // Derajat keanggotaan BURUK: penuh di bawah 80, turun dari 80 ke 90
    private function derajatBuruk(float $nilai): float
    {
        if ($nilai <= 80) {
            return 1.0;
        }
        if ($nilai <= 90) {
            return (90 - $nilai) / 10;
        }
        return 0.0;
    }

    public function prosesSemuaSiswa(): void
    {
        $siswas = $this->siswaRepository->findAll();

        foreach ($siswas as $siswa) {
            $nilais = $this->nilaiRepository->findBySiswaId($siswa->id);

            if (empty($nilais)) {
                continue;
            }

            $total = array_sum(array_map(fn($n) => $n->nilai, $nilais));
            $rataRata = $total / count($nilais);

            $fuzzyResult = $this->hitungFuzzy($rataRata);

            $hasil = new Hasil();
            $hasil->siswa_id = $siswa->id;
            $hasil->rata_rata = round($rataRata, 2);
            $hasil->fuzzy_result = $fuzzyResult;

            $this->hasilRepository->updateOrCreate($hasil);
        }
    }

    public function getAll(): array
    {
        return $this->hasilRepository->findAll();
    }
}
