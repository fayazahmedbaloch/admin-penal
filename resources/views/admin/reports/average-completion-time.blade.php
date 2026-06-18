@extends('layouts.admin')

@section('title', 'Average Completion Time')
@section('page-title', 'Average Completion Time')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header bg-light"><h5 class="mb-0">Average Completion Time</h5></div>
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-2"><input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($startDate)->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><input type="date" name="end_date" class="form-control" value="{{ old('end_date', optional($endDate)->format('Y-m-d')) }}"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filter</button></div>
            </form>
            <div class="p-4 bg-light rounded">
                @if($averageCompletionTime)
                    <h2 class="mb-1">{{ $averageCompletionTime }}</h2>
                    <p class="text-muted">Average time from order creation to completion.</p>
                @else
                    <p class="text-muted mb-0">No completed order data available for this range.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
