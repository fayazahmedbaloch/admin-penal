@extends('layouts.admin')
@section('title', 'Product Sizes')
@section('page-title', 'Product Sizes')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-4">
        <h4>Product Sizes</h4>
        <a href="{{ route('admin.product-sizes.create') }}" class="btn btn-primary">New Size</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sizes as $size)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $size->name }}</td>
                        <td>{{ $size->sort_order }}</td>
                        <td><span class="badge bg-{{ $size->is_active ? 'success' : 'danger' }}">{{ $size->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td>
                            <a href="{{ route('admin.product-sizes.edit', $size) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" action="{{ route('admin.product-sizes.destroy', $size) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this size?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No product sizes found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $sizes->links() }}</div>
</div>
@endsection
