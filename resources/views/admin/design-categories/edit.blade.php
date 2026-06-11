@extends('layouts.admin')
@section('title', 'Edit Category')
@section('page-title', 'Edit Design Category')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="card">
                <div class="card-header bg-light"><h5 class="mb-0">Edit Category</h5></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.design-categories.update', $designCategory) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $designCategory->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="Holiday" @selected(old('type', $designCategory->type) === 'Holiday')>Holiday</option>
                                <option value="School" @selected(old('type', $designCategory->type) === 'School')>School</option>
                                <option value="Event" @selected(old('type', $designCategory->type) === 'Event')>Event</option>
                                <option value="General" @selected(old('type', $designCategory->type) === 'General')>General</option>
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $designCategory->is_active))>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.design-categories.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
