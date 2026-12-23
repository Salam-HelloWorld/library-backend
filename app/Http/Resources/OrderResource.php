<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $totalPrice = 0;

        if ($this->relationLoaded('items')) {
            $totalPrice = $this->items->sum(function ($item) {
                return $item->quantity * $item->unit_price;
            });
        }

        return [
            'id'                => $this->id,
            'status'            => $this->status,
            'payment_status'    => $this->payment_status,
            'payment_method'    => $this->payment_method,
            'transaction_number' => $this->transaction_number,
            'delivery_location' => $this->delivery_location,
            'notes'             => $this->notes,
            'total_price'       => (float) $totalPrice,
            'borrow_date'       => $this->created_at->toDateString(),

            // إرجاع بيانات صاحب الطلب (كائن واحد) باستخدام UserResource الجاهز — يظهر فقط إذا حمّلنا علاقة user في الكونترولر
            'user'              => new UserResource($this->whenLoaded('user')),

            // إرجاع قائمة كتب الطلب (مصفوفة) وتنسيق كل كتاب بـ OrderItemResource (وتحتوي على return_date لكل كتاب)
            'items'             => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}