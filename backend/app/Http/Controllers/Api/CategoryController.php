<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Media;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::query()
            ->where('active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'description', 'sort_order']);

        return response()->json(['data' => $categories]);
    }

    public function show(string $slug): JsonResponse
    {
        $category = Category::query()
            ->where('slug', $slug)
            ->where('active', true)
            ->with(['accessories' => fn ($query) => $query
                ->where('in_stock', true)
                ->orderBy('featured', 'desc')
                ->orderBy('price_usd')])
            ->firstOrFail();

        $data = $category->toArray();
        $data['accessories'] = Media::mapCollection($category->accessories);

        return response()->json(['data' => $data]);
    }
}
