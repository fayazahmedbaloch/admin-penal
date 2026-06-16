@extends('layouts.admin')
@section('title', 'Create Product Type')
@section('page-title', 'Create Product Type')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="card">
                <div class="card-header bg-light"><h5 class="mb-0">Product Type Form</h5></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.product-types.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Type <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create</button>
                            <a href="{{ route('admin.product-types.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
