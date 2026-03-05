<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\SanitizesInput;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    use SanitizesInput;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Product|null $product */
        $product = $this->route('product');

        return [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('products', 'slug')->ignore($product?->id)],
            'category' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'array'],
            'name.id' => ['required', 'string', 'max:255'],
            'name.en' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'array'],
            'summary.id' => ['nullable', 'string', 'max:500'],
            'summary.en' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'array'],
            'description.id' => ['required', 'string'],
            'description.en' => ['required', 'string'],
            'price_label' => ['nullable', 'string', 'max:120'],
            'warranty_info' => ['nullable', 'string', 'max:255'],
            'feature_highlights' => ['nullable', 'string'],
            'technical_specs' => ['nullable', 'string'],
            'gallery_images' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cta_url' => ['nullable', 'url:https'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
