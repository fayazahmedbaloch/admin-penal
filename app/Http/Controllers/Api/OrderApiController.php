<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Design;
use App\Models\ProductType;
use App\Models\ProductSize;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class OrderApiController extends Controller
{
    public function index(): JsonResponse
    {
        $orders = Order::with(['design', 'statusHistories'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Orders fetched successfully',
            'data' => $orders,
        ]);
    }

    public function create(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'phone_number' => 'required|string|max:30',

            'product_type_id' => 'nullable|integer|exists:product_types,id',
            'product_type' => 'nullable|string|max:100',
            'product_size' => 'nullable|string|max:100',

            'design_id' => 'required|integer|exists:designs,id',

            'price' => 'nullable|numeric|min:0',
            'currency' => ['nullable', 'in:INR,USD,EUR,GBP,PKR'],

            'color_1' => 'nullable|string|max:100',
            'color_2' => 'nullable|string|max:100',

            'name_on_product' => 'nullable|string|max:150',
            'special_instructions' => 'nullable|string|max:1000',
        ]);

        $design = Design::findOrFail($validated['design_id']);

        $productType = null;
        if (!empty($validated['product_type_id'])) {
            $productType = ProductType::find($validated['product_type_id']);
        }

        if (!$productType && !empty($validated['product_type'])) {
            $productType = ProductType::whereRaw('LOWER(name) = ?', [strtolower($validated['product_type'])])
                ->orWhereRaw('LOWER(type) = ?', [strtolower($validated['product_type'])])
                ->first();
        }

        if (!$productType || !$productType->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Selected product type is invalid or inactive',
            ], 422);
        }

        if (!empty($validated['product_size'])) {
            $sizeExists = ProductSize::where('name', $validated['product_size'])
                ->where('is_active', true)
                ->where('product_type_id', $productType->id)
                ->exists();

            if (!$sizeExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected size is not available for this product type',
                ], 422);
            }
        }

        if ($design->product_type_id && $design->product_type_id !== $productType->id) {
            return response()->json([
                'success' => false,
                'message' => 'Selected design does not belong to the chosen product type',
            ], 422);
        }

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),

            'customer_name' => $validated['customer_name'],
            'phone_number' => $validated['phone_number'],

            'price' => $validated['price'] ?? null,
            'currency' => $validated['currency'] ?? null,

            'product_type' => $productType->name ?? $productType->type ?? $validated['product_type'],
            'product_size' => $validated['product_size'] ?? null,

            'design_id' => $design->id,

            'color_1' => $validated['color_1'] ?? null,
            'color_2' => $validated['color_2'] ?? null,

            'name_on_product' => $validated['name_on_product'] ?? null,
            'special_instructions' => $validated['special_instructions'] ?? null,

            'status' => 'pending',
            'created_by' => null,
        ]);

        // Status history insert
        $this->createStatusHistory(
            orderId: $order->id,
            oldStatus: null,
            newStatus: 'pending',
            notes: 'Order created from mobile app',
            changedBy: null
        );

        $order->load('design');

        return response()->json([
            'success' => true,
            'message' => 'Order created successfully',
            'data' => $order,
        ], 201);
    }

    public function show(Order $order): JsonResponse
    {
        $order->load(['design', 'statusHistories', 'smsLogs']);

        return response()->json([
            'success' => true,
            'message' => 'Order detail fetched successfully',
            'data' => $order,
        ]);
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in([
                    'pending',
                    'in_production',
                    'completed',
                    'picked_up',
                    'cancelled',
                ]),
            ],
            'notes' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        $updateData = [
            'status' => $newStatus,
        ];

        if ($newStatus === 'in_production' && empty($order->started_at)) {
            $updateData['started_at'] = now();
        }

        if ($newStatus === 'completed' && empty($order->completed_at)) {
            $updateData['completed_at'] = now();
        }

        if ($newStatus === 'picked_up' && empty($order->picked_up_at)) {
            $updateData['picked_up_at'] = now();
        }

        $order->update($updateData);

        // Status history insert
        $this->createStatusHistory(
            orderId: $order->id,
            oldStatus: $oldStatus,
            newStatus: $newStatus,
            notes: $validated['notes'] ?? null,
            changedBy: auth()->id()
        );

        $order->load(['design', 'statusHistories']);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully',
            'data' => $order,
        ]);
    }

    public function getStatus(string $order_number): JsonResponse
    {
        $order = Order::where('order_number', $order_number)->first();

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'We could not find an order with that number. Please check the order number and try again, or contact support for assistance.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order status fetched successfully',
            'data' => [
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'phone_number' => $order->phone_number,
                'product_type' => $order->product_type,
                'product_size' => $order->product_size,
                'price' => $order->price,
                'color_1' => $order->color_1,
                'color_2' => $order->color_2,
                'status' => $order->status,
                'status_message' => $this->getStatusMessage($order),
                'started_at' => $order->started_at,
                'completed_at' => $order->completed_at,
                'picked_up_at' => $order->picked_up_at,
                'order_date' => $order->created_at,
            ],
        ]);
    }

    private function getStatusMessage(Order $order): string
    {
        return match ($order->status) {
            'pending' => "Your order #{$order->order_number} has been successfully received and is currently awaiting production. We will begin processing it shortly.",

            'in_production' => "Your order #{$order->order_number} is now in production. Our team is carefully preparing your custom design to ensure the highest quality.",

            'completed' => "Great news! Your order #{$order->order_number} has been completed and is ready for pickup at your convenience.",

            'picked_up' => "Your order #{$order->order_number} is now ready for pickup. You may collect it from our store at your convenience. Thank you for choosing us!",

            'cancelled' => "Unfortunately, your order #{$order->order_number} has been cancelled. Reason: {$order->cancel_reason}. If you have any questions or would like to discuss alternative options, please contact our support team.",

            default => "The status of your order #{$order->order_number} has been updated. Please check your order details for the latest information.",
        };
    }
    private function createStatusHistory(
        int $orderId,
        ?string $oldStatus,
        string $newStatus,
        ?string $notes = null,
        $changedBy = null
    ): void {
        if (!Schema::hasTable('order_status_histories')) {
            return;
        }

        $data = [
            'order_id' => $orderId,
        ];

        if (Schema::hasColumn('order_status_histories', 'old_status')) {
            $data['old_status'] = $oldStatus;
        }

        if (Schema::hasColumn('order_status_histories', 'new_status')) {
            $data['new_status'] = $newStatus;
        }

        if (Schema::hasColumn('order_status_histories', 'status')) {
            $data['status'] = $newStatus;
        }

        if (Schema::hasColumn('order_status_histories', 'notes')) {
            $data['notes'] = $notes;
        }

        if (Schema::hasColumn('order_status_histories', 'changed_by')) {
            $data['changed_by'] = $changedBy;
        }

        if (Schema::hasColumn('order_status_histories', 'created_by')) {
            $data['created_by'] = $changedBy;
        }

        if (Schema::hasColumn('order_status_histories', 'created_at')) {
            $data['created_at'] = now();
        }

        if (Schema::hasColumn('order_status_histories', 'updated_at')) {
            $data['updated_at'] = now();
        }

        DB::table('order_status_histories')->insert($data);
    }
}
