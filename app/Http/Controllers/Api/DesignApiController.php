<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Design;
use App\Models\ProductType;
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
        // Try to find product type by ID, name, or type value (case-insensitive)
        $type = ProductType::where('id', $productType)
            ->orWhereRaw('LOWER(name) = ?', [strtolower($productType)])
            ->orWhereRaw('LOWER(type) = ?', [strtolower($productType)])
            ->first();

        if (!$type) {
            return response()->json([
                'success' => false,
                'message' => 'Product Type not found',
            ], 404);
        }

        $designs = Design::active()
            ->where('product_type_id', $type->id)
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

    public function show(Design $design): JsonResponse
    {
        if (!$design->is_active || !$design->isInDateRange()) {
            return response()->json([
                'success' => false,
                'message' => 'Design not available',
            ], 404);
        }

        $design->load('productType');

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

            'product_type_id' => $design->product_type_id ?? null,
            'product_type' => $design->productType?->name ?? '',
            'product_size_id' => $design->product_size_id ?? null,
            'product_size_ids' => $design->product_size_ids ?? [],

            'title' => $design->title ?? '',
            'name' => $design->name ?? $design->title ?? '',
            'description' => $design->description ?? '',

            'price' => $design->price ?? 0,
            'currency' => $design->currency ?? 'INR',
            'display_price' => ($design->price !== null) ? ($this->currencySymbol($design->currency ?? 'INR') . ' ' . number_format($design->price, 2)) : null,

            'image' => $this->getImageUrl($design->image ?? null),

            'is_featured' => (bool) ($design->is_featured ?? false),
            'is_active' => (bool) ($design->is_active ?? true),

            'sort_order' => $design->sort_order ?? 0,
            'created_at' => $design->created_at,
        ];
    }

    private function currencySymbol(string $code): string
    {
        return match ($code) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'PKR' => 'Rs.',
            default => '₹',
        };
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