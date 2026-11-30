<?php

namespace App\Http\Requests\Admin\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:unit_of_measurements,name'],
            'short_name' => ['required', 'string', 'max:10', 'unique:unit_of_measurements,short_name'],
            'is_base_unit' => ['boolean'],
            'status' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_base_unit' => $this->boolean('is_base_unit', false),
            'status' => $this->boolean('status', true),
        ]);
    }
}
