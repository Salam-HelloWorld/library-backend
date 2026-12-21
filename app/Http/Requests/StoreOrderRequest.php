<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivery_location'   => ['required', 'string', 'max:255'],
            'payment_method'      => ['required', 'in:cash_on_delivery,shamcash'],
            'transaction_number' => ['required_if:payment_method,shamcash', 'nullable', 'string', 'max:100'],
            'notes'               => ['nullable', 'string', 'max:1000'],
            'items'               => ['required', 'array', 'min:1'],
            //*بلارافيل معناها انو يمشي على عناصر المصفوفة 
            'items.*.book_id'     => ['required', 'integer', 'distinct', 'exists:books,id'],//معناها انو يتاكد انو مميز بقلب الطلب وانو هو موجود اساسا بمصفوفة الكتب
            'items.*.quantity'    => ['sometimes', 'integer', 'min:1'],//معناها انو احيانا بكون واحيانا لا عادي
            'items.*.return_date' => ['required', 'date_format:Y-m-d', 'after:today'],
        ];
    }
}