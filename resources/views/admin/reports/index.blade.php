@extends('layouts.admin')
@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')
@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-2"><input type="date" name="start_date" class="form-control" value="{{ old('start_date', $startDate->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><input type="date" name="end_date" class="form-control" value="{{ old('end_date', $endDate->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-6">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">Total Orders</h6>
                    <h3 class="mb-0">{{ $ordersByDay->sum('orders_count') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="card border-success h-100">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">Estimated Revenue</h6>
                    @if($revenueByDay->isNotEmpty())
                        @foreach($revenueByDay->groupBy('currency') as $currency => $rows)
                            <div>{{ strtoupper($currency) }} {{ number_format($rows->sum('revenue'), 2) }}</div>
                        @endforeach
                    @else
                        <div class="text-muted">No revenue yet</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="card border-info h-100">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">Avg. Completion Time</h6>
                    <h3 class="mb-0">{{ $averageCompletionTime ?? 'N/A' }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="card border-warning h-100">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">Repeat Customers</h6>
                    <h3 class="mb-0">{{ $repeatCustomers->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 mb-3">
            <div class="card h-100">
                <div class="card-header bg-light"><h6 class="mb-0">Orders Status Distribution</h6></div>
                <div class="card-body">
                    @if(optional($statusDistribution)->sum('count') > 0)
                        <canvas id="statusChart"></canvas>
                    @else
                        <div class="text-center text-muted py-5">No status data available yet</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-6 mb-3">
            <div class="card h-100">
                <div class="card-header bg-light"><h6 class="mb-0">Quick Navigation</h6></div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="{{ route('admin.reports.orders-by-day', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="list-group-item list-group-item-action">Orders by Day</a>
                        <a href="{{ route('admin.reports.orders-by-month', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="list-group-item list-group-item-action">Orders by Month</a>
                        <a href="{{ route('admin.reports.popular-products', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="list-group-item list-group-item-action">Popular Products</a>
                        <a href="{{ route('admin.reports.popular-colors', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="list-group-item list-group-item-action">Popular Colors</a>
                        <a href="{{ route('admin.reports.popular-designs', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="list-group-item list-group-item-action">Popular Designs</a>
                        <a href="{{ route('admin.reports.average-completion-time', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="list-group-item list-group-item-action">Average Completion Time</a>
                        <a href="{{ route('admin.reports.revenue-by-day', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="list-group-item list-group-item-action">Revenue by Day</a>
                        <a href="{{ route('admin.reports.revenue-by-month', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="list-group-item list-group-item-action">Revenue by Month</a>
                        <a href="{{ route('admin.reports.repeat-customers', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')]) }}" class="list-group-item list-group-item-action">Repeat Customers</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 mb-3">
            <div class="card h-100">
                <div class="card-header bg-light"><h6 class="mb-0">Top Products</h6></div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        @forelse($popularProducts->take(5) as $product)
                        <li>{{ $product->product_type }} <span class="badge bg-secondary float-end">{{ $product->orders_count }}</span></li>
                        @empty
                        <li class="text-muted">No product data available</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xl-4 mb-3">
            <div class="card h-100">
                <div class="card-header bg-light"><h6 class="mb-0">Top Colors</h6></div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        @forelse($popularColors->take(5) as $color)
                        <li>{{ $color->color }} <span class="badge bg-secondary float-end">{{ $color->orders_count }}</span></li>
                        @empty
                        <li class="text-muted">No color data available</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xl-4 mb-3">
            <div class="card h-100">
                <div class="card-header bg-light"><h6 class="mb-0">Top Designs</h6></div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        @forelse($popularDesigns->take(5) as $design)
                        <li>{{ $design->design_name }} <span class="badge bg-secondary float-end">{{ $design->orders_count }}</span></li>
                        @empty
                        <li class="text-muted">No design data available</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const statusLabels = @json(optional($statusDistribution)->pluck('status') ?? []);
    const statusCounts = @json(optional($statusDistribution)->pluck('count') ?? []);

    if (document.getElementById('statusChart') && statusCounts.length && statusCounts.reduce((a,b)=>a+b,0) > 0) {
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{ data: statusCounts, backgroundColor: ['#ffc107','#0dcaf0','#198754','#6c757d'] }]
            },
            options: { responsive:true, plugins:{legend:{position:'bottom'}} }
        });
    }
</script>
@endsection
