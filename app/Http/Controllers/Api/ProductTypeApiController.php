<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductType;
use Illuminate\Http\JsonResponse;

class ProductTypeApiController extends Controller
{
    public function index(): JsonResponse
    {
        $productTypes = ProductType::where('is_active', true)
            ->with('designs', function ($q) {
                $q->active()->inDateRange();
            })
            ->get();

        return response()->json([
            'success' => true,
            'data' => $productTypes,
        ]);
    }

    public function show(ProductType $productType): JsonResponse
    {
        if (!$productType->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Product Type not available',
            ], 404);
        }

        $productType->load('designs', function ($q) {
            $q->active()->inDateRange();
        });

        return response()->json([
            'success' => true,
            'data' => $productType,
        ]);
    }
}
