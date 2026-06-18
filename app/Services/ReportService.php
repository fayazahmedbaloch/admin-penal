<?php

namespace App\Services;

use App\Models\Design;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getOrdersByDay(Carbon $startDate, Carbon $endDate): Collection
    {
        return Order::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders_count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function getOrdersByMonth(Carbon $startDate, Carbon $endDate): Collection
    {
        return Order::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as orders_count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    public function getMostPopularProducts(Carbon $startDate = null, Carbon $endDate = null): Collection
    {
        $query = Order::selectRaw('product_type, COUNT(*) as orders_count');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->groupBy('product_type')
            ->orderByDesc('orders_count')
            ->get();
    }

    public function getMostPopularColors(Carbon $startDate = null, Carbon $endDate = null): Collection
    {
        $baseQuery = DB::table('orders')
            ->selectRaw('color_1 as color')
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]));

        $colorUnion = DB::table('orders')
            ->selectRaw('color_2 as color')
            ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->unionAll($baseQuery);

        return DB::query()
            ->fromSub($colorUnion, 'colors')
            ->select('color', DB::raw('COUNT(*) as orders_count'))
            ->whereNotNull('color')
            ->where('color', '<>', '')
            ->groupBy('color')
            ->orderByDesc('orders_count')
            ->limit(10)
            ->get();
    }

    public function getMostPopularDesigns(Carbon $startDate = null, Carbon $endDate = null): Collection
    {
        $query = Order::selectRaw('designs.title as design_name, COUNT(*) as orders_count')
            ->join('designs', 'orders.design_id', '=', 'designs.id')
            ->whereNotNull('orders.design_id');

        if ($startDate && $endDate) {
            $query->whereBetween('orders.created_at', [$startDate, $endDate]);
        }

        return $query->groupBy('designs.title')
            ->orderByDesc('orders_count')
            ->limit(10)
            ->get();
    }

    public function getAverageCompletionTime(Carbon $startDate = null, Carbon $endDate = null): ?string
    {
        $query = Order::whereNotNull('completed_at')->whereNotNull('created_at');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $orders = $query->get();

        if ($orders->isEmpty()) {
            return null;
        }

        $totalTime = $orders->sum(function ($order) {
            return $order->completed_at->diffInMinutes($order->created_at);
        });

        $averageMinutes = $totalTime / $orders->count();
        $hours = intval($averageMinutes / 60);
        $minutes = intval($averageMinutes % 60);

        return "{$hours}h {$minutes}m";
    }

    public function getRepeatCustomers(Carbon $startDate = null, Carbon $endDate = null): Collection
    {
        $query = Order::selectRaw('phone_number, customer_name, COUNT(*) as total_orders')
            ->groupByRaw('phone_number, customer_name')
            ->havingRaw('COUNT(*) > 1');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->orderByDesc('total_orders')->get();
    }

    public function getRevenueByDay(Carbon $startDate, Carbon $endDate): Collection
    {
        return Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('price')
            ->where('status', '!=', 'cancelled')
            ->selectRaw('DATE(created_at) as date, currency, SUM(price) as revenue')
            ->groupBy('date', 'currency')
            ->orderBy('date')
            ->get();
    }

    public function getRevenueByMonth(Carbon $startDate, Carbon $endDate): Collection
    {
        return Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('price')
            ->where('status', '!=', 'cancelled')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, currency, SUM(price) as revenue')
            ->groupBy('month', 'currency')
            ->orderBy('month')
            ->get();
    }

    public function getOrderStatusDistribution(Carbon $startDate = null, Carbon $endDate = null): Collection
    {
        $query = Order::selectRaw('status, COUNT(*) as count');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->groupBy('status')->get();
    }
}
