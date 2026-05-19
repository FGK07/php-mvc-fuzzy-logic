<?php

namespace Kuncoro\FuzzyLogicNilai\Repository;

use Kuncoro\FuzzyLogicNilai\Model\Hasil;
use PDO;

class HasilRepository
{
    private \PDO $connection;

    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Hasil $hasil): Hasil
    {
        $sql = 'INSERT INTO ' . Hasil::TABLE . ' (siswa_id, rata_rata, fuzzy_result) VALUES (:siswa_id, :rata_rata, :fuzzy_result)';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':siswa_id' => $hasil->siswa_id,
            ':rata_rata' => $hasil->rata_rata,
            ':fuzzy_result' => $hasil->fuzzy_result,
        ]);
        $hasil->id = $this->connection->lastInsertId();
        return $hasil;
    }

    public function findBySiswaId(int $siswaId): ?Hasil
    {
        $sql = 'SELECT * FROM ' . Hasil::TABLE . ' WHERE siswa_id = :siswa_id LIMIT 1';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':siswa_id' => $siswaId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $hasil = new Hasil();
        $hasil->id = $row['id'];
        $hasil->siswa_id = $row['siswa_id'];
        $hasil->rata_rata = $row['rata_rata'];
        $hasil->fuzzy_result = $row['fuzzy_result'];
        $hasil->created_at = $row['created_at'];
        $hasil->updated_at = $row['updated_at'];
        return $hasil;
    }

    public function updateOrCreate(Hasil $hasil): Hasil
    {
        $existing = $this->findBySiswaId($hasil->siswa_id);

        if ($existing) {
            $sql = 'UPDATE ' . Hasil::TABLE . ' SET rata_rata = :rata_rata, fuzzy_result = :fuzzy_result, updated_at = NOW() WHERE siswa_id = :siswa_id';
            $stmt = $this->connection->prepare($sql);
            $stmt->execute([
                ':siswa_id' => $hasil->siswa_id,
                ':rata_rata' => $hasil->rata_rata,
                ':fuzzy_result' => $hasil->fuzzy_result,
            ]);
            $hasil->id = $existing->id;
        } else {
            $hasil = $this->create($hasil);
        }

        return $hasil;
    }

    public function findAll(): array
    {
        $sql = 'SELECT h.*, s.nama, s.absen FROM ' . Hasil::TABLE . ' h JOIN siswa s ON s.id = h.siswa_id ORDER BY s.absen ASC';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();
        $result = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $hasil = new Hasil();
            $hasil->id = $row['id'];
            $hasil->siswa_id = $row['siswa_id'];
            $hasil->rata_rata = $row['rata_rata'];
            $hasil->fuzzy_result = $row['fuzzy_result'];
            $hasil->nama = $row['nama'];
            $hasil->absen = $row['absen'];
            $result[] = $hasil;
        }
        return $result;
    }
}
