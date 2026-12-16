<?php

namespace App\Http\Controllers;

use App\Services\TableAvailabilityService;
use Illuminate\Http\JsonResponse;

class TableAvailabilityController extends Controller
{
    public function __invoke(TableAvailabilityService $service): JsonResponse
    {
        return response()->json($service->snapshot());
    }
}