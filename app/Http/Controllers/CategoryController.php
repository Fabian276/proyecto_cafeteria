<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    // 1. CREAR CATEGORÍA (POST 16)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_id' => 'required|uuid|exists:businesses,id',
            'name' => 'required|string|max:30|regex:/^[\pL\s\-]+$/u', // 🔒 Max 30 caracteres y solo letras
        ], [
            'name.regex' => 'El nombre de la categoría no puede contener números ni caracteres especiales.'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $category = Category::create([
            'business_id' => $request->business_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return response()->json([
            'message' => '¡Nueva categoría agregada con éxito!',
            'category' => $category
        ], 201);
    }

    // 2. VER TODAS LAS CATEGORÍAS POR NEGOCIO (GET 17)
    public function index($businessId)
    {
        $categories = Category::where('business_id', $businessId)->get();
        return response()->json($categories, 200);
    }

    // 3. ACTUALIZAR CATEGORÍA (PUT 18)
    public function update(Request $request, $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Categoría no encontrada.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:30|regex:/^[\pL\s\-]+$/u', // 🔒 Mismas reglas estrictas
        ], [
            'name.regex' => 'El nombre de la categoría no puede contener números ni caracteres especiales.'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return response()->json([
            'message' => 'Categoría actualizada correctamente.',
            'category' => $category
        ], 200);
    }

    // 4. ELIMINAR CATEGORÍA (DELETE 19)
    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'La categoría no existe.'], 404);
        }

        $category->delete();

        return response()->json([
            'message' => 'Categoría eliminada del menú correctamente.'
        ], 200);
    }
}