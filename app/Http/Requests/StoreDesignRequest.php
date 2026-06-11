<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDesignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create designs');
    }

    public function rules(): array
    {
        return [
            'design_category_id' => 'nullable|exists:design_categories,id',
            'title' => 'required|string|max:255|unique:designs',
            'product_type' => ['nullable', Rule::in(['Hat', 'Hoodie', 'Sweatshirt', 'Other'])],
            // allow larger upload then compress server-side to meet 2048KB requirement
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'sort_order' => 'integer',
            'description' => 'nullable|string|max:1000',
        ];
    }
}
