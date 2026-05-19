<?php

namespace Kuncoro\FuzzyLogicNilai\Repository;

use Kuncoro\FuzzyLogicNilai\Model\Siswa;
use PDO;

class SiswaRepository
{
    private \PDO $connection;

    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Siswa $siswa): Siswa
    {
        $sql = 'INSERT INTO ' . Siswa::TABLE . ' (nama, absen) VALUES (:nama, :absen)';
        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            ':nama' => $siswa->nama,
            ':absen' => $siswa->absen,
        ]);

        $siswa->id = $this->connection->lastInsertId();
        return $siswa;
    }

    public function findAll(): array
    {
        $sql = 'SELECT * FROM ' . Siswa::TABLE;
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();
        $result = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $siswa = new Siswa();
            $siswa->id = $row['id'];
            $siswa->nama = $row['nama'];
            $siswa->absen = $row['absen'];
            $siswa->created_at = $row['created_at'];
            $siswa->updated_at = $row['updated_at'];
            $result[] = $siswa;
        }
        return $result;
    }

    public function findById(int $id): ?Siswa
    {
        $sql = 'SELECT * FROM ' . Siswa::TABLE . ' WHERE id = :id LIMIT 1';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':id' => $id,
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $siswa = new Siswa();
        $siswa->id = $row['id'];
        $siswa->nama = $row['nama'];
        $siswa->absen = $row['absen'];
        $siswa->created_at = $row['created_at'];
        $siswa->updated_at = $row['updated_at'];

        return $siswa;
    }

    public function update(Siswa $siswa): Siswa
    {
        $sql = 'UPDATE ' . Siswa::TABLE . ' SET nama = :nama, absen = :absen, updated_at = NOW() WHERE id = :id ';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':id' => $siswa->id,
            ':nama' => $siswa->nama,
            ':absen' => $siswa->absen,
        ]);
        return $siswa;
    }

    public function delete(int $id): void
    {
        $sql = 'DELETE FROM ' . Siswa::TABLE . ' WHERE id = :id';
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':id' => $id,
        ]);
    }
}
