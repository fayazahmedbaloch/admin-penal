@extends('layouts.admin')
@section('title', 'Product Types')
@section('page-title', 'Product Types')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-4">
        <h4>Product Types</h4>
        <a href="{{ route('admin.product-types.create') }}" class="btn btn-primary">New Product Type</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productTypes as $productType)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $productType->name }}</td>
                        <td><span class="badge bg-{{ $productType->is_active ? 'success' : 'danger' }}">{{ $productType->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td>
                            <a href="{{ route('admin.product-types.edit', $productType) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" action="{{ route('admin.product-types.destroy', $productType) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No product types</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $productTypes->links() }}</div>
</div>
@endsection
