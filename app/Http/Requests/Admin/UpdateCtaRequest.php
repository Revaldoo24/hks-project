<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\SanitizesInput;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCtaRequest extends FormRequest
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
        return [
            'subholding_id' => ['nullable', 'exists:subholdings,id'],
            'campaign_name' => ['required', 'string', 'max:255'],
            'page_key' => ['required', 'string', 'max:100'],
            'title' => ['nullable', 'array'],
            'title.id' => ['nullable', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'button_text' => ['required', 'array'],
            'button_text.id' => ['required', 'string', 'max:100'],
            'button_text.en' => ['required', 'string', 'max:100'],
            'destination_url' => ['required', 'url:https'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
