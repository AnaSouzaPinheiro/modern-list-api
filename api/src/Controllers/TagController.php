<?php 

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\TagService;

class TagController
{
    public function create(Request $request, Response $response)
    {
        $body = $request::body();
        $authorization = $request::authorization();

        $tagService = TagService::create($authorization, $body);

        if (isset($tagService['error'])) {
            return $response::error($tagService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $tagService
        ], 201);
    }

    public function fetchAll(Request $request, Response $response)
    {
        $authorization = $request::authorization();

        $tagService = TagService::fetchAll($authorization);

        if (isset($tagService['unauthorized'])) {
            return $response::error($tagService['unauthorized'], 401);
        }

        if (isset($tagService['error'])) {
            return $response::error($tagService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $tagService
        ], 200);
        return;
    }

    public function fetch(Request $request, Response $response, array $id)
    {
        $authorization = $request::authorization();

        $tagService = TagService::fetch($authorization, $id[0]);

        if (isset($tagService['unauthorized'])) {
            return $response::error($tagService['unauthorized'], 401);
        }

        if (isset($tagService['error'])) {
            return $response::error($tagService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $tagService
        ], 200);
        return;
    }

    public function update(Request $request, Response $response, array $id)
    {
        $authorization = $request::authorization();

        $body = $request::body();

        $tagService = TagService::update($authorization, $id[0], $body);

        if (isset($tagService['unauthorized'])) {
            return $response::error($tagService['unauthorized'], 401);
        }

        if (isset($tagService['error'])) {
            return $response::error($tagService['error'], 400);
        }

        $response::success($tagService, 200);
        return;
    }

    public function remove(Request $request, Response $response, array $id)
    {
        $authorization = $request::authorization();

        $tagService = TagService::delete($authorization, $id[0]);

        if (isset($tagService['unauthorized'])) {
            return $response::error($tagService['unauthorized'], 401);
        }

        if (isset($tagService['error'])) {
            return $response::error($tagService['error'], 400);
        }

        $response::success($tagService, 200);
        return;
    }
}