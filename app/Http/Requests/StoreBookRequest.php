<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'owner';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id'    => 'required|integer|exists:categories,id',
            'title'          => 'required|string|max:255',
            'title_ar'       => 'nullable|string|max:255',
            'author'         => 'required|string|max:255',
            'author_ar'      => 'nullable|string|max:255',
            'quantity'       => 'required|integer|min:0',
            'price'          => 'required|numeric|gt:0',
            'description'    => 'nullable|string',
            'description_ar' => 'nullable|string',
            'cover'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
