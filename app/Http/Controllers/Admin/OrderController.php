<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Color;
use App\Models\Design;
use App\Models\Order;
use App\Models\ProductSize;
use App\Services\OrderService;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected SmsService $smsService,
    ) {}

    public function index(Request $request): View
    {
        $query = Order::with('design');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by product type
        if ($request->filled('product_type')) {
            $query->where('product_type', $request->product_type);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search by order number, customer name, or phone
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(15);

        $designs = Design::active()->get();

        return view('admin.orders.index', compact('orders', 'designs'));
    }

    public function pending(): View
    {
        $orders = Order::pending()->latest()->paginate(15);
        return view('admin.orders.pending', compact('orders'));
    }

    public function inProduction(): View
    {
        $orders = Order::inProduction()->latest()->paginate(15);
        return view('admin.orders.in_production', compact('orders'));
    }

    public function completed(): View
    {
        $orders = Order::completed()->latest()->paginate(15);
        return view('admin.orders.completed', compact('orders'));
    }

    public function pickedUp(): View
    {
        $orders = Order::pickedUp()->latest()->paginate(15);
        return view('admin.orders.picked_up', compact('orders'));
    }

    public function today(): View
    {
        $orders = Order::today()->latest()->paginate(15);
        return view('admin.orders.today', compact('orders'));
    }

    public function create(): View
    {
        $designs = Design::active()->get();
        $colors = Color::where('is_active', true)->orderBy('sort_order')->get();
        $sizes = ProductSize::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.orders.create', compact('designs', 'colors', 'sizes'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $this->authorize('create', Order::class);

        $order = $this->orderService->createOrder($request->validated());

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order created successfully. Order number: ' . $order->order_number);
    }

    public function show(Order $order): View
    {
        $statusHistories = $order->statusHistories;
        $smsLogs = $order->smsLogs;

        return view('admin.orders.show', compact('order', 'statusHistories', 'smsLogs'));
    }

    public function edit(Order $order): View
    {
        $designs = Design::active()->get();
        $colors = Color::where('is_active', true)->orderBy('sort_order')->get();
        $sizes = ProductSize::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.orders.edit', compact('order', 'designs', 'colors', 'sizes'));
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        $order->update($request->validated());

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order updated successfully');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $this->authorize('delete', $order);

        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully');
    }

    public function startProduction(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        if (!$order->canStartProduction()) {
            return back()->with('error', 'Order is not in pending status');
        }

        $this->orderService->updateOrderStatus($order, 'in_production');

        return back()->with('success', 'Production started');
    }

    public function markCompleted(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        if (!$order->canMarkAsCompleted()) {
            return back()->with('error', 'Order is not in production status');
        }

        $this->orderService->updateOrderStatus($order, 'completed');

        return back()->with('success', 'Order marked as completed');
    }

    public function markPickedUp(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        if (!$order->canMarkAsPickedUp()) {
            return back()->with('error', 'Order is not completed');
        }

        $this->orderService->updateOrderStatus($order, 'picked_up');

        return back()->with('success', 'Order marked as picked up');
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        $this->orderService->updateOrderStatus($order, 'cancelled');

        return back()->with('success', 'Order cancelled');
    }

    public function sendSms(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        $request->validate([
            'message' => 'required|string|max:160',
        ]);

        $this->smsService->sendCustomSms($order, $request->message);

        return back()->with('success', 'SMS sent successfully');
    }
}
