@extends('layouts.admin')
@section('title', 'Colors')
@section('page-title', 'Colors')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-4">
        <h4>Colors</h4>
        <a href="{{ route('admin.colors.create') }}" class="btn btn-primary">New Color</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Hex</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($colors as $color)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $color->name }}</td>
                        <td>
                            @if($color->hex)
                                <span class="d-inline-block me-2" style="width:18px; height:18px; border:1px solid #ddd; background: {{ $color->hex }};"></span>
                                {{ $color->hex }}
                            @else
                                —
                            @endif
                        </td>
                        <td><span class="badge bg-{{ $color->is_active ? 'success' : 'danger' }}">{{ $color->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td>
                            <a href="{{ route('admin.colors.edit', $color) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" action="{{ route('admin.colors.destroy', $color) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this color?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No colors found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $colors->links() }}</div>
</div>
@endsection
