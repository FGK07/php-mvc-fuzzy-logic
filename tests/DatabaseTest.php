<?php

namespace Kuncoro\FuzzyLogicNilai\Test;

use Kuncoro\FuzzyLogicNilai\Config\Database;
use PHPUnit\Framework\TestCase;

class DatabaseTest extends TestCase
{

    public function testDatabaseConnection()
    {
        $connection = Database::getConnection();
        self::assertNotNull($connection);
    }

    public function testDatabaseConnectionSingleton()
    {
        $connection1 = Database::getConnection();
        $connection2 = Database::getConnection();
        self::assertSame($connection1, $connection2);
    }
}