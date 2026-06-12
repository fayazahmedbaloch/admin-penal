@extends('layouts.admin')
@section('title', 'SMS Logs')
@section('page-title', 'SMS Logs')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Order</th><th>Phone</th><th>Event</th><th>Status</th><th>Sent</th></tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $log->order->order_number }}</td>
                        <td>{{ $log->phone_number }}</td>
                        <td>{{ $log->event_key }}</td>
                        <td><span class="badge bg-{{ $log->status === 'sent' ? 'success' : ($log->status === 'failed' ? 'danger' : 'warning') }}">{{ $log->status }}</span></td>
                        <td>{{ $log->sent_at?->format('M d H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4">No logs</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
