<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Traits\ApiResponse;

class CategoryController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return $this->success([
            'categories' => CategoryResource::collection($categories),
        ]);
    }

   public function store(StoreCategoryRequest $request)
{
    $data = $request->validated();

    // اختياري: تعبئة احتياطية إذا كان الاسم العربي غير مرسل
    $data['name_ar']        = $data['name_ar'] ?? $data['name'];
    $data['description_ar'] = $data['description_ar'] ?? ($data['description'] ?? null);

    $category = Category::create($data);

    return $this->success([
        'message'  => 'Category created successfully',
        'category' => new CategoryResource($category),
    ], 201);
}

public function update(UpdateCategoryRequest $request, $id)
{
    $category = Category::find($id);

    if (! $category) {
        return $this->error('CATEGORY_NOT_FOUND', 'Category not found.', 404);
    }

    $data = $request->validated();

    // اختياري: إذا عدّلت الاسم الإنكليزي ولم ترسل العربي، حافظ على القديم أو استعمل fallback
    if (array_key_exists('name', $data) && ! array_key_exists('name_ar', $data)) {
        $data['name_ar'] = $category->name_ar ?? $data['name'];
    }

    if (array_key_exists('description', $data) && ! array_key_exists('description_ar', $data)) {
        $data['description_ar'] = $category->description_ar ?? $data['description'];
    }

    $category->update($data);

    return $this->success([
        'message'  => 'Category updated successfully',
        'category' => new CategoryResource($category),
    ]);
}

}