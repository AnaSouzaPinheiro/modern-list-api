<?php

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\TaskService;

class TaskController
{
    public function create(Request $request, Response $response)
    {
        $body          = $request::body();
        $authorization = $request::authorization();

        $taskService = TaskService::create($authorization, $body);

        if (isset($taskService['error'])) {
            return $response::error($taskService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $taskService
        ], 201);
    }

    public function fetchAll(Request $request, Response $response)
    {
        $authorization = $request::authorization();
        $filters       = $_GET;

        $taskService = TaskService::fetchAll($authorization, $filters);

        if (isset($taskService['unauthorized'])) {
            return $response::error($taskService['unauthorized'], 401);
        }

        if (isset($taskService['error'])) {
            return $response::error($taskService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $taskService
        ], 200);
        return;
    }

    public function fetch(Request $request, Response $response, array $id)
    {
        $authorization = $request::authorization();

        $taskService = TaskService::fetch($authorization, $id[0]);

        if (isset($taskService['unauthorized'])) {
            return $response::error($taskService['unauthorized'], 401);
        }

        if (isset($taskService['error'])) {
            return $response::error($taskService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $taskService
        ], 200);
        return;
    }

    public function update(Request $request, Response $response, array $id)
    {
        $authorization = $request::authorization();
        $body          = $request::body();

        $taskService = TaskService::update($authorization, $id[0], $body);

        if (isset($taskService['unauthorized'])) {
            return $response::error($taskService['unauthorized'], 401);
        }

        if (isset($taskService['error'])) {
            return $response::error($taskService['error'], 400);
        }

        $response::success($taskService, 200);
        return;
    }

    public function remove(Request $request, Response $response, array $id)
    {
        $authorization = $request::authorization();

        $taskService = TaskService::delete($authorization, $id[0]);

        if (isset($taskService['unauthorized'])) {
            return $response::error($taskService['unauthorized'], 401);
        }

        if (isset($taskService['error'])) {
            return $response::error($taskService['error'], 400);
        }

        $response::success($taskService, 200);
        return;
    }
}
