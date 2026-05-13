<?php 

namespace App\Http;

class Response
{
    public static function success($data = null, int $status = 200)
    {
        self::json([
            'success' => true,
            'error'   => false,
            'data'    => $data
        ], $status);
    }

    public static function error(string $message, int $status = 400)
    {
        self::json([
            'success' => false,
            'error'   => true,
            'message' => $message
        ], $status);
    }

    public static function json(array $data = [], int $status = 200)
    {
        http_response_code($status);
        header("Content-Type: application/json");
        echo json_encode($data);
    }
}