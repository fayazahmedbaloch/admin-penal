@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row g-3">
        <div class="col-12">
            <div class="row g-3">
                <div class="col-6 col-md-2 col-lg">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-clock-history"></i></div>
                        <div class="meta">
                            <h6>Pending</h6>
                            <h3>{{ $pendingOrders ?? 0 }}</h3>
                            <div class="helper">{{ $pendingPercentage ?? '0' }}% since last period</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-2 col-lg">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-gear-fill"></i></div>
                        <div class="meta">
                            <h6>In Production</h6>
                            <h3>{{ $inProductionOrders ?? 0 }}</h3>
                            <div class="helper">{{ $inProductionPercentage ?? '0' }}% active</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-2 col-lg">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-check2-circle"></i></div>
                        <div class="meta">
                            <h6>Completed</h6>
                            <h3>{{ $completedOrders ?? 0 }}</h3>
                            <div class="helper">{{ $completedPercentage ?? '0' }}% completed</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-2 col-lg">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-box-seam"></i></div>
                        <div class="meta">
                            <h6>Picked Up</h6>
                            <h3>{{ $pickedUpOrders ?? 0 }}</h3>
                            <div class="helper">{{ $pickedUpPercentage ?? '0' }}% pickup rate</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-2 col-lg">
                    <div class="stat-card">
                        <div class="icon"><i class="bi bi-calendar-day"></i></div>
                        <div class="meta">
                            <h6>Today</h6>
                            <h3>{{ $todayOrders ?? 0 }}</h3>
                            <div class="helper">Orders placed today</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Production Queue</h5>
                    <small class="text-muted">Latest active orders</small>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Size</th>
                                <th>Design</th>
                                <th>Colors</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productionQueue ?? collect() as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->product_type }}</td>
                                <td>{{ $order->size ?? '-' }}</td>
                                <td>{{ $order->design?->title ?? '-' }}</td>
                                <td>{{ $order->colors ?? '-' }}</td>
                                <td>
                                    @include('admin.partials.status-badge', ['status' => $order->status])
                                </td>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">No active production orders</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header"><h5 class="mb-0">Quick Stats</h5></div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="card p-2 text-center">
                                <h6 class="mb-1 text-muted">Today's Orders</h6>
                                <div class="h4 mb-0">{{ $todayOrders ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card p-2 text-center">
                                <h6 class="mb-1 text-muted">Avg Completion</h6>
                                <div class="h4 mb-0">{{ $averageCompletionTime ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card p-2 text-center mt-2">
                                <h6 class="mb-1 text-muted">Total Orders</h6>
                                <div class="h4 mb-0">{{ $totalOrders ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card p-2 text-center mt-2">
                                <h6 class="mb-1 text-muted">Repeat Customers</h6>
                                <div class="h4 mb-0">{{ $repeatCustomers ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="mb-0">Recent Orders</h5></div>
                <div class="card-body table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders ?? collect() as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>{{ $order->customer_name }}</td>
                                <td>@include('admin.partials.status-badge', ['status'=>$order->status])</td>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">View</a></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No recent orders</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Orders by Status</h5></div>
                <div class="card-body">
                    @if(empty($statusDistribution) || $statusDistribution->sum('count') == 0)
                        <div class="text-center text-muted py-5">No order data available yet</div>
                    @else
                        <canvas id="statusChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Popular Products</h5></div>
                <div class="card-body">
                    @if(empty($popularProducts) || $popularProducts->sum('count') == 0)
                        <div class="text-center text-muted py-5">No order data available yet</div>
                    @else
                        <canvas id="productsChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Popular Colors</h5></div>
                <div class="card-body">
                    @if(empty($popularColors) || $popularColors->sum('count') == 0)
                        <div class="text-center text-muted py-5">No order data available yet</div>
                    @else
                        <canvas id="colorsChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Popular Designs</h5></div>
                <div class="card-body">
                    @if(empty($popularDesigns) || $popularDesigns->sum('count') == 0)
                        <div class="text-center text-muted py-5">No order data available yet</div>
                    @else
                        <canvas id="designsChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Helper to safely get data from backend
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

    const productsLabels = @json(optional($popularProducts)->pluck('product_type') ?? []);
    const productsCounts = @json(optional($popularProducts)->pluck('count') ?? []);
    if (document.getElementById('productsChart') && productsCounts.length && productsCounts.reduce((a,b)=>a+b,0) > 0) {
        const productsCtx = document.getElementById('productsChart').getContext('2d');
        new Chart(productsCtx, { type:'bar', data:{ labels:productsLabels, datasets:[{ data:productsCounts, backgroundColor:'#667eea' }] }, options:{responsive:true, indexAxis:'y', plugins:{legend:{display:false}}} });
    }

    const colorsLabels = @json(optional($popularColors)->pluck('color') ?? []);
    const colorsCounts = @json(optional($popularColors)->pluck('count') ?? []);
    if (document.getElementById('colorsChart') && colorsCounts.length && colorsCounts.reduce((a,b)=>a+b,0) > 0) {
        const colorsCtx = document.getElementById('colorsChart').getContext('2d');
        new Chart(colorsCtx, { type:'bar', data:{ labels:colorsLabels, datasets:[{ data:colorsCounts, backgroundColor:'#764ba2' }] }, options:{responsive:true, indexAxis:'y', plugins:{legend:{display:false}}} });
    }

    const designsLabels = @json(optional($popularDesigns)->map(fn($d)=>$d->design?->title ?? 'Unknown')->values() ?? []);
    const designsCounts = @json(optional($popularDesigns)->pluck('count') ?? []);
    if (document.getElementById('designsChart') && designsCounts.length && designsCounts.reduce((a,b)=>a+b,0) > 0) {
        const designsCtx = document.getElementById('designsChart').getContext('2d');
        new Chart(designsCtx, { type:'bar', data:{ labels:designsLabels, datasets:[{ data:designsCounts, backgroundColor:'#43e97b' }] }, options:{responsive:true, indexAxis:'y', plugins:{legend:{display:false}}} });
    }
</script>
@endsection

@section('scripts')
<script>
    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: @json($statusDistribution->pluck('status')),
            datasets: [{
                data: @json($statusDistribution->pluck('count')),
                backgroundColor: [
                    '#dc3545',
                    '#0dcaf0',
                    '#198754',
                    '#ffc107',
                ],
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Products Chart
    const productsCtx = document.getElementById('productsChart').getContext('2d');
    new Chart(productsCtx, {
        type: 'bar',
        data: {
            labels: @json($popularProducts->pluck('product_type')),
            datasets: [{
                label: 'Orders',
                data: @json($popularProducts->pluck('count')),
                backgroundColor: '#667eea',
                borderColor: '#5568d3',
                borderWidth: 1,
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false,
                }
            }
        }
    });

    // Colors Chart
    const colorsCtx = document.getElementById('colorsChart').getContext('2d');
    new Chart(colorsCtx, {
        type: 'bar',
        data: {
            labels: @json($popularColors->pluck('color')),
            datasets: [{
                label: 'Orders',
                data: @json($popularColors->pluck('count')),
                backgroundColor: '#764ba2',
                borderColor: '#6b3d91',
                borderWidth: 1,
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false,
                }
            }
        }
    });

    // Designs Chart
    const designsCtx = document.getElementById('designsChart').getContext('2d');
    new Chart(designsCtx, {
        type: 'bar',
        data: {
            labels: @json($popularDesigns->map(fn($d) => $d->design?->title ?? 'Unknown')->values()),
            datasets: [{
                label: 'Orders',
                data: @json($popularDesigns->pluck('count')),
                backgroundColor: '#43e97b',
                borderColor: '#38d76f',
                borderWidth: 1,
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false,
                }
            }
        }
    });
</script>
@endsection
