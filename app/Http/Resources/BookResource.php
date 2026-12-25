<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isAr = app()->getLocale() === 'ar';

        $title = $this->title;
        if ($isAr && !empty($this->title_ar)) {
            $title = $this->title_ar;
        }

        $author = $this->author;
        if ($isAr && !empty($this->author_ar)) {
            $author = $this->author_ar;
        }

        $description = $this->description;
        if ($isAr && !empty($this->description_ar)) {
            $description = $this->description_ar;
        }

        $coverUrl = null;
        if (!empty($this->cover)) {
            $coverUrl = asset('storage/' . $this->cover);
        }

        $createdAt = null;
        if ($this->created_at !== null) {
            $createdAt = $this->created_at->toDateTimeString();
        }

        return [
            'id'             => $this->id,
            'category_id'    => $this->category_id,
            'category'       => $this->whenLoaded('category', function () use ($isAr) {
                $categoryName = $this->category->name;
                if ($isAr && !empty($this->category->name_ar)) {
                    $categoryName = $this->category->name_ar;
                }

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