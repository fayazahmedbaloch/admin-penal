<?php

namespace App\Services;

use App\Models\Design;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function getOrdersByDay(Carbon $startDate, Carbon $endDate): Collection
    {
        return Order::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, status')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();
    }

    public function getOrdersByMonth(Carbon $startDate, Carbon $endDate): Collection
    {
        return Order::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count, status')
            ->groupBy('month', 'status')
            ->orderBy('month')
            ->get();
    }

    public function getMostPopularProducts(Carbon $startDate = null, Carbon $endDate = null): Collection
    {
        $query = Order::selectRaw('product_type, COUNT(*) as count');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->groupBy('product_type')
            ->orderByDesc('count')
            ->get();
    }

    public function getMostPopularColors(Carbon $startDate = null, Carbon $endDate = null): Collection
    {
        $query = Order::selectRaw('color_1 as color, COUNT(*) as count')
            ->unionAll(
                Order::selectRaw('color_2 as color, COUNT(*) as count')
                    ->when($startDate && $endDate, fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
                    ->groupBy('color_2')
            );

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->groupBy('color')
            ->orderByDesc('count')
            ->limit(10)
            ->get();
    }

    public function getMostPopularDesigns(Carbon $startDate = null, Carbon $endDate = null): Collection
    {
        $query = Order::with('design')
            ->selectRaw('design_id, COUNT(*) as count')
            ->whereNotNull('design_id');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->groupBy('design_id')
            ->orderByDesc('count')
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
        $query = Order::selectRaw('phone_number, customer_name, COUNT(*) as order_count')
            ->groupByRaw('phone_number, customer_name')
            ->havingRaw('COUNT(*) > 1');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        return $query->orderByDesc('order_count')->get();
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
