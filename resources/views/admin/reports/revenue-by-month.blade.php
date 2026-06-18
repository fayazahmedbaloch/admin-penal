@extends('layouts.admin')

@section('title', 'Revenue by Month')
@section('page-title', 'Revenue by Month')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header bg-light"><h5 class="mb-0">Revenue by Month</h5></div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-2"><input type="date" name="start_date" class="form-control" value="{{ old('start_date', $startDate->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><input type="date" name="end_date" class="form-control" value="{{ old('end_date', $endDate->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Month</th><th>Currency</th><th>Revenue</th></tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row->month . '-01')->format('F Y') }}</td>
                            <td>{{ strtoupper($row->currency) }}</td>
                            <td>{{ number_format($row->revenue, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-4">No revenue data available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
