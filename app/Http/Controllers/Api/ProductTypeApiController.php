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
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $productTypes,
        ]);
    }

    public function show($productType): JsonResponse
    {
        $productType = ProductType::where('id', $productType)
            ->orWhereRaw('LOWER(name) = ?', [strtolower($productType)])
            ->orWhereRaw('LOWER(type) = ?', [strtolower($productType)])
            ->first();

        if (!$productType || !$productType->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Product Type not available',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $productType,
        ]);
    }
}
