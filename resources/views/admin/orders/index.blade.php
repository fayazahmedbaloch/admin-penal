@extends('layouts.admin')

@section('title', 'Orders')
@section('page-title', 'Orders Management')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4>All Orders</h4>
                <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create Order
                </a>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Filters</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3" action="{{ route('admin.orders.index') }}">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search order #, customer, phone" value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="in_production" @selected(request('status') === 'in_production')>In Production</option>
                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        <option value="picked_up" @selected(request('status') === 'picked_up')>Picked Up</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="product_type" class="form-select">
                        <option value="">All Products</option>
                        <option value="Hat" @selected(request('product_type') === 'Hat')>Hat</option>
                        <option value="Hoodie" @selected(request('product_type') === 'Hoodie')>Hoodie</option>
                        <option value="Sweatshirt" @selected(request('product_type') === 'Sweatshirt')>Sweatshirt</option>
                        <option value="Other" @selected(request('product_type') === 'Other')>Other</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Design Image</th>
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
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>
                            @if($order->design && $order->design->image)
                                <img src="{{ asset('public/' . $order->design->image) }}"
                                    alt="{{ $order->design->title }}"
                                    style="width:70px; height:70px; object-fit:cover; border-radius:8px;">
                            @else
                                <span>No Image</span>
                            @endif
                        </td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->phone_number }}</td>
                        <td>{{ $order->product_type }} ({{ $order->product_size }})</td>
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
                                @case('picked_up')
                                    <span class="badge bg-primary">Picked Up</span>
                                    @break
                                @case('cancelled')
                                    <span class="badge bg-secondary">Cancelled</span>
                                    @break
                            @endswitch
                        </td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="{{ route('admin.orders.label', $order) }}" class="btn btn-sm btn-info" title="Print Label">
                                <i class="bi bi-printer"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteOrder({{ $order->id }})" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No orders found</td>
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

<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function deleteOrder(id) {
    if (confirm('Are you sure you want to delete this order?')) {
        const form = document.getElementById('deleteForm');
        form.action = `/admin/orders/${id}`;
        form.submit();
    }
}
</script>
@endsection
