<?php

namespace App\Services;

use App\Http\JWT;
use App\Utils\Validator;
use Exception;
use PDOException;
use App\Models\Task;

class TaskService
{
    public static function create(mixed $authorization, array $data)
    {
        try {
            if (isset($authorization['error'])) {
                return ['unauthorized' => $authorization['error']];
            }

            $userFromJWT = JWT::verify($authorization);

            if (!$userFromJWT) return ['unauthorized' => "Please, login to access this resource."];

            $rules = [
                'fk_list_id'   => 'required',
                'title'        => 'required',
                'description'  => 'optional',
                'favorite'     => 'optional',
                'tags'         => 'optional',
                'due_datetime' => 'optional',
                'completed_at' => 'optional'
            ];

            $fields = Validator::validateCreate($rules, $data);

            $task = Task::save($userFromJWT['id'], $fields);

            if (!$task) return ['error' => 'Sorry, we could not create this task.'];

            return "Task created successfully!";
        } catch (PDOException $e) {
            if ($e->errorInfo[0] === '08006') return ['error' => 'Sorry, we could not connect to the database.'];
            if ($e->errorInfo[0] === '23505') return ['error' => 'Sorry, task already exists.'];
            return ['error' => $e->getMessage()];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public static function fetchAll(mixed $authorization, array $filters = [])
    {
        try {
            if (isset($authorization['error'])) {
                return ['unauthorized' => $authorization['error']];
            }

            $userFromJWT = JWT::verify($authorization);

            if (!$userFromJWT) return ['unauthorized' => "Please, login to access this resource."];

            $tasks = Task::findAll($userFromJWT['id'], $filters);

            if ($tasks === false) return ['error' => 'Sorry, we could not find the tasks.'];

            return $tasks;
        } catch (PDOException $e) {
            if ($e->errorInfo[0] === '08006') return ['error' => 'Sorry, we could not connect to the database.'];
            return ['error' => $e->errorInfo[0]];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public static function fetch(mixed $authorization, int $id)
    {
        try {
            if (isset($authorization['error'])) {
                return ['unauthorized' => $authorization['error']];
            }

            $userFromJWT = JWT::verify($authorization);

            if (!$userFromJWT) return ['unauthorized' => "Please, login to access this resource."];

            $task = Task::find($userFromJWT['id'], $id);

            if (!$task) return ['error' => 'Sorry, we could not find this task.'];

            return $task;
        } catch (PDOException $e) {
            if ($e->errorInfo[0] === '08006') return ['error' => 'Sorry, we could not connect to the database.'];
            return ['error' => $e->errorInfo[0]];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public static function update(mixed $authorization, int $id, array $data)
    {
        try {
            if (isset($authorization['error'])) {
                return ['unauthorized' => $authorization['error']];
            }

            $userFromJWT = JWT::verify($authorization);

            if (!$userFromJWT) return ['unauthorized' => "Please, login to access this resource."];

            $rules = [
                'fk_list_id'   => 'required',
                'title'        => 'required',
                'description'  => 'optional',
                'favorite'     => 'required',
                'tags'         => 'optional',
                'due_datetime' => 'optional',
                'completed_at' => 'optional'
            ];

            $fields = Validator::validateUpdate($rules, $data);

            $task = Task::update($userFromJWT['id'], $id, $fields);

            if (!$task) return ['error' => 'Sorry, we could not update this task.'];

            return "Task updated successfully!";
        } catch (PDOException $e) {
            if ($e->errorInfo[0] === '08006') return ['error' => 'Sorry, we could not connect to the database.'];
            return ['error' => $e->getMessage()];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public static function delete(mixed $authorization, int|string $id)
    {
        try {
            if (isset($authorization['error'])) {
                return ['unauthorized' => $authorization['error']];
            }

            $userFromJWT = JWT::verify($authorization);

            if (!$userFromJWT) return ['unauthorized' => "Please, login to access this resource."];

            $task = Task::delete($userFromJWT['id'], $id);

            if (!$task) return ['error' => 'Sorry, we could not delete this task.'];

            return "Task deleted successfully!";
        } catch (PDOException $e) {
            if ($e->errorInfo[0] === '08006') return ['error' => 'Sorry, we could not connect to the database.'];
            return ['error' => $e->getMessage()];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
