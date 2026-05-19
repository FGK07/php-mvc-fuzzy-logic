<?php

namespace Kuncoro\FuzzyLogicNilai\Model;

class Nilai
{
    public const TABLE = 'nilai';

    public ?int $id = null;

    public int $siswa_id;

    public string $mata_pelajaran;

    public int $nilai;

    public ?string $created_at = null;

    public ?string $updated_at = null;
}