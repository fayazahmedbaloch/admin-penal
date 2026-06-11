<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Design;
use App\Services\ReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(ReportService $reportService): View
    {
        // Order statistics
        $pendingOrders = Order::pending()->count();
        $inProductionOrders = Order::inProduction()->count();
        $completedOrders = Order::completed()->count();
        $pickedUpOrders = Order::pickedUp()->count();
        $todayOrders = Order::today()->count();
        $totalOrders = Order::count();
        $repeatCustomers = $reportService->getRepeatCustomers()->count();
        $averageCompletionTime = $reportService->getAverageCompletionTime();

        // Recent orders
        $recentOrders = Order::latest()->take(10)->get();

        // Status distribution for chart
        $statusDistribution = $reportService->getOrderStatusDistribution();

        // Popular products
        $popularProducts = $reportService->getMostPopularProducts()->take(5);

        // Popular colors
        $popularColors = $reportService->getMostPopularColors()->take(5);

        // Popular designs
        $popularDesigns = $reportService->getMostPopularDesigns()->take(5);

        return view('admin.dashboard', compact(
            'pendingOrders',
            'inProductionOrders',
            'completedOrders',
            'pickedUpOrders',
            'todayOrders',
            'totalOrders',
            'repeatCustomers',
            'averageCompletionTime',
            'recentOrders',
            'statusDistribution',
            'popularProducts',
            'popularColors',
            'popularDesigns'
        ));
    }
}
