<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'category_id' => $this->category_id,
            'category'    => $this->whenLoaded('category', fn () => [
                'id'   => $this->category->id,
                'name' => $this->category->name,
            ]),
            'title'       => $this->title,
            'author'      => $this->author,
            'quantity'    => (int) $this->quantity,
            'price'       => (float) $this->price,
            'description' => $this->description,
            'cover_url'   => $this->cover ? Storage::url($this->cover) : null,
            'created_at'  => $this->created_at?->toDateTimeString(),
        ];
    }
}
