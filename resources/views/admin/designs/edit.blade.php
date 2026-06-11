@extends('layouts.admin')

@section('title', 'Edit Design')
@section('page-title', 'Edit Design')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Edit Design</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.designs.update', $design) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $design->title) }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="design_category_id" class="form-label">Category</label>
                                <select class="form-select @error('design_category_id') is-invalid @enderror" id="design_category_id" name="design_category_id">
                                    <option value="">None</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('design_category_id', $design->design_category_id) == $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="product_type" class="form-label">Product Type</label>
                                <select class="form-select @error('product_type') is-invalid @enderror" id="product_type" name="product_type">
                                    <option value="">Any</option>
                                    <option value="Hat" @selected(old('product_type', $design->product_type) === 'Hat')>Hat</option>
                                    <option value="Hoodie" @selected(old('product_type', $design->product_type) === 'Hoodie')>Hoodie</option>
                                    <option value="Sweatshirt" @selected(old('product_type', $design->product_type) === 'Sweatshirt')>Sweatshirt</option>
                                    <option value="Other" @selected(old('product_type', $design->product_type) === 'Other')>Other</option>
                                </select>
                            </div>
                        </div>

                        @if($design->image)
                        <div class="mb-3">
                            <img src="{{ asset('public/' . $design->image) }}" alt="{{ $design->title }}" style="max-width: 200px;">
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', $design->start_date?->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date', $design->end_date?->format('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" @checked(old('is_featured', $design->is_featured))>
                                    <label class="form-check-label" for="is_featured">
                                        Featured Design
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $design->is_active))>
                                    <label class="form-check-label" for="is_active">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $design->description) }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Design</button>
                            <a href="{{ route('admin.designs.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
