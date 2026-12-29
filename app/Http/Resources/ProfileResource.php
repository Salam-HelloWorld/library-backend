<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $image = $this->profile?->image;
        $imageUrl = null;

        if (!empty($image)) {
            $cleanPath = ltrim($image, '/');

            if (str_starts_with($cleanPath, 'http://') || str_starts_with($cleanPath, 'https://')) {
                $imageUrl = $cleanPath;
            } elseif (str_starts_with($cleanPath, 'images/')) {
                // صور السيدر الثابتة في public/images/profiles/
                $imageUrl = url('/api/v1/media/' . $cleanPath);
            } else {
                // صور مرفوعة من المستخدم في storage/app/public/
                $cleanPath = preg_replace('#^(storage/|public/)#', '', $cleanPath);
                $imageUrl = url('/api/v1/media/' . $cleanPath);
            }
        }

        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role'  => $this->role ?? null,
            'profile' => [
                'address'       => $this->profile?->address,
                'date_of_birth' => $this->profile?->date_of_birth,
                'bio'           => $this->profile?->bio,
                'image'         => $imageUrl,
            ],
            'stats' => [
                'orders_count'         => (int) ($this->orders_count ?? 0),
                'favorites_count'      => (int) ($this->favorites_count ?? 0),
                'borrowed_books_count' => (int) ($this->borrowed_books_count ?? 0),
            ],
        ];
    }
}