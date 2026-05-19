<?php

namespace Kuncoro\FuzzyLogicNilai\Model;

class Siswa
{
    public const TABLE = 'siswa';

    public ?int $id = null;

    public string $nama;

    public int $absen;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public array $nilais = [];
}