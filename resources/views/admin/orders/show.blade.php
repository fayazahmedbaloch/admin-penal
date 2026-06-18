@extends('layouts.admin')

@section('title', 'Order Details')
@section('page-title', 'Order #' . $order->order_number)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Order Details</h5>
                        <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Customer Information</h6>
                            <p class="mb-1"><strong>Name:</strong> {{ $order->customer_name }}</p>
                            <p class="mb-1"><strong>Phone:</strong> {{ $order->phone_number }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Product Information</h6>
                            <p class="mb-1"><strong>Type:</strong> {{ $order->product_type }}</p>
                            <p class="mb-1"><strong>Size:</strong> {{ $order->product_size }}</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Style Gallery & Colors</h6>
                            <p class="mb-1"><strong>Style Gallery:</strong> {{ $order->design?->title ?? 'None' }}</p>
                            <p class="mb-1"><strong>Color 1:</strong> <span class="badge" style="background-color: {{ strtolower($order->color_1) }}; color: white;">{{ $order->color_1 }}</span></p>
                            <p class="mb-1"><strong>Color 2:</strong> <span class="badge" style="background-color: {{ strtolower($order->color_2) }}; color: white;">{{ $order->color_2 }}</span></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Additional Info</h6>
                            <p class="mb-1"><strong>Name on Product:</strong> {{ $order->name_on_product ?? 'N/A' }}</p>
                            <p class="mb-1"><strong>Special Instructions:</strong> {{ $order->special_instructions ?? 'None' }}</p>
                            
                            <p class="mb-1"><strong>Order Created:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                            @if($order->started_at)
                            <p class="mb-1"><strong>Started:</strong> {{ $order->started_at->format('M d, Y H:i') }}</p>
                            @endif
                            @if($order->completed_at)
                            <p class="mb-1"><strong>Completed:</strong> {{ $order->completed_at->format('M d, Y H:i') }}</p>
                            @endif
                            @if($order->picked_up_at)
                            <p class="mb-1"><strong>Picked Up:</strong> {{ $order->picked_up_at->format('M d, Y H:i') }}</p>
                            @endif
                        </div>
                    </div>
                    <!-- <hr> -->
                    <!-- <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">Timeline</h6>
                            
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">User</h6>
                            <p class="mb-1"><strong>Created By:</strong> {{ $order->createdBy?->name ?? 'Mobile App' }}</p>
                        </div>
                    </div> -->
                </div>
            </div>

            @if($statusHistories->count() > 0)
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Status History</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($statusHistories as $history)
                        <div class="timeline-item mb-3">
                            <div class="timeline-marker" style="background-color: #667eea;"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0">{{ ucfirst(str_replace('_', ' ', $history->new_status)) }}</h6>
                                <small class="text-muted">
                                    {{ $history->created_at->format('M d, Y H:i') }}
                                    @if($history->changedByUser)
                                    by {{ $history->changedByUser->name }}
                                    @endif
                                </small>
                                @if($history->notes)
                                <p class="mt-2 mb-0">{{ $history->notes }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            @if($smsLogs->count() > 0)
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">SMS Logs</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Event</th>
                                <th>Status</th>
                                <th>Sent At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($smsLogs as $log)
                            <tr>
                                <td>{{ ucfirst(str_replace('_', ' ', $log->event_key)) }}</td>
                                <td>
                                    @if($log->status === 'sent')
                                        <span class="badge bg-success">Sent</span>
                                    @elseif($log->status === 'failed')
                                        <span class="badge bg-danger">Failed</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $log->sent_at?->format('M d, Y H:i') ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    @if($order->status === 'pending')
                    <form method="POST" action="{{ route('admin.orders.start-production', $order) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100">Start Production</button>
                    </form>
                    @elseif($order->status === 'in_production')
                    <form method="POST" action="{{ route('admin.orders.mark-completed', $order) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">Mark Completed</button>
                    </form>
                    @elseif($order->status === 'completed')
                    <form method="POST" action="{{ route('admin.orders.mark-picked-up', $order) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-info w-100">Mark Picked Up</button>
                    </form>
                    @endif

                    <a href="{{ route('admin.orders.label', $order) }}" class="btn btn-secondary w-100 mb-2">
                        <i class="bi bi-printer"></i> Print Label
                    </a>
                    <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning w-100 mb-2">
                        <i class="bi bi-pencil"></i> Edit
                    </a>

                    @if($order->status !== 'cancelled' && $order->status !== 'picked_up')
                    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Cancel this order?')">
                            Cancel Order
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Send SMS</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.orders.send-sms', $order) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea name="message" id="message" class="form-control" rows="4" maxlength="160" placeholder="Max 160 characters" required></textarea>
                            <small class="text-muted" id="charCount">0/160</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send SMS</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding: 20px 0;
}
.timeline-item {
    display: flex;
    margin-bottom: 30px;
}
.timeline-marker {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    margin-right: 20px;
    flex-shrink: 0;
    margin-top: 5px;
}
.timeline-content {
    flex-grow: 1;
}
</style>

<script>
document.getElementById('message').addEventListener('input', function() {
    document.getElementById('charCount').textContent = this.value.length + '/160';
});
</script>
@endsection
