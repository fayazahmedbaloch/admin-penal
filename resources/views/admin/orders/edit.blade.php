@extends('layouts.admin')

@section('title', 'Edit Order')
@section('page-title', 'Edit Order #' . $order->order_number)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Edit Order</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required>
                                @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number', $order->phone_number) }}" required>
                                @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="product_type" class="form-label">Product Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('product_type') is-invalid @enderror" id="product_type" name="product_type" required>
                                    <option value="Hat" @selected(old('product_type', $order->product_type) === 'Hat')>Hat</option>
                                    <option value="Hoodie" @selected(old('product_type', $order->product_type) === 'Hoodie')>Hoodie</option>
                                    <option value="Sweatshirt" @selected(old('product_type', $order->product_type) === 'Sweatshirt')>Sweatshirt</option>
                                    <option value="Other" @selected(old('product_type', $order->product_type) === 'Other')>Other</option>
                                </select>
                                @error('product_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="product_size" class="form-label">Product Size <span class="text-danger">*</span></label>
                                <select class="form-select @error('product_size') is-invalid @enderror" id="product_size" name="product_size" required>
                                    <option value="">Select Size</option>
                                    @foreach($sizes as $size)
                                    <option value="{{ $size->name }}" @selected(old('product_size', $order->product_size) === $size->name)>{{ $size->name }}</option>
                                    @endforeach
                                </select>
                                @error('product_size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Design</label>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start d-flex align-items-center justify-content-between" type="button" id="designDropdownButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="d-flex align-items-center" id="designDropdownLabel">
                                            <img id="designDropdownImage" src="" alt="" class="rounded me-2" style="width:32px;height:32px;object-fit:cover;display:none;">
                                            <span id="designDropdownText">None</span>
                                        </span>
                                    </button>
                                    <ul class="dropdown-menu w-100" aria-labelledby="designDropdownButton" style="max-height: 360px; overflow:auto;">
                                        <li>
                                            <button class="dropdown-item d-flex align-items-center" type="button" data-value="" data-image="">
                                                <span>None</span>
                                            </button>
                                        </li>
                                        @foreach($designs as $design)
                                        <li>
                                            <button class="dropdown-item d-flex align-items-center" type="button" data-value="{{ $design->id }}" data-image="{{ $design->image ? asset($design->image) : '' }}">
                                                @if($design->image)
                                                <img src="{{ asset($design->image) }}" alt="{{ $design->title }}" class="rounded me-2" style="width:36px;height:36px;object-fit:cover;">
                                                @endif
                                                <span>{{ $design->title }}</span>
                                            </button>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <input type="hidden" name="design_id" id="design_id" value="{{ old('design_id', $order->design_id) }}">
                                @error('design_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                                <div id="design_preview_container" class="mt-3" style="display: none;">
                                    <label class="form-label mb-1">Selected Design Image</label>
                                    <div>
                                        <img id="design_preview_image" src="" alt="Design preview" class="img-fluid rounded" style="max-width: 160px; max-height: 160px; border:1px solid #dee2e6; padding:4px;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="color_1" class="form-label">Color 1 <span class="text-danger">*</span></label>
                                <select class="form-select @error('color_1') is-invalid @enderror" id="color_1" name="color_1" required>
                                    <option value="">Select Color</option>
                                    @foreach($colors as $color)
                                    <option value="{{ $color->name }}" @selected(old('color_1', $order->color_1) === $color->name)>{{ $color->name }}</option>
                                    @endforeach
                                </select>
                                @error('color_1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="color_2" class="form-label">Color 2 <span class="text-danger">*</span></label>
                                <select class="form-select @error('color_2') is-invalid @enderror" id="color_2" name="color_2" required>
                                    <option value="">Select Color</option>
                                    @foreach($colors as $color)
                                    <option value="{{ $color->name }}" @selected(old('color_2', $order->color_2) === $color->name)>{{ $color->name }}</option>
                                    @endforeach
                                </select>
                                @error('color_2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name_on_product" class="form-label">Name on Product</label>
                                <input type="text" class="form-control @error('name_on_product') is-invalid @enderror" id="name_on_product" name="name_on_product" value="{{ old('name_on_product', $order->name_on_product) }}">
                                @error('name_on_product')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="special_instructions" class="form-label">Special Instructions</label>
                            <textarea class="form-control @error('special_instructions') is-invalid @enderror" id="special_instructions" name="special_instructions" rows="4">{{ old('special_instructions', $order->special_instructions) }}</textarea>
                            @error('special_instructions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Order</button>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">Cancel</a>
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
    document.addEventListener('DOMContentLoaded', function () {
        const designInput = document.getElementById('design_id');
        const dropdownItems = document.querySelectorAll('#designDropdownButton + .dropdown-menu .dropdown-item');
        const dropdownText = document.getElementById('designDropdownText');
        const dropdownImage = document.getElementById('designDropdownImage');
        const previewContainer = document.getElementById('design_preview_container');
        const previewImage = document.getElementById('design_preview_image');

        function updateDesignSelection(value, imageUrl, label) {
            designInput.value = value || '';
            dropdownText.textContent = label || 'None';

            if (imageUrl) {
                dropdownImage.src = imageUrl;
                dropdownImage.alt = label || 'Selected design';
                dropdownImage.style.display = 'inline-block';
                previewImage.src = imageUrl;
                previewImage.alt = label || 'Design preview';
                previewContainer.style.display = 'block';
            } else {
                dropdownImage.style.display = 'none';
                previewContainer.style.display = 'none';
            }
        }

        dropdownItems.forEach(function (item) {
            item.addEventListener('click', function () {
                updateDesignSelection(this.dataset.value, this.dataset.image, this.textContent.trim());
            });
        });

        if (designInput.value) {
            const selectedOption = Array.from(dropdownItems).find(function (item) {
                return item.dataset.value === designInput.value;
            });
            if (selectedOption) {
                updateDesignSelection(selectedOption.dataset.value, selectedOption.dataset.image, selectedOption.textContent.trim());
            }
        }
    });
</script>
@endsection
