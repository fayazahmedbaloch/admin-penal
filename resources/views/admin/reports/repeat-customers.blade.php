@extends('layouts.admin')

@section('title', 'Repeat Customers')
@section('page-title', 'Repeat Customers')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header bg-light"><h5 class="mb-0">Repeat Customers</h5></div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-2"><input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($startDate)->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><input type="date" name="end_date" class="form-control" value="{{ old('end_date', optional($endDate)->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Customer</th><th>Orders</th></tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                        <tr>
                            <td>{{ $row->customer_name }}</td>
                            <td>{{ $row->total_orders }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center py-4">No repeat customer data available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
