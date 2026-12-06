<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\JsonResponse;

class PlanController extends Controller
{
    public function index(): JsonResponse
    {
        $plans = Plan::query()
            ->where('active', true)
            ->orderBy('popular', 'desc')
            ->orderBy('price_usd')
            ->get();

        return response()->json(['data' => $plans]);
    }

    public function show(string $slug): JsonResponse
    {
        $plan = Plan::query()->where('slug', $slug)->where('active', true)->firstOrFail();

        return response()->json(['data' => $plan]);
    }
}
