<?php

namespace App\Http\Controllers;

use App\Services\LiveOrderService;
use Illuminate\Http\JsonResponse;

class OrderBoardController extends Controller
{
    public function __invoke(LiveOrderService $service): JsonResponse
    {
        return response()->json($service->snapshot());
    }
}