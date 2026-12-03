<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreGameRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'title' => ['required', 'string', 'max:150'],
            'synopsis' => ['required', 'string'],
            'release_year' => ['required', 'integer', 'min:1970', 'max:2100'],
            'rating' => ['required', 'min:0', 'max:5'],
            'playtime_hours' => ['required', 'integer', 'min:0'],
            'cover_url' => ['required', 'url'],
            'status' => ['required'],
            'category_id' => ['required', 'exists:categories,id'],
            'platform_ids' => ['array'],
            'platform_ids.*' => ['exists:platforms,id'],
            'featured' => ['boolean'],
        ];
    }
}
