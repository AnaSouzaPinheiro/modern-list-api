<?php

namespace App\Models;

use PDO;

class Database
{
    public static function getConnection()
    {
        try {
            $pdo = new PDO(
                "mysql:host=" . $_ENV['db_host'] . ";port=" . $_ENV['db_port'] . ";dbname=" . $_ENV['db_name'],
                $_ENV['db_user'],
                $_ENV['db_pass'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            return $pdo;
        } catch (\PDOException $e) {
            throw new \PDOException("Could not connect to the database.", (int) $e->getCode(), $e);
        }
    }
}
