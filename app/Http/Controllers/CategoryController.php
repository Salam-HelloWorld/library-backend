<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    use ApiResponse;

    public function index()
    {
        $categories = Category::query()->orderBy('name')->get();

        return $this->success([
            'categories' => $categories,
        ]);
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return $this->success([
            'message'  => 'Category created successfully',
            'category' => $category,
        ], 201);
    }

    public function update(UpdateCategoryRequest $request, $id)
    {
        $category = Category::find($id);

        if (! $category) {
            return $this->error('CATEGORY_NOT_FOUND', 'Category not found.', 404);
        }

        $category->update($request->validated());

        return $this->success([
            'message'  => 'Category updated successfully',
            'category' => $category,
        ]);
    }

    public function destroy($id)
    {
        $category = Category::find($id);

        if (! $category) {
            return $this->error('CATEGORY_NOT_FOUND', 'Category not found.', 404);
        }

        if (method_exists($category, 'books') && $category->books()->exists()) {
            return $this->error('CATEGORY_IN_USE', 'Cannot delete category with existing books.', 409);
        }

        $category->delete();

        return $this->success([
            'message' => 'Category deleted successfully',
        ]);
    }
}


