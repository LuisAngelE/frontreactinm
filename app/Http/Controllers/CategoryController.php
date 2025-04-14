<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends BaseController
{
    /*verifica que el usuario que está realizando la solicitud esté autenticado mediante el uso de tokens de autenticación de Sanctum.*/
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index']);
    }

    /*recupera todas las categorías de la base de datos*/
    public function index()
    {
        $categories = Category::select(['id', 'name'])->get();
        return $this->successResponse(['data' => $categories]);
    }

    /*recupera una categoría de la base de datos con el id*/
    public function show($id)
    {
        $category = Category::select(['id', 'name'])->findOrFail($id);
        return $this->successResponse(['data' => $category]);
    }

    /*contiene el nombre de una categoría y crea una nueva categoría en la base de datos con el nombre proporcionado.*/
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories',
        ]);
        $category = Category::create([
            'name' => $request->input('name'),
        ]);
        return $this->successResponse(['data' => $category], 201);
    }

    /*actualiza una categoría en la base de datos con el id especificado.*/
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:categories',
        ]);
        $category = Category::findOrFail($id);
        $category->name = $request->input('name');
        $category->save();
        return $this->successResponse(['data' => $category, "message" => 'La categoría se modifico correctamente!'], 200);
    }

    /*elimina una categoría de la base de datos con el id proporcionado.*/
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        if ($category->properties()->count() > 0) {
            return $this->errorResponse('No se puede eliminar esta categoria', 409);
        }
        $category->delete();
        return $this->successResponse(['message' => 'La categoria se ha eliminado exitosamente'], 200);
    }
}
