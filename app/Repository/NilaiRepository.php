<?php

namespace Kuncoro\FuzzyLogicNilai\Repository;

use Kuncoro\FuzzyLogicNilai\Model\Nilai;
use PDO;

class NilaiRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Nilai $nilai): Nilai
    {
        $sql = 'INSERT INTO ' . Nilai::TABLE . ' (siswa_id, mata_pelajaran, nilai) VALUES (:siswa_id, :mata_pelajaran, :nilai)';

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            ':siswa_id' => $nilai->siswa_id,
            ':mata_pelajaran' => $nilai->mata_pelajaran,
            ':nilai' => $nilai->nilai,
        ]);

        $nilai->id = $this->connection->lastInsertId();

        return $nilai;
    }

    public function findBySiswaId(int $siswaId): array
    {
        $sql = 'SELECT * FROM ' . Nilai::TABLE . ' WHERE siswa_id = :siswa_id';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':siswa_id' => $siswaId]);
        $result = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $nilai = new Nilai();
            $nilai->id = $row['id'];
            $nilai->siswa_id = $row['siswa_id'];
            $nilai->mata_pelajaran = $row['mata_pelajaran'];
            $nilai->nilai = $row['nilai'];
            $result[] = $nilai;
        }
        return $result;
    }
}
