<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Accessory;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccessoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Accessory::query()
            ->with('category:id,name,slug')
            ->where('in_stock', true);

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($request->filled('category')) {
            $query->whereHas(
                'category',
                fn ($q) => $q->where('slug', $request->string('category')),
            );
        }

        $accessories = $query
            ->orderBy('featured', 'desc')
            ->orderBy('price_usd')
            ->get();

        return response()->json(['data' => Media::mapCollection($accessories)]);
    }

    public function show(string $slug): JsonResponse
    {
        $accessory = Accessory::query()
            ->with('category:id,name,slug')
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json(['data' => Media::mapRecord($accessory)]);
    }
}
