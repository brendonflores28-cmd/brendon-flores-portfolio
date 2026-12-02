<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json(config('portfolio'))
            ->header('Cache-Control', 'public, max-age=300');
    }
}
