@extends('layouts.admin')
@section('title', 'Edit SMS Template')
@section('page-title', 'Edit SMS Template')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-light"><h5 class="mb-0">{{ $template->title }}</h5></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.sms-templates.update', $template) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Event Key</label>
                            <input type="text" class="form-control" value="{{ $template->event_key }}" disabled>
                            <small class="text-muted">This cannot be changed</small>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="6" required>{{ old('message', $template->message) }}</textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted d-block mt-2">
                                Available variables: {customer_name}, {order_number}, {product_type}, {status}
                            </small>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $template->is_active))>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                        <div class="alert alert-info">
                            <strong>Preview:</strong>
                            <p id="preview">{{ $template->message }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Template</button>
                            <a href="{{ route('admin.sms-templates.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('message').addEventListener('input', function() {
    document.getElementById('preview').textContent = this.value;
});
</script>
@endsection
