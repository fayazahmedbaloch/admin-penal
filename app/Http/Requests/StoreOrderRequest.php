<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'product_type' => ['required', Rule::in(['Hat', 'Hoodie', 'Sweatshirt', 'Other'])],
            'product_size' => ['required', 'string', 'max:50', Rule::exists('product_sizes', 'name')->where('is_active', true)],
            'design_id' => 'nullable|exists:designs,id',
            'color_1' => ['required', 'string', 'max:100', Rule::exists('colors', 'name')->where('is_active', true)],
            'color_2' => ['required', 'string', 'max:100', Rule::exists('colors', 'name')->where('is_active', true), 'different:color_1'],
            'name_on_product' => 'nullable|string|max:255',
            'special_instructions' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'color_2.different' => 'Color 2 must be different from Color 1',
            'product_type.in' => 'Invalid product type selected',
        ];
    }
}
