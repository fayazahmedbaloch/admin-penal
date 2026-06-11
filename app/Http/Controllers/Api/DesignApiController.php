<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Design;
use App\Models\DesignCategory;
use Illuminate\Http\JsonResponse;

class DesignApiController extends Controller
{
    public function index(): JsonResponse
    {
        $designs = Design::active()
            ->inDateRange()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($design) {
                return $this->formatDesign($design);
            });

        return response()->json([
            'success' => true,
            'message' => 'Designs fetched successfully',
            'data' => $designs,
        ]);
    }

    public function featured(): JsonResponse
    {
        $designs = Design::active()
            ->featured()
            ->inDateRange()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($design) {
                return $this->formatDesign($design);
            });

        return response()->json([
            'success' => true,
            'message' => 'Featured designs fetched successfully',
            'data' => $designs,
        ]);
    }

    public function byProductType(string $productType): JsonResponse
    {
        $designs = Design::active()
            ->byProductType($productType)
            ->inDateRange()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($design) {
                return $this->formatDesign($design);
            });

        return response()->json([
            'success' => true,
            'message' => 'Designs fetched successfully',
            'data' => $designs,
        ]);
    }

    public function byCategory(DesignCategory $category): JsonResponse
    {
        $designs = Design::active()
            ->byCategory($category->id)
            ->inDateRange()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($design) {
                return $this->formatDesign($design);
            });

        return response()->json([
            'success' => true,
            'message' => 'Category designs fetched successfully',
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

        $design->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Design detail fetched successfully',
            'data' => $this->formatDesign($design),
        ]);
    }

    private function formatDesign(Design $design): array
    {
        return [
            'id' => $design->id,

            'category_id' => $design->design_category_id ?? $design->category_id ?? null,
            'category' => $design->category ?? null,

            'title' => $design->title ?? '',
            'name' => $design->name ?? $design->title ?? '',
            'description' => $design->description ?? '',

            'price' => $design->price ?? 0,
            'product_type' => $design->product_type ?? '',

            'image' => $this->getImageUrl($design->image ?? null),

            'is_featured' => (bool) ($design->is_featured ?? false),
            'is_active' => (bool) ($design->is_active ?? true),

            'sort_order' => $design->sort_order ?? 0,
            'created_at' => $design->created_at,
        ];
    }

    private function getImageUrl($image): ?string
    {
        if (empty($image)) {
            return null;
        }

        // Agar database mein already full URL saved hai
        if (filter_var($image, FILTER_VALIDATE_URL)) {
            return $image;
        }

        // Starting slash remove
        $image = ltrim($image, '/');

        // Public folder ke mutabiq URL
        // Example: uploads/designs/image.jpg
        return asset($image);
    }
}