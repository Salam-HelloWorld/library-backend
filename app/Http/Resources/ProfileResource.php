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
                'image'         => $this->profile?->image
                    ? asset('storage/' . $this->profile->image)
                    : null,
            ],
            'stats' => [
                'orders_count'         => (int) ($this->orders_count ?? 0),
                'favorites_count'      => (int) ($this->favorites_count ?? 0),
                'borrowed_books_count' => (int) ($this->borrowed_books_count ?? 0),
            ],
        ];
    }
}