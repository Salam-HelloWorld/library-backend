<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'book_id'     => $this->book_id,
            'title'       => $this->whenLoaded('book', fn () => $this->book?->title),
            //يا لارافيل، إذا كنا أصلاً جايبين بيانات الكتاب بالكونترولر، اطبع حقل تايتل  وحط فيه اسم الكتاب؛ وإذا مو جايبينها، طنّش هالحقل  ولا تروح تسأل قاعدة البيانات عنه
            'quantity'    => (int) $this->quantity,
            'unit_price'  => (float) $this->unit_price,
            'subtotal'    => (float) ($this->quantity * $this->unit_price),//هنا حسبنا المجموع الجزئي للعنصر الواحد بالطلب
            'return_date' => $this->return_date,
        ];
    }
}