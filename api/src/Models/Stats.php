<?php

namespace App\Models;

use App\Models\Database;
use PDO;

class Stats extends Database
{

    public static function getTodayStats(int|string $id)
    {
        $pdo = self::getConnection();

        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) AS total,
                
                SUM(CASE WHEN completed_at IS NOT NULL THEN 1 ELSE 0 END) AS completed,
                
                SUM(CASE WHEN completed_at IS NULL THEN 1 ELSE 0 END) AS pending,

                COALESCE(
                    (
                        SUM(CASE WHEN completed_at IS NOT NULL THEN 1 ELSE 0 END)
                        / NULLIF(COUNT(*), 0)
                    ) * 100,
                    0
                ) AS productivity

            FROM tasks

            WHERE fk_user_id = ?
            AND due_datetime >= CURDATE()
            AND due_datetime < CURDATE() + INTERVAL 1 DAY
        ");

        $stmt->execute([$id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getWeekStats(int|string $id)
    {
        $pdo = self::getConnection();

        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) AS total,

                SUM(CASE WHEN completed_at IS NOT NULL THEN 1 ELSE 0 END) AS completed,

                SUM(CASE WHEN completed_at IS NULL THEN 1 ELSE 0 END) AS pending,

                COALESCE(
                    ROUND(
                        (
                            SUM(CASE WHEN completed_at IS NOT NULL THEN 1 ELSE 0 END)
                            / NULLIF(COUNT(*), 0)
                        ) * 100,
                        2
                    ),
                    0
                ) AS productivity

            FROM tasks

            WHERE fk_user_id = ?
            AND due_datetime >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
            AND due_datetime < DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY) + INTERVAL 7 DAY
        ");

        $stmt->execute([$id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
