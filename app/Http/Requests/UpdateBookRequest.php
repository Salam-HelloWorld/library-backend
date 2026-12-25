<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

    return $user !== null && $user->role === 'owner';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
       return [
    'category_id'    => ['sometimes', 'integer', 'exists:categories,id'],
    'title'          => ['sometimes', 'string', 'max:255'],
    'title_ar'       => ['sometimes', 'nullable', 'string', 'max:255'],
    'author'         => ['sometimes', 'string', 'max:255'],
    'author_ar'      => ['sometimes', 'nullable', 'string', 'max:255'],
    'quantity'       => ['sometimes', 'integer', 'min:0'],
    'price'          => ['sometimes', 'numeric', 'gt:0'],
    'description'    => ['sometimes', 'nullable', 'string'],
    'description_ar' => ['sometimes', 'nullable', 'string'],
    'cover'          => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
]; 
    }
}
