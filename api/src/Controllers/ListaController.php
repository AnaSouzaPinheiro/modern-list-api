<?php 

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\ListaService;

class ListaController
{
    public function create(Request $request, Response $response)
    {
        $body = $request::body();
        $authorization = $request::authorization();

        $listaService = ListaService::create($authorization, $body);

        if (isset($listaService['error'])) {
            return $response::error($listaService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $listaService
        ], 201);
    }

    public function fetchAll(Request $request, Response $response)
    {
        $authorization = $request::authorization();

        $listaService = ListaService::fetchAll($authorization);

        if (isset($listaService['unauthorized'])) {
            return $response::error($listaService['unauthorized'], 401);
        }

        if (isset($listaService['error'])) {
            return $response::error($listaService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $listaService
        ], 200);
        return;
    }

    public function fetch(Request $request, Response $response, array $id)
    {
        $authorization = $request::authorization();

        $listaService = ListaService::fetch($authorization, $id[0]);

        if (isset($listaService['unauthorized'])) {
            return $response::error($listaService['unauthorized'], 401);
        }

        if (isset($listaService['error'])) {
            return $response::error($listaService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $listaService
        ], 200);
        return;
    }

    public function update(Request $request, Response $response, array $id)
    {
        $authorization = $request::authorization();

        $body = $request::body();

        $listaService = ListaService::update($authorization, $id[0], $body);

        if (isset($listaService['unauthorized'])) {
            return $response::error($listaService['unauthorized'], 401);
        }

        if (isset($listaService['error'])) {
            return $response::error($listaService['error'], 400);
        }

        $response::success($listaService, 200);
        return;
    }

    public function remove(Request $request, Response $response, array $id)
    {
        $authorization = $request::authorization();

        $listaService = ListaService::delete($authorization, $id[0]);

        if (isset($listaService['unauthorized'])) {
            return $response::error($listaService['unauthorized'], 401);
        }

        if (isset($listaService['error'])) {
            return $response::error($listaService['error'], 400);
        }

        $response::success($listaService, 200);
        return;
    }
}