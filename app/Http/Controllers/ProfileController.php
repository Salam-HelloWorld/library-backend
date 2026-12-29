<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequeste;
use App\Http\Resources\ProfileResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\OrderItem;

class ProfileController extends Controller
{
    use ApiResponse;

    public function show(Request $request)
    {
        $user = $request->user();

        $user->load('profile')->loadCount('orders');

        $user->borrowed_books_count = (int) OrderItem::whereHas('order', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->sum('quantity');

        $user->favorites_count = $user->favoriteBooks()->count();

        return $this->success([
            'message' => 'Profile retrieved successfully!',
            'profile' => new ProfileResource($user),
        ]);
    }

    public function update(UpdateProfileRequeste $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        $userUpdates = array_intersect_key($validated, array_flip(['name', 'email']));
        if (! empty($userUpdates)) {
            $user->update($userUpdates);
        }

        $profileUpdates = array_intersect_key(
            $validated,
            array_flip(['address', 'date_of_birth', 'bio'])
        );

        if ($request->hasFile('image')) {
            $oldImage = $user->profile?->image;
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            $profileUpdates['image'] = $request->file('image')->store('profiles', 'public');
        }

        if (! empty($profileUpdates) || ! $user->profile) {
            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                $profileUpdates
            );
        }

        $user->load('profile')->loadCount('orders');

        $user->borrowed_books_count = (int) OrderItem::whereHas('order', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->sum('quantity');

        $user->favorites_count = $user->favoriteBooks()->count();

        return $this->success([
            'message' => 'Profile updated successfully!',
            'profile' => new ProfileResource($user),
        ]);
    }
}