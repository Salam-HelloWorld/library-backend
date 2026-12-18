<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
         $category=Category::all();
         
    }
    public function store(StoreCategoryRequest $request){
        $category=Category::create($request->validated());
    }
}
