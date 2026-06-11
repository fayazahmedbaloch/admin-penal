<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDesignCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->can('create designs');
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:design_categories',
            'type' => ['required', Rule::in(['Holiday', 'School', 'Event', 'General'])],
            'is_active' => 'boolean',
        ];
    }
}
