<?php

namespace Kuncoro\FuzzyLogicNilai\Model;

class Hasil
{
    const TABLE = 'hasil';

    public int $id;

    public int $siswa_id;

    public float $rata_rata;

    public string $fuzzy_result;

    public string $created_at;

    public string $updated_at;

    // property dari JOIN
    public string $nama;
    
    public int $absen;
}