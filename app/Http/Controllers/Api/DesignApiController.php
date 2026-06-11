<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Design;
use App\Models\DesignCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DesignApiController extends Controller
{
    public function index(): JsonResponse
    {
        $designs = Design::active()
            ->inDateRange()
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $designs,
        ]);
    }

    public function featured(): JsonResponse
    {
        $designs = Design::active()
            ->featured()
            ->inDateRange()
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $designs,
        ]);
    }

    public function byProductType(string $productType): JsonResponse
    {
        $designs = Design::active()
            ->byProductType($productType)
            ->inDateRange()
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $designs,
        ]);
    }

    public function byCategory(DesignCategory $category): JsonResponse
    {
        $designs = Design::active()
            ->byCategory($category->id)
            ->inDateRange()
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $designs,
        ]);
    }

    public function show(Design $design): JsonResponse
    {
        if (!$design->is_active || !$design->isInDateRange()) {
            return response()->json([
                'success' => false,
                'message' => 'Design not available',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $design->load('category'),
        ]);
    }
}
