<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDesignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('edit designs');
    }

    public function rules(): array
    {
        return [
            'design_category_id' => 'nullable|exists:design_categories,id',
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('designs')->ignore($this->route('design')),
            ],
            'product_type' => ['nullable', Rule::in(['Hat', 'Hoodie', 'Sweatshirt', 'Other'])],
            // allow larger upload then compress server-side to meet 2048KB requirement
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'sort_order' => 'integer',
            'description' => 'nullable|string|max:1000',
        ];
    }
}
