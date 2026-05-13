<?php

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;

class HomeController
{
    public function index(Request $request, Response $response)
    {
        $response::json([
            'error'   => false,
            'success' => true,
            'message' => 'Modern List API is running.'
        ], 200);
    }
}