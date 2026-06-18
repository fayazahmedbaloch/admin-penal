@extends('layouts.admin')

@section('title', 'Production Queue')
@section('page-title', 'Production Queue')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-light">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="mb-0">Production Queue</h5>
                </div>
                <div class="col-md-8">
                    <form method="GET" class="d-flex gap-2">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                            <option value="in_production" @selected(request('status') === 'in_production')>In Production</option>
                            <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Order #</th>
                        <th>Style Gallery</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Size</th>
                        <th>Colors</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>
                            @if($order->design && $order->design->image)
                                <img src="{{ asset($order->design->image) }}" alt="{{ $order->design->title }}" style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
                            @else
                                <div style="width:70px;height:70px;background:#f1f1f1;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#6c757d;font-size:12px;">No Image</div>
                            @endif
                        </td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->product_type }}</td>
                        <td>{{ $order->product_size }}</td>
                        <td>
                            <span class="badge" style="background-color: {{ strtolower($order->color_1) }}; color: white;">{{ $order->color_1 }}</span>
                            <span class="badge" style="background-color: {{ strtolower($order->color_2) }}; color: white;">{{ $order->color_2 }}</span>
                        </td>
                        <td>
                            @switch($order->status)
                                @case('pending')
                                    <span class="badge bg-danger">Pending</span>
                                    @break
                                @case('in_production')
                                    <span class="badge bg-info">In Production</span>
                                    @break
                                @case('completed')
                                    <span class="badge bg-success">Completed</span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            @if($order->status === 'pending')
                            <form method="POST" action="{{ route('admin.production-queue.start', $order) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">Start</button>
                            </form>
                            @elseif($order->status === 'in_production')
                            <form method="POST" action="{{ route('admin.production-queue.complete', $order) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Complete</button>
                            </form>
                            @elseif($order->status === 'completed')
                            <form method="POST" action="{{ route('admin.production-queue.pick-up', $order) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-info">Pickup</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No orders in queue</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $orders->appends(request()->query())->links() }}
    </div>
</div>
@endsection
