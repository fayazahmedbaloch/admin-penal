<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create designs');
    }

    public function rules(): array
    {
        $uniqueRule = Rule::unique('product_types');

        if ($this->route('productType')) {
            $uniqueRule->ignore($this->route('productType'));
        }

        return [
            'name' => ['required', 'string', 'max:255', $uniqueRule],
            'is_active' => 'boolean',
        ];
    }
}
