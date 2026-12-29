<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isAr = app()->getLocale() === 'ar';

        $title = ($isAr && !empty($this->title_ar)) ? $this->title_ar : $this->title;
        $author = ($isAr && !empty($this->author_ar)) ? $this->author_ar : $this->author;
        $description = ($isAr && !empty($this->description_ar)) ? $this->description_ar : $this->description;

        $coverUrl = null;
        if (!empty($this->cover)) {
            $coverUrl = url('/api/v1/media/' . ltrim($this->cover, '/'));
        }

        $createdAt = $this->created_at?->toDateTimeString();

        return [
            'id'             => $this->id,
            'category_id'    => $this->category_id,
            'category'       => $this->whenLoaded('category', function () use ($isAr) {
                if (!$this->category) {
                    return null;
                }

                $categoryName = ($isAr && !empty($this->category->name_ar))
                    ? $this->category->name_ar
                    : $this->category->name;

                return [
                    'id'   => $this->category->id,
                    'name' => $categoryName,
                ];
            }),
            'title'          => $title,
            'title_ar'       => $this->title_ar,
            'author'         => $author,
            'author_ar'      => $this->author_ar,
            'quantity'       => (int) $this->quantity,
            'price'          => (float) $this->price,
            'description'    => $description,
            'description_ar' => $this->description_ar,
            'cover_url'      => $coverUrl,
            'created_at'     => $createdAt,
        ];
    }
}
