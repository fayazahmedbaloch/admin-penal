@extends('layouts.admin')

@section('title', 'Style Galleries')
@section('page-title', 'Style Gallery Manager')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Style Galleries</h4>
        <a href="{{ route('admin.designs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New Style Gallery
        </a>
    </div>

    <div class="card">
        @php
            $currencySymbols = ['INR' => '₹', 'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'PKR' => 'Rs.'];
        @endphp
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Product Type</th>
                        <th>Price</th>
                        <th>Featured</th>
                        <th>Active</th>
                        <th>Dates</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($designs as $design)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($design->image)
                                <img src="{{ asset($design->image) }}" alt="{{ $design->title }}" style="width:60px;height:auto;border-radius:4px;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><strong>{{ $design->title }}</strong></td>
                        <td>{{ $design->productType?->name ?? '-' }}</td>
                        <td>{{ $design->price !== null ? ($currencySymbols[$design->currency ?? 'INR'] . ' ' . number_format($design->price, 2)) : '-' }}</td>
                        <td><span class="badge bg-{{ $design->is_featured ? 'success' : 'secondary' }}">{{ $design->is_featured ? 'Yes' : 'No' }}</span></td>
                        <td><span class="badge bg-{{ $design->is_active ? 'success' : 'danger' }}">{{ $design->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td><small>{{ $design->start_date ? $design->start_date->format('M d') : '-' }} to {{ $design->end_date ? $design->end_date->format('M d') : '-' }}</small></td>
                        <td>
                            <a href="{{ route('admin.designs.edit', $design) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" action="{{ route('admin.designs.destroy', $design) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No style galleries found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $designs->links() }}
    </div>
</div>
@endsection
