<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function index(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->subMonths(1);
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now();

        // Get various report data
        $ordersByDay = $this->reportService->getOrdersByDay($startDate, $endDate);
        $ordersByMonth = $this->reportService->getOrdersByMonth($startDate, $endDate);
        $popularProducts = $this->reportService->getMostPopularProducts($startDate, $endDate);
        $popularColors = $this->reportService->getMostPopularColors($startDate, $endDate);
        $popularDesigns = $this->reportService->getMostPopularDesigns($startDate, $endDate);
        $averageCompletionTime = $this->reportService->getAverageCompletionTime($startDate, $endDate);
        $repeatCustomers = $this->reportService->getRepeatCustomers($startDate, $endDate);
        $statusDistribution = $this->reportService->getOrderStatusDistribution($startDate, $endDate);
        $revenueByDay = $this->reportService->getRevenueByDay($startDate, $endDate);

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'ordersByDay',
            'ordersByMonth',
            'popularProducts',
            'popularColors',
            'popularDesigns',
            'averageCompletionTime',
            'repeatCustomers',
            'statusDistribution',
            'revenueByDay'
        ));
    }

    public function ordersByDay(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->subMonths(1);
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now();

        $data = $this->reportService->getOrdersByDay($startDate, $endDate);

        return view('admin.reports.orders-by-day', compact('data', 'startDate', 'endDate'));
    }

    public function ordersByMonth(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->subMonths(12);
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now();

        $data = $this->reportService->getOrdersByMonth($startDate, $endDate);

        return view('admin.reports.orders-by-month', compact('data', 'startDate', 'endDate'));
    }

    public function popularProducts(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : null;

        $data = $this->reportService->getMostPopularProducts($startDate, $endDate);

        return view('admin.reports.popular-products', compact('data', 'startDate', 'endDate'));
    }

    public function popularColors(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : null;

        $data = $this->reportService->getMostPopularColors($startDate, $endDate);

        return view('admin.reports.popular-colors', compact('data', 'startDate', 'endDate'));
    }

    public function popularDesigns(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : null;

        $data = $this->reportService->getMostPopularDesigns($startDate, $endDate);

        return view('admin.reports.popular-designs', compact('data', 'startDate', 'endDate'));
    }

    public function averageCompletionTime(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : null;

        $averageCompletionTime = $this->reportService->getAverageCompletionTime($startDate, $endDate);

        return view('admin.reports.average-completion-time', compact('averageCompletionTime', 'startDate', 'endDate'));
    }

    public function revenueByDay(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->subMonths(1);
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now();

        $data = $this->reportService->getRevenueByDay($startDate, $endDate);

        return view('admin.reports.revenue-by-day', compact('data', 'startDate', 'endDate'));
    }

    public function revenueByMonth(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : Carbon::now()->subMonths(12);
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : Carbon::now();

        $data = $this->reportService->getRevenueByMonth($startDate, $endDate);

        return view('admin.reports.revenue-by-month', compact('data', 'startDate', 'endDate'));
    }

    public function repeatCustomers(Request $request): View
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->end_date) : null;

        $data = $this->reportService->getRepeatCustomers($startDate, $endDate);

        return view('admin.reports.repeat-customers', compact('data', 'startDate', 'endDate'));
    }
}
