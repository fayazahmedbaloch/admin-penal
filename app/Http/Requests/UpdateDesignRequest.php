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
            'product_type_id' => 'nullable|exists:product_types,id',
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('designs')->ignore($this->route('design')),
            ],
            // allow larger upload then compress server-side to meet 2048KB requirement
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'price' => 'nullable|numeric|min:0',
            'currency' => ['nullable', 'in:INR,USD,EUR,GBP,PKR'],
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'sort_order' => 'integer',
            'description' => 'nullable|string|max:1000',
        ];
    }
}
