<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\JsonResponse;

class ColorApiController extends Controller
{
    public function index(): JsonResponse
    {
        $colors = Color::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Colors fetched successfully',
            'data' => $colors,
        ]);
    }
}
