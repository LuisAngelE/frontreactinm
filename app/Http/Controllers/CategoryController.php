<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends BaseController
{
    public function index()
    {
        $categories = Category::select(['id', 'name'])->get();
        return $this->successResponse(['data' => $categories]);
    }

    public function show($id){
        $category = Category::select(['id', 'name'])->findOrFail($id);
        return $this->successResponse(['data' => $category]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $category = Category::create([
            'name' => $request->input('name'),
        ]);
        return $this->successResponse(['data' => $category], 201);
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required|unique:categories',
        ]);
        $category = Category::findOrFail($id);
        $category->name = $request->input('name');
        $category->save();
        return $this->successResponse(['data' => $category], 201);
    }
}
