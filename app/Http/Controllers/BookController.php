<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    use ApiResponse;

    // عرض جميع الكتب لصاحب المكتبة (بما فيها ذات الكمية 0)
    public function index(): JsonResponse
    {
        $books = Book::with('category')
            ->latest()
            ->get();

        return $this->success(BookResource::collection($books));
    }

    // طلب 3 إجباري
  

public function store(StoreBookRequest $request): JsonResponse
{
    $data = $request->validated();

    $book = DB::transaction(function () use ($request, $data) {
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('books', 'public');
        }

        // ضمان وجود قيمة احتياطية إذا كان أحد الحقول اختيارياً في الـ Request
        $data['title_ar']       = $data['title_ar'] ?? $data['title'];
        $data['author_ar']      = $data['author_ar'] ?? $data['author'];
        $data['description_ar'] = $data['description_ar'] ?? ($data['description'] ?? null);

        $book = Book::create($data);
        $book->load('category');

        return $book;
    });

    return $this->success([
        'message' => 'Book created successfully',
        'book' => new BookResource($book),
    ], 201);
}

   public function update(UpdateBookRequest $request, $id): JsonResponse
{
    $book = Book::find($id);

    if (! $book) {
        return $this->error('BOOK_NOT_FOUND', 'Book not found.', 404);
    }

    $data = $request->validated();

    if ($request->hasFile('cover')) {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        $data['cover'] = $request->file('cover')->store('books', 'public');
    }

    // اختياري: إذا لم يُرسل حقل عربي في التعديل، حافظ على القديم أو استعمل الإنكليزي كـ fallback
    if (array_key_exists('title', $data) && ! array_key_exists('title_ar', $data)) {
        $data['title_ar'] = $book->title_ar ?? $data['title'];
    }

    if (array_key_exists('author', $data) && ! array_key_exists('author_ar', $data)) {
        $data['author_ar'] = $book->author_ar ?? $data['author'];
    }

    if (array_key_exists('description', $data) && ! array_key_exists('description_ar', $data)) {
        $data['description_ar'] = $book->description_ar ?? $data['description'];
    }

    $book->update($data);
    $book->load('category');

    return $this->success([
        'message' => 'Book updated successfully',
        'book' => new BookResource($book),
    ]);
}

    // طلب 4 إجباري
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

    // طلب 1 أساسي
    public function search(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        $type = $request->query('type', 'all'); // all | book | category

        if ($keyword === '') {
            return $this->error('SEARCH_QUERY_REQUIRED', 'Search keyword (q) is required.', 422);
        }

        if (! in_array($type, ['all', 'book', 'category'], true)) {
            return $this->error('INVALID_SEARCH_TYPE', 'Type must be all, book, or category.', 422);
        }

        $query = Book::with('category');

        if ($type === 'book') {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('title_ar', 'LIKE', "%{$keyword}%")
                    ->orWhere('author', 'LIKE', "%{$keyword}%")
                    ->orWhere('author_ar', 'LIKE', "%{$keyword}%");
            });
        } elseif ($type === 'category') {
            $query->whereHas('category', function ($q) use ($keyword) {
                $q->where('name', 'LIKE', "%{$keyword}%")
                    ->orWhere('name_ar', 'LIKE', "%{$keyword}%");
            });
        } else {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('title_ar', 'LIKE', "%{$keyword}%")
                    ->orWhere('author', 'LIKE', "%{$keyword}%")
                    ->orWhere('author_ar', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('category', function ($catQuery) use ($keyword) {
                        $catQuery->where('name', 'LIKE', "%{$keyword}%")
                            ->orWhere('name_ar', 'LIKE', "%{$keyword}%");
                    });
            });
        }

        $books = $query->get();

        return $this->success(BookResource::collection($books));
    }

    // طلب 2 أساسي
    public function show($id)
    {
        $book = Book::with('category')->find($id);
        if (! $book) {
            return $this->error('BOOK_NOT_FOUND', 'Book not found.', 404);
        }

        return $this->success(new BookResource($book));
    }
}
