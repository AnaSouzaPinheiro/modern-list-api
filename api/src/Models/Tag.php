<?php

namespace App\Models;

use App\Models\Database;
use PDO;

class Tag extends Database
{
    public static function save(int|string $id, array $data)
    {
        $pdo = self::getConnection();

        $stmt = $pdo->prepare("
            INSERT 
            INTO 
                tags (fk_user_id, name, color)
            VALUES
                (?, ?, ?)
        ");

        $stmt->execute([
            $id,
            $data['name'],
            $data['color'],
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
                tags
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
                tags
            WHERE 
                fk_user_id = ? AND id = ?
        ");

        $stmt->execute([$idUser, $id]);

        if ($stmt->rowCount() < 1) return false;

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update(int|string $idUser, int|string $idTag, array $data)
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

        if (empty($fields)) {
            return true;
        }

        $sql = "UPDATE tags SET " . implode(', ', $fields) . " WHERE fk_user_id = ? AND id = ?";

        $updateValues = $values;
        $updateValues[] = $idUser;
        $updateValues[] = $idTag;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($updateValues);

        return $stmt->rowCount() > 0 ? true : false;
    }

    public static function delete(int|string $idUser, int|string $idTag)
    {
        $pdo = self::getConnection();

        $stmt = $pdo->prepare('
            DELETE 
            FROM 
                tags
            WHERE 
                fk_user_id = ? AND id = ?
        ');

        $stmt->execute([$idUser, $idTag]);

        return $stmt->rowCount() > 0 ? true : false;
    }
}