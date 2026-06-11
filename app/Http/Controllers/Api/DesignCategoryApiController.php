<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DesignCategory;
use Illuminate\Http\JsonResponse;

class DesignCategoryApiController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = DesignCategory::where('is_active', true)
            ->with('designs', function ($q) {
                $q->active()->inDateRange();
            })
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function show(DesignCategory $category): JsonResponse
    {
        if (!$category->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Category not available',
            ], 404);
        }

        $category->load('designs', function ($q) {
            $q->active()->inDateRange();
        });

        return response()->json([
            'success' => true,
            'data' => $category,
        ]);
    }
}
