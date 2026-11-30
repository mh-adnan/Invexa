<?php

namespace App\Http\Requests\Admin\Inventory;

use App\Models\Inventory\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Product $product */
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products')->ignore($product->id)],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products')->ignore($product->id)],
            'barcode' => ['nullable', 'string', 'max:100', Rule::unique('products')->ignore($product->id)],
            'description' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'unit_id' => ['nullable', 'exists:unit_of_measurements,id'],
            'tax_id' => ['nullable', 'exists:tax_configs,id'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'is_tax_inclusive' => ['boolean'],
            'min_stock_level' => ['integer', 'min:0'],
            'reorder_level' => ['integer', 'min:0'],
            'track_batch' => ['boolean'],
            'track_serial' => ['boolean'],
            'track_expiry' => ['boolean'],
            'status' => ['boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:2048'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->slug ?: Str::slug($this->name),
            'is_tax_inclusive' => $this->boolean('is_tax_inclusive', false),
            'track_batch' => $this->boolean('track_batch', false),
            'track_serial' => $this->boolean('track_serial', false),
            'track_expiry' => $this->boolean('track_expiry', false),
            'status' => $this->boolean('status', true),
        ]);
    }
}
