<?php

namespace App\Models;

use App\Models\Database;
use PDO;

class Lista extends Database
{
    public static function save(int|string $id, array $data)
    {
        $pdo = self::getConnection();

        $stmt = $pdo->prepare("
            INSERT 
            INTO 
                lists (fk_user_id, name, color)
            VALUES
                (?, ?, ?)
        ");

        $stmt->execute([
            $id,
            $data['name'],
            $data['color']
        ]);

        return $pdo->lastInsertId() > 0 ? true : false;
    }

    public static function findAll(int|string $id)
    {
        $pdo = self::getConnection();

        $stmt = $pdo->prepare("
            SELECT 
                *
            FROM 
                lists
            WHERE 
                fk_user_id = ?
        ");

        $stmt->execute([$id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int|string $idUser, int|string $id)
    {
        $pdo = self::getConnection();

        $stmt = $pdo->prepare("
            SELECT 
                *
            FROM 
                lists
            WHERE 
                fk_user_id = ? AND id = ?
        ");

        $stmt->execute([$idUser, $id]);

        if ($stmt->rowCount() < 1) return false;

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update(int|string $idUser, int|string $idList, array $data)
    {
        $pdo = self::getConnection();

        $fields = [];
        $values = [];

        if (isset($data['name'])) {
            $fields[] = 'name = ?';
            $values[] = $data['name'];
        }
        if (isset($data['color'])) {
            $fields[] = 'color = ?';
            $values[] = $data['color'];
        }
        
        if (!empty($fields)) {
                $sql = "UPDATE lists SET " . implode(', ', $fields) . " WHERE fk_user_id = ? AND id = ?";

                $updateValues = $values;
                $updateValues[] = $idUser;
                $updateValues[] = $idList;

                $stmt = $pdo->prepare($sql);
                $stmt->execute($updateValues);
        }

        return $stmt->rowCount() > 0 ? true : false;
    }

    public static function delete(int|string $idUser, int|string $idList)
    {
        $pdo = self::getConnection();

        $stmt = $pdo->prepare('
            DELETE 
            FROM 
                lists
            WHERE 
                fk_user_id = ? AND id = ?
        ');

        $stmt->execute([$idUser, $idList]);

        return $stmt->rowCount() > 0 ? true : false;
    }
}