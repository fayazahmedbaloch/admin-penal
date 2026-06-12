<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductSize;
use Illuminate\Http\JsonResponse;

class ProductSizeApiController extends Controller
{
    public function index(): JsonResponse
    {
        $sizes = ProductSize::where('is_active', true)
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
