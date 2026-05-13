<?php

namespace App\Models;

use App\Models\Database;
use PDO;

class Task extends Database
{
    public static function save(string|int $id, array $data)
    {
        $pdo = self::getConnection();

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                INSERT 
                INTO 
                    tasks (fk_user_id, fk_list_id, title, description, due_datetime, favorite)
                VALUES
                    (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $id,
                $data['fk_list_id'],
                $data['title'],
                $data['description'],
                $data['due_datetime'],
                $data['favorite']
            ]);

            $insertTask = $pdo->lastInsertId() > 0 ? true : false;

            if (!empty($data['tags']) && $insertTask) {
                $stmt = $pdo->prepare("
                    INSERT 
                    INTO 
                        task_tags (task_id, tag_id)
                    VALUES
                        (?, ?)
                ");

                $taskId = $pdo->lastInsertId();

                foreach ($data['tags'] as $tag) {
                    $stmt->execute([$taskId, $tag]);
                }
            }

            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }

        return $insertTask;
    }

    public static function findAll(int|string $id, array $filters = [])
    {
        $pdo = self::getConnection();

        $sql = 'SELECT
                tk.id, li.name AS lista, tk.title, tk.description, tk.favorite,
                GROUP_CONCAT(tg.name) AS tags, tk.created_at, tk.due_datetime, tk.completed_at
            FROM
                tasks tk
            LEFT JOIN
                lists li
            ON
                li.id = tk.fk_list_id
            LEFT JOIN
                task_tags tt
            ON
                tt.task_id = tk.id
            LEFT JOIN
                tags tg
            ON
                tg.id = tt.tag_id
        ';

        $where  = ['tk.fk_user_id = ?'];
        $params = [$id];

        if (!empty($filters['search'])) {
            $where[]  = '(tk.title LIKE ? OR tk.description LIKE ?)';
            $search   = "%{$filters['search']}%";
            $params[] = $search;
            $params[] = $search;
        }

        if (!empty($filters['list_id'])) {
            $where[]  = 'tk.fk_list_id = ?';
            $params[] = $filters['list_id'];
        }

        if (!empty($filters['status'])) {
            if ($filters['status'] === 'c') {
                $where[] = 'tk.completed_at IS NOT NULL';
            } elseif ($filters['status'] === 'p') {
                $where[] = 'tk.completed_at IS NULL';
            }
        }

        if (!empty($filters['date'])) {
            $where[] = '(
                DATE(tk.due_datetime) = ?
                OR (DATE(tk.created_at) = ? AND tk.due_datetime IS NULL)
                OR DATE(tk.completed_at) = ?
            )';
            $params[] = $filters['date'];
            $params[] = $filters['date'];
            $params[] = $filters['date'];
        }

        if (!empty($filters['view'])) {
            switch ($filters['view']) {
                case 'today':
                    $where[] = 'tk.completed_at IS NULL
                        AND (
                            DATE(tk.due_datetime) = CURDATE()
                            OR tk.due_datetime IS NULL
                        )';
                    break;
                case 'upcoming':
                    $where[] = '(tk.completed_at IS NULL AND tk.due_datetime > NOW())';
                    break;
                case 'overdue':
                    $where[] = '(tk.due_datetime < NOW() AND tk.completed_at IS NULL)';
                    break;
                case 'all':
                    $where[] = '(tk.completed_at IS NULL)';
                    break;
                case 'completed':
                    $where[] = '(tk.completed_at IS NOT NULL)';
                    break;
                case 'inbox':
                    $where[] = '(tk.due_datetime IS NULL AND tk.completed_at IS NULL)';
                    break;
            }
        }

        $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' GROUP BY tk.id';

        $allowedOrders = [
            'due_asc'      => 'due_datetime ASC',
            'due_desc'     => 'due_datetime DESC',
            'favorite'     => 'favorite DESC',
            'created_desc' => 'created_at DESC',
            'created_asc'  => 'created_at ASC',
        ];

        if (!empty($filters['order']) && isset($allowedOrders[$filters['order']])) {
            $sql .= ' ORDER BY ' . $allowedOrders[$filters['order']];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int|string $idUser, int|string $id)
    {
        $pdo = self::getConnection();

        $stmt = $pdo->prepare("
            SELECT 
                tk.id, li.name AS lista, tk.title, tk.description, tk.due_datetime, tk.favorite, tk.created_at, tk.favorite, GROUP_CONCAT(tg.name) AS tags
            FROM 
                tasks tk
            LEFT JOIN 
                lists li 
            ON 
                li.id = tk.fk_list_id
            LEFT JOIN 
                task_tags tt 
            ON 
                tt.task_id = tk.id
            LEFT JOIN 
                tags tg 
            ON 
                tg.id = tt.tag_id
            WHERE 
                tk.fk_user_id = ? AND tk.id = ?
        ");

        $stmt->execute([$idUser, $id]);

        if ($stmt->rowCount() < 1) return false;

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update(int|string $idUser, int|string $idTask, array $data)
    {
        $pdo = self::getConnection();

        $fields = [];
        $values = [];

        if (isset($data['fk_list_id'])) {
            $fields[] = 'fk_list_id = ?';
            $values[] = $data['fk_list_id'];
        }

        if (isset($data['title'])) {
            $fields[] = 'title = ?';
            $values[] = $data['title'];
        }

        if (isset($data['description'])) {
            $fields[] = 'description = ?';
            $values[] = $data['description'];
        }

        if (isset($data['due_datetime'])) {
            $fields[] = 'due_datetime = ?';
            $values[] = $data['due_datetime'];
        }

        if (isset($data['favorite'])) {
            $fields[] = 'favorite = ?';
            $values[] = $data['favorite'];
        }

        if (empty($fields) && !array_key_exists('tags', $data)) {
            return true;
        }

        $pdo->beginTransaction();

        try {

            if (!empty($fields)) {
                $sql = "UPDATE tasks SET " . implode(', ', $fields) . " WHERE fk_user_id = ? AND id = ?";

                $updateValues = $values;
                $updateValues[] = $idUser;
                $updateValues[] = $idTask;

                $stmt = $pdo->prepare($sql);
                $stmt->execute($updateValues);
            }

            if (array_key_exists('tags', $data)) {

                $stmt = $pdo->prepare('DELETE FROM task_tags WHERE task_id = ?');
                $stmt->execute([$idTask]);

                if (!empty($data['tags'])) {
                    $stmt = $pdo->prepare('INSERT INTO task_tags (task_id, tag_id) VALUES (?, ?)');

                    foreach ($data['tags'] as $tag) {
                        $stmt->execute([$idTask, $tag]);
                    }
                }
            }

            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }

        return true;
    }

    public static function delete(int|string $idUser, int|string $idTask)
    {
        $pdo = self::getConnection();

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('
                DELETE 
                FROM 
                    tasks
                WHERE 
                    fk_user_id = ? AND id = ?
            ');

            $stmt->execute([$idUser, $idTask]);

            $stmt = $pdo->prepare('
                DELETE 
                FROM 
                    task_tags
                WHERE 
                    task_id = ?
            ');

            $stmt->execute([$idTask]);

            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }

        return true;
    }
}
