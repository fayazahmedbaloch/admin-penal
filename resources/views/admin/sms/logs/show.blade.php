@extends('layouts.admin')

@section('title', 'SMS Log Details')
@section('page-title', 'SMS Log Details')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">SMS Log</h5>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Order</dt>
                <dd class="col-sm-9"><a href="{{ route('admin.orders.show', $log->order) }}">{{ $log->order->order_number }}</a></dd>

                <dt class="col-sm-3">Phone</dt>
                <dd class="col-sm-9">{{ $log->phone_number }}</dd>

                <dt class="col-sm-3">Event</dt>
                <dd class="col-sm-9">{{ $log->event_key }}</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">
                    <span class="badge bg-{{ $log->status === 'sent' ? 'success' : ($log->status === 'failed' ? 'danger' : 'warning') }}">{{ ucfirst($log->status) }}</span>
                </dd>

                <dt class="col-sm-3">Sent At</dt>
                <dd class="col-sm-9">{{ $log->sent_at?->format('M d, Y H:i') ?? 'N/A' }}</dd>

                <dt class="col-sm-3">Message</dt>
                <dd class="col-sm-9"><pre class="p-3 bg-light rounded">{{ $log->message }}</pre></dd>

                <dt class="col-sm-3">Provider Response</dt>
                <dd class="col-sm-9"><code>{{ $log->provider_response ?? 'None' }}</code></dd>
            </dl>
        </div>
    </div>
    <a href="{{ route('admin.sms.logs.index') }}" class="btn btn-secondary">Back to Logs</a>
</div>
@endsection
