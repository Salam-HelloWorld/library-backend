<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    use ApiResponse;
    public function store(StoreBookRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('books', 'public');
        }

        $book = Book::create($data);
        $book->load('category');

       return $this->success([
        'message' => 'Book created successfully',
        'book' => new BookResource($book),
        ], 201);
    }
   public function availableByCategory($categoryId)
{
    $category = Category::find($categoryId);

    if (! $category) {
        return $this->error('CATEGORY_NOT_FOUND', 'Category not found.', 404);
    }

    $books = Book::with('category')
        ->where('category_id', $categoryId)
        ->where('quantity', '>', 0)
        ->get();

    return $this->success(BookResource::collection($books));
}



}
