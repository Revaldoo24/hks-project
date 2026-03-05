<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\SanitizesInput;
use App\Models\Subholding;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubholdingRequest extends FormRequest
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
        /** @var Subholding|null $subholding */
        $subholding = $this->route('subholding');

        return [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('subholdings', 'slug')->ignore($subholding?->id)],
            'name' => ['required', 'array'],
            'name.id' => ['required', 'string', 'max:255'],
            'name.en' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'array'],
            'tagline.id' => ['nullable', 'string', 'max:255'],
            'tagline.en' => ['nullable', 'string', 'max:255'],
            'profile' => ['required', 'array'],
            'profile.id' => ['required', 'string'],
            'profile.en' => ['required', 'string'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'promo_title' => ['nullable', 'array'],
            'promo_title.id' => ['nullable', 'string', 'max:255'],
            'promo_title.en' => ['nullable', 'string', 'max:255'],
            'promo_description' => ['nullable', 'array'],
            'promo_description.id' => ['nullable', 'string'],
            'promo_description.en' => ['nullable', 'string'],
            'shopee_url' => ['nullable', 'url:https'],
            'tiktok_url' => ['nullable', 'url:https'],
            'instagram_url' => ['nullable', 'url:https'],
            'whatsapp_url' => ['nullable', 'url:https'],
            'support_email' => ['nullable', 'email', 'max:255'],
            'support_phone' => ['nullable', 'string', 'max:50'],
            'office_address' => ['nullable', 'string', 'max:1000'],
            'meta_title' => ['nullable', 'array'],
            'meta_title.id' => ['nullable', 'string', 'max:255'],
            'meta_title.en' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'array'],
            'meta_description.id' => ['nullable', 'string', 'max:500'],
            'meta_description.en' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
