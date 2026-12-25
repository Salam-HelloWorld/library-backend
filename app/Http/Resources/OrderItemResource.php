<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isAr = app()->getLocale() === 'ar';

        return [
            'id'          => $this->id,
            'book_id'     => $this->book_id,
            'title'       => $this->whenLoaded('book', function () use ($isAr) {
                if ($this->book === null) {
                    return null;
                }

                if ($isAr && !empty($this->book->title_ar)) {
                    return $this->book->title_ar;
                }

                return $this->book->title;
            }),
            'quantity'    => (int) $this->quantity,
            'unit_price'  => (float) $this->unit_price,
            'subtotal'    => (float) ($this->quantity * $this->unit_price),
            'return_date' => $this->return_date,
        ];
    }
}