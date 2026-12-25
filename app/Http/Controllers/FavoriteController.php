<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
{
    $books = $request->user()
        ->favoriteBooks()
        ->with('category') // TODO: add category.translations & translations after translation merge
        ->latest('favorites.created_at')
        ->get();

    return BookResource::collection($books);
}

    public function toggle(Request $request, Book $book)
    {
        $user = $request->user();

        $attached = $user->favoriteBooks()->toggle($book->id);
        $isFavorite = !empty($attached['attached']);

        return response()->json([
            'message'     => $isFavorite ? 'Added to favorites' : 'Removed from favorites',
            'is_favorite' => $isFavorite,
            'book_id'     => $book->id,
        ]);
    }
}
