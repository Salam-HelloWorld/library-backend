<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $books = $request->user()
            ->favoriteBooks()
            ->with('category')
            ->latest('favorites.created_at')
            ->get();

        return $this->success([
            'favorites' => BookResource::collection($books),
        ]);
    }

    public function toggle(Request $request, Book $book)
    {
        $user = $request->user();

        $changes = $user->favoriteBooks()->toggle($book->id);
        $isFavorite = !empty($changes['attached']);

        return $this->success([
            'message'     => $isFavorite ? 'Added to favorites' : 'Removed from favorites',
            'is_favorite' => $isFavorite,
            'book_id'     => $book->id,
        ]);
    }
}