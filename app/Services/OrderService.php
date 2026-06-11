<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    public function createOrder(array $data): Order
    {
        $data['order_number'] = Order::generateOrderNumber();
        $data['status'] = 'pending';
        $data['created_by'] = Auth::id();

        $order = Order::create($data);

        // Record initial status
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'old_status' => null,
            'new_status' => 'pending',
            'changed_by' => Auth::id(),
        ]);

        // Send Order Received SMS
        app(SmsService::class)->sendOrderReceivedSms($order);

        return $order;
    }

    public function updateOrderStatus(Order $order, string $newStatus, ?string $notes = null): void
    {
        $oldStatus = $order->status;

        // Update timestamps based on status
        if ($newStatus === 'in_production' && $order->started_at === null) {
            $order->started_at = now();
        } elseif ($newStatus === 'completed' && $order->completed_at === null) {
            $order->completed_at = now();
            // Send Ready for Pickup SMS
            app(SmsService::class)->sendReadyForPickupSms($order);
        } elseif ($newStatus === 'picked_up' && $order->picked_up_at === null) {
            $order->picked_up_at = now();
            // Send Thank You SMS
            app(SmsService::class)->sendThankYouSms($order);
        }

        $order->status = $newStatus;
        $order->save();

        // Record status change in history
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => Auth::id(),
            'notes' => $notes,
        ]);
    }

    public function calculateAverageCompletionTime(): ?string
    {
        $completedOrders = Order::whereNotNull('completed_at')->whereNotNull('created_at')->get();

        if ($completedOrders->isEmpty()) {
            return null;
        }

        $totalTime = $completedOrders->sum(function ($order) {
            return $order->completed_at->diffInMinutes($order->created_at);
        });

        $averageMinutes = $totalTime / $completedOrders->count();
        $hours = intval($averageMinutes / 60);
        $minutes = intval($averageMinutes % 60);

        return "{$hours}h {$minutes}m";
    }

    public function getRepeatCustomers()
    {
        return Order::select('phone_number')
            ->groupBy('phone_number')
            ->havingRaw('COUNT(*) > 1')
            ->with('orders')
            ->get();
    }
}
