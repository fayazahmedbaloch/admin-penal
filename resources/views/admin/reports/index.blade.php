@extends('layouts.admin')
@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')
@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-2"><input type="date" name="start_date" class="form-control" value="{{ old('start_date', $startDate->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><input type="date" name="end_date" class="form-control" value="{{ old('end_date', $endDate->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-light"><h6 class="mb-0">Orders Status Distribution</h6></div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-light"><h6 class="mb-0">Popular Products</h6></div>
                <div class="card-body">
                    <ul>
                    @foreach($popularProducts as $p)
                        <li>{{ $p->product_type }}: {{ $p->count }} orders</li>
                    @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
