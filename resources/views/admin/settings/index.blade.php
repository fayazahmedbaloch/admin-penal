@extends('layouts.admin')

@section('page-title', 'Settings')
@section('page-subtitle', 'Manage admin preferences and notification settings')

@section('content')
<div class="card p-4">
    <h5 class="mb-4">Application Settings</h5>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="row gx-3">
            <div class="col-md-6 mb-3">
                <label class="form-label">Support Email</label>
                <input type="email" name="support_email" class="form-control" value="{{ old('support_email', $settings['support_email'] ?? '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Support Phone</label>
                <input type="text" name="support_phone" class="form-control" value="{{ old('support_phone', $settings['support_phone'] ?? '') }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Timezone</label>
            <input type="text" name="timezone" class="form-control" value="{{ old('timezone', $settings['timezone'] ?? config('app.timezone')) }}">
            <div class="form-text">Use a timezone identifier like UTC, Asia/Karachi, or America/New_York.</div>
        </div>

        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="notify_new_orders" name="notify_new_orders" value="1" {{ old('notify_new_orders', $settings['notify_new_orders'] ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="notify_new_orders">Notify me about new orders</label>
        </div>

        <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" id="notify_production_updates" name="notify_production_updates" value="1" {{ old('notify_production_updates', $settings['notify_production_updates'] ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="notify_production_updates">Notify me about production status updates</label>
        </div>

        <button type="submit" class="btn btn-primary">Save Settings</button>
    </form>
</div>
@endsection
