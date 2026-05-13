<?php 

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\StatsService;

class StatsController
{
    public function today(Request $request, Response $response)
    {
        $authorization = $request::authorization();

        $statsService = StatsService::today($authorization);

        if (isset($statsService['unauthorized'])) {
            return $response::error($statsService['unauthorized'], 401);
        }

        if (isset($statsService['error'])) {
            return $response::error($statsService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $statsService
        ], 200);
    }

    public function week(Request $request, Response $response)
    {
        $authorization = $request::authorization();

        $statsService = StatsService::week($authorization);

        if (isset($statsService['unauthorized'])) {
            return $response::error($statsService['unauthorized'], 401);
        }

        if (isset($statsService['error'])) {
            return $response::error($statsService['error'], 400);
        }

        $response::json([
            'error'   => false,
            'success' => true,
            'data'    => $statsService
        ], 200);
    }
}
