<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use Illuminate\Http\JsonResponse;

class ConfigurationController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Configuration::getAllAsArray(),
        ]);
    }
}