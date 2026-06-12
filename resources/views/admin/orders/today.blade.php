@extends('layouts.admin')

@section('title', 'Today\'s Orders')
@section('page-title', 'Today\'s Orders')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Today's Orders</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">Orders created today.</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Product</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->phone_number }}</td>
                        <td>{{ $order->product_type }} ({{ $order->product_size }})</td>
                        <td>
                            @switch($order->status)
                                @case('pending')<span class="badge bg-danger">Pending</span>@break
                                @case('in_production')<span class="badge bg-info">In Production</span>@break
                                @case('completed')<span class="badge bg-success">Completed</span>@break
                                @case('picked_up')<span class="badge bg-primary">Picked Up</span>@break
                                @case('cancelled')<span class="badge bg-secondary">Cancelled</span>@break
                            @endswitch
                        </td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">View</a>
                            <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ route('admin.orders.label', $order) }}" class="btn btn-sm btn-info">Label</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No orders created today.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
