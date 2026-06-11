<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductionQueueController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function index(Request $request): View
    {
        $query = Order::whereIn('status', ['pending', 'in_production', 'completed'])
            ->latest();

        // Filter by status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(20);

        return view('admin.production-queue.index', compact('orders'));
    }

    public function start(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        if (!$order->canStartProduction()) {
            return back()->with('error', 'This order is not in pending status');
        }

        $this->orderService->updateOrderStatus($order, 'in_production');

        return back()->with('success', 'Production started for order #' . $order->order_number);
    }

    public function complete(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        if (!$order->canMarkAsCompleted()) {
            return back()->with('error', 'This order is not in production');
        }

        $this->orderService->updateOrderStatus($order, 'completed');

        return back()->with('success', 'Order marked as completed');
    }

    public function pickUp(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        if (!$order->canMarkAsPickedUp()) {
            return back()->with('error', 'This order is not completed');
        }

        $this->orderService->updateOrderStatus($order, 'picked_up');

        return back()->with('success', 'Order marked as picked up');
    }
}
