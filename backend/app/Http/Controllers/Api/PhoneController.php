<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Phone;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PhoneController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Phone::query()->where('in_stock', true);

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->string('brand'));
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->string('condition'));
        }

        $phones = $query->orderBy('featured', 'desc')->orderBy('price_usd')->get();

        return response()->json(['data' => Media::mapCollection($phones)]);
    }

    public function show(string $slug): JsonResponse
    {
        $phone = Phone::query()->where('slug', $slug)->firstOrFail();

        return response()->json(['data' => Media::mapRecord($phone)]);
    }
}
