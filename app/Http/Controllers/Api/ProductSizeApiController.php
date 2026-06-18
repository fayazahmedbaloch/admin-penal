<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductSize;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductSizeApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $productTypeId = $request->query('product_type_id');

        $sizes = ProductSize::where('is_active', true)
            ->when($productTypeId, function ($query, $productTypeId) {
                return $query->where('product_type_id', $productTypeId);
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Product sizes fetched successfully',
            'data' => $sizes,
        ]);
    }
}
