<?php

namespace App\Http\Requests\Admin\Inventory;

use App\Models\Inventory\UnitOfMeasurement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var UnitOfMeasurement $unit */
        $unit = $this->route('unit');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('unit_of_measurements')->ignore($unit->id)],
            'short_name' => ['required', 'string', 'max:10', Rule::unique('unit_of_measurements')->ignore($unit->id)],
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
