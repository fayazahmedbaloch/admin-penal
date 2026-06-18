@extends('layouts.admin')

@section('title', 'Create New Style Gallery')
@section('page-title', 'Create New Style Gallery')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Style Gallery Form</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.designs.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="product_type_id" class="form-label">Product Type</label>
                                <select class="form-select @error('product_type_id') is-invalid @enderror" id="product_type_id" name="product_type_id">
                                    <option value="">None</option>
                                    @foreach($productTypes as $productType)
                                    <option value="{{ $productType->id }}" @selected(old('product_type_id')==$productType->id)>{{ $productType->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="product_size_ids" class="form-label">
                                    Product Sizes
                                </label>

                                <div class="dropdown" id="product_size_dropdown">
                                    <button
                                        type="button"
                                        class="form-select text-start @error('product_size_ids') is-invalid @enderror"
                                        id="product_size_ids"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                        style="cursor:pointer;">
                                        <span id="product_size_ids_label">Select sizes</span>
                                    </button>
                                    <div class="dropdown-menu w-100 p-2" style="max-height:260px; overflow-y:auto;" aria-labelledby="product_size_ids">
                                        @foreach($productSizes as $size)
                                        <div class="form-check product-size-option" data-product-type-id="{{ $size->product_type_id }}">
                                            <input
                                                class="form-check-input product-size-checkbox"
                                                type="checkbox"
                                                name="product_size_ids[]"
                                                value="{{ $size->id }}"
                                                id="product_size_{{ $size->id }}"
                                                @checked(in_array($size->id, old('product_size_ids', [])))
                                                >
                                            <label class="form-check-label" for="product_size_{{ $size->id }}">
                                                {{ $size->name }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                @error('product_size_ids')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <div class="input-group">
                                <select name="currency" id="currency" class="form-select @error('currency') is-invalid @enderror" style="max-width:120px;">
                                    <!-- <option value="INR" @selected(old('currency')=='INR')>₹ INR</option> -->
                                    <option value="USD" @selected(old('currency')=='USD' ) selected>$ USD</option>
                                    <!-- <option value="EUR" @selected(old('currency')=='EUR')>€ EUR</option>
                                    <option value="GBP" @selected(old('currency')=='GBP')>£ GBP</option>
                                    <option value="PKR" @selected(old('currency')=='PKR')>Rs. PKR</option> -->
                                </select>
                                <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}">
                            </div>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @error('currency')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*" required>
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1">
                                    <label class="form-check-label" for="is_featured">
                                        Featured Design
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                    <label class="form-check-label" for="is_active">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4"></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create Design</button>
                            <a href="{{ route('admin.designs.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    const $typeSelect = $('#product_type_id');
    const $sizeLabel = $('#product_size_ids_label');
    const $sizeMenu = $('#product_size_dropdown .dropdown-menu');

    function updateSizeLabel() {
        const $checked = $sizeMenu.find('.product-size-checkbox:checked');

        if ($checked.length === 0) {
            $sizeLabel.text('Select sizes');
            return;
        }

        const names = $checked.map(function() {
            return $(this).siblings('label').text().trim();
        }).get();

        $sizeLabel.text(names.join(', '));
    }

    function filterSizes() {
        const selectedTypeId = String($typeSelect.val() || '').trim();

        $sizeMenu.find('.product-size-option').each(function() {
            const $row = $(this);
            const optionTypeId = String($row.attr('data-product-type-id') ?? '').trim();
            const visible = !selectedTypeId || !optionTypeId || optionTypeId === selectedTypeId;

            $row.toggle(visible);

            if (!visible) {
                $row.find('.product-size-checkbox').prop('checked', false);
            }
        });

        updateSizeLabel();
    }

    // Prevent the dropdown from closing when a checkbox/label inside it is clicked.
    $sizeMenu.on('click', function(e) {
        e.stopPropagation();
    });

    $sizeMenu.on('change', '.product-size-checkbox', updateSizeLabel);

    $typeSelect.on('change', filterSizes);
    filterSizes();
});
</script>
@endsection